<?php

namespace Tests\Feature\Plugins;

use App\Helpers\Hooks;
use App\Models\Option;
use App\Models\SiteAdmin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use MyAds\Plugins\MyAdsDiagnostics\Middleware\DiagnosticsProfilerMiddleware;
use MyAds\Plugins\MyAdsDiagnostics\Services\DiagnosticsLogCollector;
use MyAds\Plugins\MyAdsDiagnostics\Services\DiagnosticsProfilerStore;
use MyAds\Plugins\MyAdsDiagnostics\Services\DiagnosticsRedactor;
use MyAds\Plugins\MyAdsDiagnostics\Services\DiagnosticsSettings;
use MyAds\Plugins\MyAdsDiagnostics\Services\DiagnosticsSmokeChecker;
use Tests\Concerns\SeedsSiteSettings;
use Tests\TestCase;

class MyAdsDiagnosticsPluginTest extends TestCase
{
    use RefreshDatabase;
    use SeedsSiteSettings;

    private string $diagnosticsDir;

    protected function setUp(): void
    {
        parent::setUp();
        Hooks::reset();
        $this->seedSiteSettings();
        $this->diagnosticsDir = storage_path('app/diagnostics');

        Option::updateOrCreate(
            ['name' => 'myads-diagnostics', 'o_type' => 'plugins'],
            ['o_valuer' => '1']
        );

        app(DiagnosticsSettings::class)->forgetCache();
        Cache::forget('myads_diagnostics_smoke_cooldown');
    }

    protected function tearDown(): void
    {
        $store = app(DiagnosticsProfilerStore::class);
        $store->clearCaptures();
        $store->clearAuditLogs();

        foreach (['smoke.json', 'heartbeat.json'] as $file) {
            $path = $this->diagnosticsDir . '/' . $file;
            if (is_file($path)) {
                @unlink($path);
            }
        }

        Hooks::reset();
        parent::tearDown();
    }

    private function createMaintenanceAdmin(array $modules = ['maintenance', 'dashboard']): User
    {
        $user = User::factory()->create();
        SiteAdmin::create([
            'user_id' => $user->id,
            'has_full_access' => false,
            'is_active' => 1,
            'permissions' => $modules,
        ]);

        return $user;
    }

    public function test_api_is_disabled_by_default_and_creates_audit_entry(): void
    {
        $response = $this->getJson('/api/diagnostics/report');

        $response->assertStatus(403)
            ->assertJson(['error' => 'Diagnostics API is disabled.'])
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        $audits = app(DiagnosticsProfilerStore::class)->getAuditLogs();
        $this->assertNotEmpty($audits);
        $this->assertSame('denied_disabled', $audits[0]['status']);
    }

    public function test_api_enforces_bearer_token_expiration_and_ip_allowlist(): void
    {
        $settings = app(DiagnosticsSettings::class);
        $plain = $settings->generateToken('7d');
        $settings->save([
            'api_enabled' => '1',
            'ip_allowlist' => '127.0.0.1',
        ]);

        // Plain token must never be stored in options
        $rawOption = Option::where('name', DiagnosticsSettings::OPTION_NAME)->value('o_valuer');
        $this->assertStringNotContainsString($plain, (string) $rawOption);

        // Wrong token -> 401
        $this->withHeader('Authorization', 'Bearer mdg_invalid_token_123')
            ->getJson('/api/diagnostics/report')
            ->assertStatus(401);

        // Valid token & allowed IP -> 200
        $ok = $this->withHeader('Authorization', 'Bearer ' . $plain)
            ->getJson('/api/diagnostics/report?include=system,database,profiler');

        $ok->assertOk()
            ->assertJsonPath('schema', 'myads-diagnostics/v1')
            ->assertJsonStructure([
                'schema',
                'generated_at',
                'health_score',
                'recommendations',
                'sections' => ['system', 'database', 'profiler'],
            ]);
        $this->assertStringContainsString('no-store', (string) $ok->headers->get('Cache-Control'));

        // Disallowed IP -> 403
        $settings->save(['ip_allowlist' => '10.10.10.10']);
        $this->withHeader('Authorization', 'Bearer ' . $plain)
            ->getJson('/api/diagnostics/report')
            ->assertStatus(403);

        // Expired token -> 401
        $settings->save([
            'ip_allowlist' => '',
            'token_expires_at' => time() - 60,
        ]);
        $this->withHeader('Authorization', 'Bearer ' . $plain)
            ->getJson('/api/diagnostics/report')
            ->assertStatus(401);
    }

    public function test_redactor_strips_secrets_emails_tokens_and_public_ips(): void
    {
        $redactor = app(DiagnosticsRedactor::class);

        $raw = implode("\n", [
            'DB_PASSWORD=super_secret_pw',
            'Authorization: Bearer abc123.def456.ghi789',
            'token=mdg_1234567890abcdefghij',
            'https://admin:myPass99@db.example.com/api',
            'User email test.user@adstn.ovh connected from 203.0.113.45 and 127.0.0.1',
            'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTYifQ.SflKxwRJSMeKKF2QT4fwpMeJf36POk6yJV_adQssw5c',
        ]);

        $clean = $redactor->redactText($raw);

        $this->assertStringNotContainsString('super_secret_pw', $clean);
        $this->assertStringNotContainsString('abc123.def456.ghi789', $clean);
        $this->assertStringNotContainsString('mdg_1234567890abcdefghij', $clean);
        $this->assertStringNotContainsString('myPass99', $clean);
        $this->assertStringNotContainsString('test.user@adstn.ovh', $clean);
        $this->assertStringNotContainsString('203.0.113.45', $clean);
        $this->assertStringNotContainsString('SflKxwRJSMeKKF2QT4fwpMeJf36POk6yJV_adQssw5c', $clean);
        $this->assertStringContainsString('127.0.0.1', $clean);
    }

    public function test_log_collector_groups_errors_and_redacts_secrets(): void
    {
        $tmpLog = storage_path('logs/laravel-diagnostics-test.log');
        File::ensureDirectoryExists(dirname($tmpLog));

        $now = now()->format('Y-m-d H:i:s');
        $sample = "[{$now}] production.ERROR: SQL failure password=secret_pw for admin@adstn.ovh at " . base_path('app/Http/Controllers/HomeController.php') . ":42\n"
            . "#0 " . base_path('app/Http/Controllers/HomeController.php') . "(42): run()\n"
            . "[{$now}] production.ERROR: SQL failure password=secret_pw for admin@adstn.ovh at " . base_path('app/Http/Controllers/HomeController.php') . ":42\n";

        file_put_contents($tmpLog, $sample);

        try {
            $result = app(DiagnosticsLogCollector::class)->collect(10, 131072);
            $this->assertGreaterThanOrEqual(2, $result['errors_24h']);

            $matched = collect($result['grouped_errors'])->first(
                static fn (array $g): bool => str_contains($g['message'], 'SQL failure')
            );

            $this->assertNotNull($matched);
            $this->assertSame(2, $matched['count']);
            $this->assertStringNotContainsString('secret_pw', $matched['message']);
            $this->assertStringNotContainsString('admin@adstn.ovh', $matched['message']);
            $this->assertSame('app/Http/Controllers/HomeController.php:42', $matched['location']);
        } finally {
            @unlink($tmpLog);
        }
    }

    public function test_admin_console_settings_token_lifecycle_and_json_export(): void
    {
        // Note: User #1 is automatically treated as Super Admin by User::isSuperAdmin()
        User::factory()->create();
        $member = User::factory()->create();
        $this->actingAs($member)
            ->get('/admin/plugins/myads-diagnostics')
            ->assertRedirect('/');

        $limitedAdmin = $this->createMaintenanceAdmin(['users', 'dashboard']);
        $this->actingAs($limitedAdmin)
            ->get('/admin/plugins/myads-diagnostics')
            ->assertStatus(403);

        $admin = $this->createMaintenanceAdmin();

        $this->actingAs($admin)
            ->get('/admin/plugins/myads-diagnostics')
            ->assertOk()
            ->assertSee('Diagnostics', false);

        // Save profiler & API settings
        $this->actingAs($admin)
            ->post('/admin/plugins/myads-diagnostics/settings', [
                'api_enabled' => '1',
                'ip_allowlist' => '127.0.0.1',
                'profiler_enabled' => '1',
                'profiler_duration_hours' => 2,
                'profiler_sample_rate' => 50,
                'profiler_threshold_ms' => 400,
                'profiler_threshold_mb' => 64,
                'profiler_threshold_queries' => 25,
                'smoke_custom_paths' => "/news\n/admin/secret\nhttps://evil.test/x",
            ])
            ->assertRedirect(route('admin.diagnostics.index', ['tab' => 'settings']));

        $settings = app(DiagnosticsSettings::class);
        $this->assertTrue($settings->isProfilerActiveNow());
        $paths = $settings->getSmokePaths();
        $this->assertContains('/news', $paths);
        $this->assertNotContains('/admin/secret', $paths);

        // Generate token (plain shown once in session flash)
        $gen = $this->actingAs($admin)
            ->post('/admin/plugins/myads-diagnostics/token/generate', ['token_ttl_preset' => '24h']);
        $gen->assertSessionHas('new_diagnostics_token');
        $this->assertTrue($settings->hasActiveToken());

        // Export JSON
        $export = $this->actingAs($admin)->get('/admin/plugins/myads-diagnostics/export');
        $export->assertOk();
        $this->assertStringContainsString('attachment;', (string) $export->headers->get('Content-Disposition'));
        $decoded = json_decode($export->getContent(), true);
        $this->assertSame('myads-diagnostics/v1', $decoded['schema'] ?? null);

        // Revoke token
        $this->actingAs($admin)
            ->post('/admin/plugins/myads-diagnostics/token/revoke')
            ->assertRedirect(route('admin.diagnostics.index', ['tab' => 'settings']));
        $this->assertFalse($settings->hasActiveToken());
        $this->assertSame('0', $settings->get('api_enabled'));
    }

    public function test_profiler_captures_slow_requests_only_when_active_and_not_expired(): void
    {
        $settings = app(DiagnosticsSettings::class);
        $store = app(DiagnosticsProfilerStore::class);
        $middleware = app(DiagnosticsProfilerMiddleware::class);

        $settings->save([
            'profiler_enabled' => '1',
            'profiler_expires_at' => time() + 3600,
            'profiler_sample_rate' => 100,
            'profiler_threshold_ms' => 50,
            'profiler_threshold_mb' => 512,
            'profiler_threshold_queries' => 100,
        ]);

        $req = Request::create('/slow-test', 'GET');
        $middleware->handle($req, static function () {
            usleep(65000);
            return response('ok', 200);
        });

        $captures = $store->getCaptures();
        $this->assertCount(1, $captures);
        $this->assertContains('slow_response', $captures[0]['reasons']);

        // Storage directory shields must exist
        $this->assertFileExists($this->diagnosticsDir . '/.htaccess');
        $this->assertFileExists($this->diagnosticsDir . '/index.php');

        // Expired profiler must not record anything new
        $settings->save(['profiler_expires_at' => time() - 10]);
        $middleware->handle($req, static function () {
            usleep(65000);
            return response('ok', 200);
        });
        $this->assertCount(1, $store->getCaptures());
    }

    public function test_smoke_checker_blocks_dangerous_paths(): void
    {
        $settings = app(DiagnosticsSettings::class);

        $this->assertNull($settings->sanitizeSmokePath('/admin/settings'));
        $this->assertNull($settings->sanitizeSmokePath('/api/diagnostics/report'));
        $this->assertNull($settings->sanitizeSmokePath('/logout'));
        $this->assertNull($settings->sanitizeSmokePath('https://evil.example/foo'));
        $this->assertNull($settings->sanitizeSmokePath('/foo/../../.env'));
        $this->assertSame('/custom-page', $settings->sanitizeSmokePath('custom-page'));

        $checker = app(DiagnosticsSmokeChecker::class);
        $result = $checker->run();
        $this->assertArrayHasKey('results', $result);
        $this->assertGreaterThan(0, $result['total_paths']);
    }
}
