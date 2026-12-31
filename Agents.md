# Agents.md — MYADS v4.7.3

> **Purpose:** This file gives AI coding agents a fast, comprehensive understanding of the MYADS project — its architecture, conventions, key files, and rules — so they can work effectively from a fresh chat context.

---

## 1. Project Identity

- **Name:** MYADS v4.7.3
- **Type:** Social network + ad exchange platform for website owners
- **Framework:** Laravel 12 (PHP 8.2+)
- **Database:** MySQL 5.7+ / MariaDB 10.3+
- **Frontend:** Bootstrap 5, Blade templates, vanilla JS (AJAX-heavy, no SPA)
- **Admin Panel:** "Duralux" theme (Bootstrap 5, dark mode)
- **License:** MIT
- **Author:** mrghozzi

---

## 2. What This Project Does

MYADS is a community platform where website owners:
1. **Exchange advertising** — banner ads, text/link ads, visit exchange (surf-to-earn), YouTube Views Exchange (watch-to-earn), Smart Ads (contextual/native), and Custom Ads (member-to-member placements/deals).
2. **Socialize** — profiles, follow system, community feed (posts, galleries, link previews, quote reposts, @mentions), private messaging, reactions, comments.
3. **Forum** — categories with visibility controls, topics, moderation (pin/lock), attachments, moderator roles.
4. **Marketplace (Store)** — upload/download scripts, plugins, templates (PTS-based pricing). Customer 5-star ratings & reviews with verified buyer badges, interactive screenshot lightbox galleries, live demo URL testing, video preview embeds, customer "My Purchases" library (`/store/my-purchases`), and full support for Arabic characters, spaces, and Unicode slugs. Wiki-style Knowledgebase per product with Markdown support, article categories, category filtering, and paginated listings ordered by last modification date.
5. **Web Directory 2.0** — modern Product Hunt-grade discovery directory (`/directory`) with community upvoting, faceted pricing models (Free, Freemium, Paid, Open Source, Free Trial), dynamic SVG embed badges (`/directory/{id}/badge`), site claim & verification engine, Schema.org SEO structured data, and responsive layout.
6. **Services Marketplace** — publish service requests, receive structured provider offers, award a provider, track delivery workflow, contract revision requests (`requestRevision`), milestone deadline tracking, deliverable attachments up to 25MB with protected downloads, explicit peer-to-peer non-escrow disclaimers, and exchange completion ratings.
7. **News** — admin-published articles posted to community feed.
8. **Gamification** — points (PTS), badges, quests, point transactions ledger.
9. **SEO Suite** — centralized SEO engine, redesigned `@.superdesign` admin SEO suite (`/admin/seo/*`) with real-time performance & DB cleanup integration, dynamic robots.txt, sitemap index, GA4 integration, custom rules engine, and a **Free SEO Checker** for webmasters to analyze speed, errors, and backlinks.
10. **Social Links** — managed user social media presence across 12 platforms with branded icons and smart URL validation.
11. **External Share API** — a dedicated `/share` endpoint for third-party websites to pre-fill post composer text, documented at `/developer`.
12. **Session Monitoring** — view and manage active member sessions across devices with remote revocation.
13. **Admin Notifications** — centralized header alerts for billing, reports, and system/extension updates with permission-based visibility.
14. **Media Manager** — administrative hub for monitoring, drag-and-drop uploading, multi-media previewing (images, HTML5 video/audio, code), renaming, filtering, sorting, bulk deleting, and caching media files (`/admin/media`).
15. **Multimedia Posts** — community feed support for Video, Audio, Files, Music, and Clips with dedicated players, YouTube-style Watch Page (`/t{id}`) for regular video posts (`s_type == 10`), custom HTML5 video controls, video title & cover thumbnail fields, suggested video recommendations, and tag-sticker indicators.
16. **Custom Member Ads** — members create embeddable ad spaces, negotiate direct deals, track impressions/clicks, and settle daily PTS payouts or record external agreements.
17. **Mobile App API & Client** — companion Flutter app for Android (`myads_app` v1.8.9+31) with full community feed parity (Reactions with points/notification syncing, True Threaded Comments with nested replies and contextual indicators, in-app Post & Profile Reporting Dialog with 7 standardized categories, Multimedia posts with Video/Audio/Image gallery/File rendering, Promoted Posts, Share intent), Next-Gen Community Groups integration (Explore discover tiles, group badge headers on post cards, composer group targeting), Forums, Store, a native **Clips System**, a dedicated **YouTube-Style Video Watch Screen** (`post_details_screen.dart`), Video Title & Cover Thumbnail composer support, a premium **Member Profile & Social Navigation** experience with vertical hexagonal avatars matching the web theme, a **Settings & Communication Hub** (Messages, localized in English/Arabic, bidirectional settings interoperability, dual-schema quests API), and an **Enterprise Notifications & FCM Push Engine** (Riverpod `Notifier`, category filtering, badge counts, swipe-to-delete, deep linking, in-app foreground banners, mobile push toggles), all powered by Laravel Sanctum and a secure Mobile API.
18. **Modern UI/UX** — Progressive Web App (PWA) support with offline fallback, a Live Global Search engine, Skeleton load placeholders, Toast notifications, Hover Popovers for user profiles, intelligent OS-based Dark Mode detection, refined micro-animations, and True Threaded Comments with visual nested trees and contextual "Replying to @user" banners.
19. **Smart Widget Management & Admin Control** — permission-gated empty widget prompt (`<x-widget-column>`) displaying location-aware instructions and CTA redirection to a redesigned `@.superdesign` admin widget management hub (`/admin/widgets`) featuring location filter chips, target place pre-selection (`place` param), and drag-and-drop row reordering.
20. **Admin Dashboard Superdesign & Performance Engine** — complete `@.superdesign` overhaul of `/admin` with glassmorphic hero header, dynamic rotating 16-tip Admin Advice Engine ("Daily Admin Advice Engine"), real-time System Health Bar, optimized single-pass SQL query aggregation (95%+ query reduction), interactive 30-day analytics charts, developer & community hub links, and project support block.
21. **Next-Gen YouTube-Style Video Hub (`/video` & `/video/*`) & Cinema Standalone Watch Pages (`/video/watch/{id}`, `/t{id}`)** — Completely rebuilt Video Hub ecosystem designed according to `@.superdesign` guidelines. Features a glassmorphic hero header with glowing ambient mesh and `/share` publisher redirection, scrollable filter pills (`All`, `Shorts Clips`, `Videos`, `Trending`, `Latest`), database-backed category tags, multi-criteria sorting, a dedicated **YouTube Shorts Shelf** (9:16 vertical cards with high-fps silent hover previews, clip titles, view counts, and publisher Hexagon Avatars), a Spotlight Hero Video, a 16:9 main video grid with multi-source thumbnail resolution, AJAX Load More pagination, dedicated standalone watch routes (`/video/watch/{id}` & numeric shortcut `/video/{id}`), and a **Cinema-Grade Standalone Watch Page** (`theme::forum.video`) featuring YouTube-style Ambient Glow (`.v-ambient-backdrop`), interactive Theater Mode (`#btnTheater`, shortcut `T`), custom HTML5 video controls with idle auto-hide, keyboard shortcuts, native Picture-in-Picture paired with the floating mini PIP player, Vikinger hexagonal creator headers, 8-emoji reactions, Watch Later / Save video toggle, rich share flyouts, auto-collapsing formatted descriptions, and 100% automated test coverage in `VideoHubTest.php` and `VideoWatchPageTest.php`.
22. **Database Cleanup & Storage Control** — `/admin/database-cleanup` features dual auto-cleanup retention configuration and direct manual cleanup for all ad impression types, event logs, SEO metrics, cache, sessions, and storage logs with real-time freed space reporting and 14-locale i18n parity (`messages.max_log_size`).
23. **Active Plugins Resource Footprint Diagnostic** — `/admin/system-monitor` includes a safe, zero-overhead diagnostic engine for active plugins (`plugins/`), measuring storage footprint, registered hooks/filters count, active components (Custom Routes, Migrations, External APIs), and an estimated performance impact rating (🟢 Low, 🟡 Medium, 🟠 High - Needs Review) cached for 10 minutes to guarantee zero CPU load, supported by dedicated PHPUnit test suite (`SystemMonitorPluginsDiagnosticTest.php`).
24. **Rich Text Editor Management Engine & Plugin System** — dual WYSIWYG editor engine featuring fixed SCEditor classic BBCode/HTML sprite rendering and **Quill.js** v1.3.7 modern rich text editor with full dark mode, RTL layout, server-side AJAX image upload (`/editor/upload-image` into `upload/`), Admin Control Panel preference selector (`/admin/settings`), dynamic extensibility plugin hooks (`RichTextEditorService`), and dedicated PHPUnit test suite (`RichTextEditorTest.php`).
25. **Database Index & Table Size Health Check** — `/admin/system-monitor` includes a diagnostic and analytical panel for evaluating database table sizes, index volume, and space overhead (`DATA_FREE`). Uses a safe PDO query on `INFORMATION_SCHEMA.TABLES` cached for 10 minutes (`system_monitor_db_tables_health`), surfaces aggregate KPIs (Total DB Size, Index Size, Space Overhead, Tables Needing Optimization), displays status indicators (🟡 Space Overhead Flagged, 🟢 Healthy), and provides single-click `OPTIMIZE TABLE` action buttons with strict table name validation and full test coverage (`SystemMonitorDbHealthTest.php`).
26. **Frontend Creation, Editing & Promotion `@.superdesign` Overhauls** — comprehensive redesign of community topic creation (`/post`), topic editing (`/editor/{id}`), web directory submission (`/add-site.html`), directory editing (`/directory/{id}/edit`), service request creation (`/orders/create`), ad promotion hub (`/ads/promote`), and smart ads campaign creation & editing (`/ads/smart/create` & `/ads/smart/{id}/edit`). Built with glassmorphic hero headers, glowing badges, 2-column responsive layout grids, interactive live preview cards, device targeting chips (`superdesign-device-chips`), and full dark mode (`data-theme="css_d"`) parity.
27. **Selective Cache Warmup Engine (`CacheWarmupService`)** — central post-purge cache pre-warming service (`app/Services/CacheWarmupService.php`) that automatically pre-populates core site settings (`ads_site()`), system options/plugins, and primary navigation menus immediately after cache flushes in `AdminController::clearCache()` and `clearSystemCache()`, eliminating performance latency spikes for visitors when admin purges cache. Supported by dedicated test suite (`CacheWarmupTest.php`).
28. **Mini Floating Picture-in-Picture (PIP) Video Player** — watch page (`/t{id}`) floating video player powered by JavaScript `IntersectionObserver` attached to `#videoStageCard` (`video.blade.php`). Automatically transitions playing video to a floating corner card (`.v-mini-floating-player`) when scrolling down, featuring expand-back and dismiss overlay controls without interrupting video/audio playback position.
29. **Shorts Clips Mobile Touch Swipe & Sound Tagging** — vertical Shorts/Clips (`s_type = 14`) in `/clips` featuring native touch swipe (`touchstart`, `touchmove`, `touchend`) and mouse wheel navigation for vertical reel switching, combined with original sound tag pills (`messages.original_audio`) and CSS keyframe spinning audio disc animation (`.spinning-audio-disc`).
30. **Anti-Fraud Shield & Ad Quality Index v2 (`ADS-05`)** — Multi-layered advertising protection in `CustomAdServingService` combining the **IAB Viewability Standard** (client-side `IntersectionObserver` requiring >= 50% viewport presence for >= 1 continuous second with auto-reset on scroll or tab hidden), real-time **Human Behavior Fingerprinting** (`mousemove` trajectory velocity, mobile touch tap duration and count, `document.visibilityState` validation, headless browser detection via `navigator.webdriver`, window bot globals, and WebGL software rasterizer tests), asynchronous viewability beacons (`POST /ads/custom/view/{token?}`), 24-hour rate limiting per anonymous fingerprint (`sha256(IP + UserAgent + AcceptLanguage)`), minimum 1.5-second dwell window check, and automated advertiser point protection with granular reason tagging (`RAPID_CLICK`, `HIDDEN_TAB`, `BOT_FINGERPRINT`, `DWELL_TOO_SHORT`, `UNVIEWABLE`) on `custom_ad_events` (`2026_08_26_000000_add_flag_reason_to_custom_ad_events_table.php`). Payout settlement in `CustomAdSettlementService` strictly excludes flagged impressions from daily payouts. Supported by dedicated test suites (`CustomAdsRateLimitingTest.php` and `V453AdQualityShieldTest.php`).
31. **Extensible Rich Text Editor Architecture & Plugin Hooks Engine** — Extensible rich text editor subsystem leveraging the `RichTextEditorService` hook engine (`registered_rich_text_editors`, `render_custom_editor_assets`, `render_custom_editor_js`), allowing modular editor plugins to register alternative WYSIWYG editors selectable from `/admin/settings` with automatic graceful fallback to the default core editor (`quill`) when deactivated.
32. **Admin Plugins & Hooks Inspector (`/admin/plugins/inspector`)** — interactive admin diagnostic hub monitoring active action and filter hooks (`Hooks::getActions()`, `Hooks::getFilters()`), active text editor plugins, callback signatures, and live search filtering styled according to `@.superdesign` standards.
33. **Plugin Dynamic Widgets (`registered_plugin_widgets`)** — extensible widget column architecture (`<x-widget-column>`) applying the `registered_plugin_widgets` filter hook, allowing 3rd-party plugins under `plugins/` to dynamically register custom Blade widgets into active layout columns.
34. **Continuous Audio Player Bar (`continuous_audio_player`)** — persistent glassmorphic floating bottom audio player component (`themes/default/views/partials/continuous_audio_player.blade.php`) featuring HTML5 audio controls, spinning audio disc animation, track title/avatar rendering, progress scrubber, and `sessionStorage` state persistence across page navigations.
35. **Sanctum Multi-Device Session Control & Token Revocation** — multi-device API session management returning active Sanctum API tokens with device names and last used timestamps alongside web sessions (`GET /api/settings/sessions`), paired with a 1-click token revocation API endpoint (`POST /api/settings/tokens/{id}/revoke`).
36. **Referral & Growth Engine Overhaul (`/ads/referrals`, `/referral`, `/badges`)** — complete modernization of the referral ecosystem. Features 30-day cookie & session tracking middleware (`CaptureReferral`), multi-format identifier resolution (username, ID, Public UID) in `AuthController::register`, anti-fraud self-referral prevention, two-sided welcome bonuses (+10 PTS to new member, +10 PTS to referrer), 4 tiered community milestone badges in `/badges` (`referral_rookie`, `network_builder`, `super_promoter`, `referral_legend`) integrated with `GamificationService` on `referrals_count` criteria, glassmorphic referral hub with badge progress bars, direct sharing to 7 networks including ADStn, and 100% automated test coverage (`ReferralSystemTest.php`).
37. **Knowledgebase Relation Isolation & Rich Content API Resource** — strict `s_type === 205` relation resolution in `Status::getRelatedContentAttribute()` eliminating eager-loading ID collisions with `forum` topics, paired with complete Knowledgebase article content hydration (`o_valuer`) in `StatusResource::getDisplayContent()` and URL normalization for mobile clients.
38. **Store Products Chronological Ordering & Sale Discount Pricing** — chronological product ordering in `StoreApiController.php` matching web store sorting logic (status promotion date `s_type = 7867`, `updated_at`, `id DESC`), paired with complete pricing attributes (`original_price`, `sale_price`, `current_price`, `is_on_sale`, formatted timestamps) in `ProductResource.php` and Flutter discount badges & strikethrough pricing.
39. **Video Feed Isolation, Video Hub API & Flutter Mobile Video Hub (`v1.7.5+17`)** — strict `s_type` scoping (`whereIn('s_type', [10, 2, 4, 100])` for main videos and `s_type = 14` for clips) across `VideoHubController`, `ForumController`, `Api\StatusController`, and the new `Api\VideoApiController` (`GET /api/video/feed`), completely excluding directory listings (`s_type = 1`) and store products (`s_type = 7867`) from video feeds. Paired with full Flutter mobile app (`myads_app`) Video Hub parity (`VideoHubScreen`, `video_hub_provider.dart`), featuring category filter pills, Spotlight Hero Video banner, YouTube Shorts shelf, 16:9 video grid, and 1-tap navigation shortcuts via `MyAdsScaffold` header bar icon and `ExploreScreen` discover grid card. Supported by dedicated test suites (`VideoHubIsolationTest.php` and `VideoApiTest.php`).
40. **Member ID Privacy & Anti-Enumeration System** — Security suite protection (`public_member_ids_enabled`) replacing internal database member IDs (`users.id`) with randomized public identifiers (`public_uid`) or usernames across profile shortcut links (`/u/id/{public_uid}`), follow & block routes (`/profile/{username}/follow`, `/profile/{identifier}/block`), report endpoints (`/report?user={username}`), user popovers, mentions, live search, developer API, Sanctum mobile API resources (`UserResource`, `UserProfileResource`, `StatusResource`), and the entire referral & ad serving ecosystem (`?ref=`) across `AuthController` (with `User::resolvePublicIdentifier()` backward compatibility), `AdsServingController` (`resolveRefIdentifier()`), `AdsController`, `SmartAdsController`, `HomeController`, and theme Blade views (`home`, `referrals`, `referrals_list`, `banners/code`, `links/code`), while returning HTTP 404 on raw numeric ID enumeration attempts when active.
41. **Developer Platform, OAuth 2.0 & Expanded Permissions Catalog** — A comprehensive developer ecosystem at `/developer` enabling third-party application registration, client secret management, review workflows, OAuth 2.0 authorization (`/oauth/authorize`, `/oauth/token`), and Developer API v1 (`/api/developer/v1/*`). Features an expanded catalog of 27 scopes across 7 categories (`Identity & Profile`, `Content & Interactions`, `Messages & Notifications`, `Wallet & Rewards`, `Community & Media`, `Store & Advertising`, and `App Owner Integrations`) with sensitive scope auditing, categorized grid selection in `/developer/apps/create` and `/developer/apps/{id}`, and full multilingual i18n support.
42. **Comprehensive Platform Security Hardening (v4.5.3)** — Multi-layered vulnerability remediation and security suite hardening including Stored SVG XSS prevention (eliminating SVG MIME upload type in `StatusController::editorUploadImage`), OAuth authorization Open Redirect remediation in `OAuthController::authorizeResponse`, encrypted session enforcement (`SESSION_ENCRYPT=true`), HTTPS-only cookie protection (`SESSION_SECURE_COOKIE=true`), constant-time `hash_equals()` comparison for legacy MD5 password verification and Developer App client secret checks with telemetry logging, cryptographic installer bypass token enforcement (`InstallerGuard`), SHA-256 integrity hash verification (`update.php.sha256`) before executing custom update scripts, global `http_secure()` HTTP client helper enforcing production SSL validation while permitting local/testing bypasses, strict multilingual username regex whitelisting (`regex:/^[\p{L}\p{N}_\-\.]+$/u`), database error masking in installer wizards, and full schema synchronization across `DeveloperApiController.php`.
43. **Zero-Hardcoding Dynamic Plugin Architecture** — Complete decoupling of `PluginServiceProvider` (`app/Providers/PluginServiceProvider.php`) from static hardcoded arrays, featuring zero-configuration dynamic filesystem auto-discovery in testing and database-backed `plugin.json` slug-to-directory resolution in production and development environments.
44. **Real-Time Events Engine (SSE Live Stream — RT-04)** — High-performance Server-Sent Events (SSE) streaming engine (`/live/stream` & `/api/live/stream`) powered by `LiveStreamController` and `LiveEventStreamService`. Delivers instant unread notification and message badge updates, live toast alerts, community feed update notices, admin monitoring stats, proactive session-lock release preventing worker thread blocking, and client-side manager (`live-events.js`) with automatic fallback interval polling and PHPUnit test suite (`LiveEventStreamTest.php`).
45. **Smart Micro-Caching & High-Traffic Query Optimization (`DB-08`)** — Database performance enhancements reducing query load by >80% during peak traffic bursts. Includes compound indexes (`2026_08_26_010000_add_high_traffic_compound_indexes.php`) on `status` (`['s_type', 'statu', 'date']`), `smart_ads` (`['statu', 'uid']`), `banner` (`['statu', 'px']`), `link` (`['statu', 'id']`), and `custom_ad_events` (`['deal_id', 'event_type', 'is_flagged', 'occurred_at']`), paired with 20-second in-memory micro-caching of active candidate pools across `AdsServingController` (banners, links, smart ads) and `CustomAdServingService` (custom ad deal selection). Supported by dedicated test suite (`V453HighTrafficMicroCachingTest.php`).
46. **Live Theme Customizer & Dynamic CSS Variables Engine (`THEME-07`)** — Visual theme customizer console in admin panel (`/admin/themes/customizer`) managed by `ThemeCustomizerService`. Features interactive controls for brand colors (primary, accent, header), surface palettes, text colors, Google/Arabic typography (Inter, Cairo, Tajawal, Roboto, Outfit, System), border radius, and glassmorphism blur/opacity with real-time responsive split-screen preview (Desktop, Tablet, Mobile) via `postMessage` CSS variable injection. Automatically compiles and persists cached CSS variables to `public/themes/{theme}/custom_variables.css` and options database table, integrated into master and welcome layouts. Supported by dedicated test suite (`V453ThemeCustomizerTest.php`).
47. **Developer Platform Lifecycle, Cascading App Revocation & MyISAM Resilience (v4.5.4)** — Developer self-service and administrative deletion of applications (`/developer/apps` & `/admin/developers`) with database foreign-key cascading (`ON DELETE CASCADE`) to automatically and safely revoke authorizations, access tokens, refresh tokens, and authorization codes. Resolved MySQL/MariaDB 1000-byte key limit on legacy MyISAM tables with dynamic conversion to InnoDB and resilient compound index migrations.
48. **Developer Platform Resilience, Cloudflare Proxy Trust & Superdesign Code/Mermaid Engine (v4.5.5)** — Universal Cloudflare / reverse proxy protocol trust (`trustProxies(at: '*')`), numeric route model binding disambiguation (`->whereNumber('app')`), JSON payload standard for developer forms (`application/json`), OAuth 2.0 RFC 6749 Section 4.1.2 compliance (query-preserving `redirect_uri` generation), WAF/ModSecurity sensitive dotfile rule bypass via scope aliasing (`DeveloperScopeCatalog`), HTTP Basic Auth client credentials support (`RFC 6749 Section 2.3.1`), real-time SSE unread message badge count correction (`state != 0`), Superdesign macOS-style code windows and interactive Mermaid diagrams across Knowledgebase, Store, and Forum, and Live Theme Customizer cascading CSS order precedence.
49. **Developer API Authorization Resilience, Dynamic Scope Granting & Fault-Tolerant Publishing (v4.5.6)** — Robust universal token resolution in `DeveloperApiController::validateToken` supporting native Bearer extraction, Apache/FastCGI/cPanel rewrite headers (`HTTP_AUTHORIZATION`, `REDIRECT_HTTP_AUTHORIZATION`, `REDIRECT_REDIRECT_HTTP_AUTHORIZATION`, `apache_request_headers()`), case-insensitive regex parsing (`Bearer\s+(\S+)`), and URL query/POST payload fallback (`access_token`). Dynamic catalog scope granting in `OAuthController` eliminating 403 Insufficient scope errors by honoring requested permissions (e.g. `user.content.write` from WordPress auto-posters) and auto-syncing approved scopes to `developer_apps`. Multi-delimiter scope accessor/mutator in `DeveloperAccessToken` handling JSON, comma, and space separators, paired with expanded alias normalization in `DeveloperScopeCatalog` (`content.write`, `posts.write`, `publish_posts`, `posts.create`). End-to-end exception safety across all Developer API endpoints with debug logging, schema-compliant forum-topic-first post creation on `/api/developer/v1/me/content`, and automated test coverage (`DeveloperApiTest.php` & `OAuthFlowTest.php`).
50. **Extension Hub Zero-Reload AJAX Management, Plugin Automatic Migrations & Live Client-Side Filtering (v4.5.6)** — Automated execution of database migrations (`runMigrations`) upon plugin activation (`PluginManager::activate`) and plugin upgrades (`PluginManager::upgrade`) via `Artisan::call('migrate', ['--path' => 'plugins/{dir}/database/migrations', '--force' => true])`, eliminating manual navigation to `/admin/maintenance`. Enhanced Extension Hub (`/admin/plugins` and `/admin/themes`) with zero-reload AJAX activation/deactivation (`AdminController::activatePlugin`, `deactivatePlugin`, and `activateTheme`) returning structured JSON, instant button/card state swapping, dynamic status badge transitions (`active`/`inactive`), and auto-dismissing glassmorphic toast notifications. Built instant client-side category filtering (All, Active, Inactive, Available Updates) with dynamic badge counters and real-time keyword search across both plugins and themes, supported by comprehensive automated PHPUnit test suites (`PluginMigrationActivationTest.php` & `ThemeAjaxActivationTest.php`).
51. **Admin Navigation Menus Superdesign & Zero-Reload AJAX Management (v4.5.6)** — Comprehensive visual overhaul of `/admin/menus` following `.superdesign` design standards with glassmorphic hero header, live counters, 2-column responsive layout, and full dark mode (`html.app-skin-dark`) & RTL parity. Transformed all menu interactions (Add, Inline Quick Save, Modal Edit, and Delete) into seamless, non-blocking AJAX requests with live client-side search filtering, row highlight and fade-out animations, automated cache clearing (`CacheWarmupService::CACHE_KEY_PRIMARY_MENUS`), glassmorphic toast alerts, and automated feature test suite (`AdminMenusAjaxTest.php`).
52. **Admin Updates Engine Hardening, Pre-Update Snapshot Backups & Superdesign Dashboard Overhaul (v4.5.6)** — Staged AJAX update engine overhaul (`/admin/updates`) with enterprise-grade resilience and security. Features preflight safety checks (`UpdateSafetyService`) verifying database connectivity, filesystem permissions, free disk space (>= 50 MB via `disk_free_space`), PHP runtime compatibility (>= 8.1), and automated blocking of destructive migration queries (`dropIfExists`, `dropColumn`, `truncate`, `delete from`). Release update pipeline (`ReleaseUpdateService`) includes pre-update file snapshots into `storage/app/myads_updates/snapshots/{version}_{timestamp}`, package SHA-256 integrity verification against release assets, explicit `opcache_reset()` bytecode invalidation, and comprehensive cache purging (`view:clear`, `route:clear`, `config:clear`, `optimize:clear`). Redesigned visual dashboard according to `.superdesign` guidelines (`body.admin-premium-shell`) with interactive live stepper (`#update-progress-panel`), animated gradient progress bar, 7-stage visual pipeline cards with pulse animation, sanitized Markdown release notes (`DOMPurify`), confirmation modal with backup acknowledgments, primary localization parity (`messages.target_version`, `messages.about_myads`, `messages.view_system_overview_stats`, `messages.safe_to_update`), and 100% automated test coverage in `UpdateSafetyFeatureTest.php` (11 passed, 52 assertions).
53. **Asynchronous Queue Engine, Dedicated Priority Channels & System Monitor Diagnostics (v4.5.6)** — Comprehensive asynchronous task architecture (`config/queue.php`, `app/Jobs/SendTransactionalEmailJob.php`, `app/Mail/SystemNotificationMail.php`, `NotificationService.php`, `TwoFactorController.php`, `AdminController.php`, `system_monitor.blade.php`, and `AsyncQueueSystemTest.php`). Defines four dedicated priority channels (`high`, `default`, `media`, `maintenance`) isolating critical security workflows (2FA, password resets, OTP) from intensive background processing (media resizing, WebP conversion, sitemaps, DB cleanup). Implements `SendTransactionalEmailJob` with exponential backoff (`backoff = [10, 30, 60]`), 3 max attempts, and error logging, while updating `SystemNotificationMail` to implement `ShouldQueue` on channel `default`. Refactors `NotificationService::send()` to queue community notifications asynchronously (eliminating legacy `app()->terminating` HTTP-only workaround) and converts 2FA verification emails in `TwoFactorController::sendEmailCode()` to dispatch on channel `high` with graceful fallback. Expands `/admin/system-monitor` with a `@.superdesign` Queue Engine diagnostics card featuring driver badge, live channel counters, worker daemon command (`php artisan queue:work --queue=high,default,media,maintenance --sleep=3 --tries=3`), and 1-click administrative POST actions for retrying all failed jobs (`/admin/system-monitor/queue/retry-all`) and flushing failed jobs (`/admin/system-monitor/queue/flush`) with full i18n parity and 100% automated test coverage in `AsyncQueueSystemTest.php` (8 passed, 34 assertions).
54. **Platform-Wide Performance Overhaul, TTFB Optimization & N+1 Query Elimination (v4.5.6)** — Comprehensive server response and page load optimization addressing the platform's primary performance bottleneck. Implements static in-memory memoization in `theme_asset()`, `admin_asset()`, and `ads_site()` in `app/helpers.php` and `ThemeServiceProvider.php` to eliminate 320+ redundant database queries (`information_schema.tables` and `setting` lookups) per request. Overhauls community feed activity decoration in `StatusActivityService::decorateMany()` with bulk preloading of reactions, grouped emoji counters, comments count, repost counts, authenticated user interaction data, and site admin statuses, reducing database queries on `/portal` by 88% (from 566 queries down to 68) and accelerating response time from 9,234ms down to ~256-368ms (a 25x speedup). Implements bootstrap and service provider caching (`AppServiceProvider` language scanner cache, `PluginServiceProvider` active plugins cache with automatic invalidation on toggle in `PluginManager`, `MailConfigServiceProvider` cached config row, and 5-minute cache on `BlockBannedIp` checks). Eliminates frontend render-blocking bottlenecks in `master.blade.php` by removing FOUC body opacity hiding rules, streamlining bloated Google Fonts to Inter & Outfit, and deferring non-critical scripts (`plyr.js`). Configures server-level GZIP compression (`mod_deflate`) and browser expires caching (`mod_expires`) in `.htaccess` and `public/.htaccess`, achieving sub-45ms responses on `/` (18-41ms) and `/forum` (38-41ms) with a lean 44 MB peak memory footprint and 100% automated test pass rate.
55. **Admin Dashboard Instantaneous Launch & Sequential AJAX Pipeline (v4.6.0)** — Complete architectural restructuring of the primary admin control center (`/admin` via `AdminController::index`). Eliminates initial load latency caused by 30+ synchronous, blocking database aggregations and an external GitHub release API HTTP call. The initial HTML shell loads almost instantaneously (<30ms) with lightweight system defaults and zero blocking DB/network queries. Heavy dashboard components are progressively hydrated via a non-blocking asynchronous JavaScript pipeline (`loadDashboardSequentially()`) across 6 dedicated AJAX endpoints (`/admin/dashboard/ajax/*`): KPI metric strip (`ajaxDashboardKpis`), live community reactions (`ajaxDashboardReactions`), recent administrative activity (`ajaxDashboardActivity`), Ad Analytics Chart.js graphs (`ajaxDashboardAdCharts`), Community 30-day interaction charts (`ajaxDashboardCommunityCharts`), and background GitHub release/extension update checks (`ajaxDashboardVersionCheck`). Equipped with zero-layout-shift glassmorphic shimmer skeletons (`.sd-skeleton`) in both light and dark (`app-skin-dark`) themes, preserving visual design and component layout while drastically improving perceived and actual performance.
56. **Administrative Billing System Superdesign Suite & Core English Standardization (v4.6.0)** — Complete architectural overhaul and visual redesign of the administrative subscription and billing hub (`/admin/billing/*` via `AdminBillingController`) adhering to `.superdesign` design standards with modern glassmorphism, responsive KPI grids, and AJAX-driven workflows across 8 views: Overview, Orders, Order Inspection & Manual Review (with bank transfer receipt preview, zoom, admin notes, and local webhook simulation), Subscription Plans, Currencies, Gateways, Transactions, and Settings. Fully standardized English as the primary source code language across all core Blade templates and PHP codebase files, completely eliminating hardcoded Arabic strings, Arabic null-coalescing fallbacks (`?? '...'`), and manual string concatenations in favor of clean parameterized translation keys (`messages.billing_duration_days_value`), with 100% key parity across `lang/en/` and `lang/ar/`.
57. **Administrative Member & User Management Superdesign Suite & Zero-Reload AJAX Overhaul (v4.6.0)** — Complete architectural overhaul and visual modernization of the administrative user management control center (`/admin/users` and `/admin/users/{id}/edit` via `AdminController`) adhering to `.superdesign` design standards (`admin-premium-shell` tokens, Duralux theme) with modern glassmorphism, responsive KPI grids, and zero-reload AJAX workflows. Features a 5-KPI global statistics strip (Total Members, Online Users, Verified Accounts, System Administrators, and Circulation Points), zero-reload debounced search (username, email, ID, public UID) and multi-criteria filtering with browser state synchronization (`history.pushState`), 10-column header sorting, inline verification toggle, floating bulk actions toolbar, and responsive mobile cardify layout (`.admin-table-cardify`). Includes 7 interactive administrative modals (Add User with secure password generator, Quick Balances & Credits adjustment, Quick Password Reset, Quick View Member Dossier with 2FA emergency reset, Direct In-App Notification composer, Single Deletion, and Bulk Deletion with Super-Admin and self-deletion safeguards). Redesigned `/admin/users/{id}/edit` with a modern hero header, 5-wallet balance strip, Prev/Next member shortcuts, and an ergonomic 6-tabbed interface (Profile & Identity, Wallet & Balances, Subscription & Billing, Security & 2FA, Direct Notification, and Content Activity Shortcuts) with asynchronous form submissions, full dark/light theme compatibility, and 100% bilingual translation parity.
58. **Administrative Advertising & Traffic Management Superdesign Suite & Zero-Reload AJAX Overhaul (v4.6.0)** — Complete architectural overhaul and visual redesign of the core advertising and traffic exchange administrative modules (`/admin/banners/*`, `/admin/links/*`, `/admin/visits/*`, `/admin/smart-ads/*`, and `/admin/ads/*` via `AdminController`) adhering to `.superdesign` design standards (`admin-premium-shell` tokens, glassmorphic cards, responsive KPI strips, floating bulk bars) and Vanilla JS AJAX.
    - **KPI Dashboards & Filtering:** Responsive 4/5-metric KPI strips (inventory totals, active campaigns, total clicks/views, CTR%, points in circulation) with zero-reload debounced live search, dynamic filtering (by size, duration, status, category), and column sorting with URL state synchronization.
    - **Unified Inline & Bulk Actions:** Instant asynchronous status toggling (Active ↔ Paused) without page reloads, single dynamic action modals for link/visit edits and secure single deletions, and floating multi-select bulk action bars supporting batch activation, pausing, and deletion with confirmation safeguards.
    - **Live Interactive Previews:** Redesigned banner edit (`banner_edit.blade.php`) and smart ad edit (`smart_ad_edit.blade.php`) screens with responsive split-grid layouts featuring real-time client-side creative preview updates, AI topic metadata, and targeting chips.
    - **Ads Hub & Global Inventory (`/admin/ads`):** Unified cross-module management hub featuring quick action tiles, type filter pills (`all`, `banner`, `link`, `smart`, `custom`), and dedicated categorized settings panel (`/admin/ads/settings`) with instant AJAX save.
    - **Portable Architecture & i18n Parity:** Fully dynamic base URL calculation (`window.location.pathname.replace(/\/+$/, '')`) preventing subdirectory deployment 404s (e.g. XAMPP `/myads`), comprehensive bilingual translation parity (38 synchronized keys in `lang/en/` and `lang/ar/`) with English default, dark/light theme parity, and 100% automated test coverage in `AdminAdsAjaxTest.php` (9 passed, 57 assertions).
59. **Dual Image Upload & URL Resolution for Banner Advertising (v4.6.0)** — Comprehensive overhaul of banner ad creative inputs across all creation and editing touchpoints (`/ads/promote`, `/ads/banners/create`, `/ads/banners/{id}/edit`, and `/admin/banners/{id}/edit`).
    - **Banner Image Upload Service (`BannerImageUploadService`):** Unified service handling server-side file uploads to `upload/banners/` with cryptographic naming, strict MIME/extension whitelisting (`jpg, jpeg, png, gif, webp, svg`), 5MB size limits, and full public URL persistence (`url('upload/banners/...')`) for flawless third-party embed rendering. Features intelligent 3-tier fallback (Upload > URL > Existing Creative) and internal URL safety detection.
    - **Frontend & Admin UI Enhancements:** Modern tabbed pill controls switching between Image URL and Local Device Upload, drag-and-drop file dropzones, and instantaneous client-side preview via `URL.createObjectURL(file)`. Full support for both primary and A/B test variations with reactive admin preview panels and 100% multilingual translation parity across 14 locales.
60. **Professional Social Moderation Suite & Executive Enforcement Actions (v4.6.2)** — Built a comprehensive community moderation suite at `/admin/reports` with 7 standardized violation categories (Spam, Harassment, Inappropriate, Copyright, Misinformation, Scam, Other), 5 live KPI metric cards, dynamic category and status filtering, and an executive Moderation Action Modal supporting 5 granular enforcement workflows: Dismiss/Unfounded with feedback notice, Hide Content, Delete Content with customizable PTS deduction penalty, Official User Warning/Strike with automated strike-level increments in `user_warnings`, and User Ban & IP Blacklisting in `banned_ips`.
61. **Automated Content Quarantine Engine & Audit Accountability (v4.6.2)** — Content receiving $\ge 3$ active community reports is immediately hidden/quarantined prior to human moderator review. Backed by `moderation_logs` immutable audit trail recording all moderator enforcement decisions, alongside bidirectional notification feedback loops informing both reporters and penalized authors.
62. **True Threaded Comments (Nested Replies) Engine (v4.6.2)** — Upgraded comments architecture across `ForumComment`, `CommentController`, and web/mobile views with true hierarchical threaded discussions via `parent_id` foreign key. Features eager-loaded `replies.user` relations, indented visual trees (`.post-comment-replies`), contextual "Replying to @user" banner with cancel controls, automated parent-author reply notifications (`messages.user_replied_to_your_comment`), and dictionary-driven profanity/offensive language filters (`moderation_banned_words`).
63. **Store Marketplace 5-Star Reviews, Screenshots Lightbox & Unicode Slugs Architecture (v4.6.2)** — Overhauled Store digital goods ecosystem with a 5-star customer ratings and reviews engine with automated Verified Buyer badge verification via product licenses, structured rating breakdown statistics, rich reviews display, real-time keyword search, 6 multi-criteria sorting modes, customer "My Purchases" buyer library (`/store/my-purchases`), product media galleries with multiple screenshots modal lightbox viewer, live demo URL testing, video preview embeds, full Arabic and Unicode slug URL routing, dedicated administrative store reviews moderation dashboard (`/admin/store/reviews`), and sales intelligence dashboard (`/admin/store/sales`).
64. **Service Orders Marketplace Peer-to-Peer Overhaul & Disclaimer Architecture (v4.6.2)** — Overhauled the Service Orders marketplace (`/orders`) with peer-to-peer non-escrow disclaimer architecture, contract revision workflows (`requestRevision`), project attachments and deliverable uploads with protected downloads up to 25MB, 5-step milestone steppers with deadline tracking, and modernized administrative supervision (`/admin/orders`) with KPI cards, dynamic filters, and Excel-compatible UTF-8 BOM CSV exports.
65. **Mobile Companion App (`myads_app` v1.8.0+22) Full Parity & Modernization Release (v4.6.2)** — Upgraded mobile app with in-app reporting dialogs, recursive threaded comments, bidirectional settings interoperability, dual-schema quests API, and Dart 3.13 deprecation-free modernization.
66. **MyAds Modern Community Forum Architecture, Multi-Editor Suite & 14-Language Parity (v4.6.3)** — Rebuilt and modernized the MYADS Community Forum (`/forum`, `/f{id}`, `/t{id}`) with a proprietary modern discussion architecture while maintaining 100% backward compatibility and data integrity across existing topics, categories, comments, and attachments. Features a two-pane responsive layout with colored category tags (`f_cat.color`), instant Ajax stream filtering across modern discussion tabs (Latest Activity, Top, Newest, Unanswered), debounced live search, a persistent floating/docked modern composer drawer (`.forum-modern-composer`) with client-side live markdown preview, and a post stream view with a sticky desktop timeline scrubber (`.forum-modern-scrubber`) tracking post progression (`Post X of Y`). Integrated a unified multi-editor engine (`RichTextEditorService`) supporting MyAds Markdown (with formatting toolbar, emojis, file upload, and live preview) alongside existing Quill.js and SCEditor engines across topic creation, editing, and topic comments, configurable directly from `/admin/forum/settings` and paired with tag color pickers in `/admin/forum/categories`. Backed by 100% multilingual key synchronization across all 14 platform languages (`lang/*/messages.php`) with zero missing keys, and supported by dedicated automated PHPUnit test suites (`ForumModernizationTest.php`, `ForumCategorySidebarTest.php`, `ForumUiRenderingTest.php`).
67. **Dedicated Support Forum & Technical Support Tickets System (v4.6.4)** — Autonomous, independent customer support ecosystem separating technical assistance and inquiries from general community discussions.
    - **Independent Support Forum (`/support`):** Completely separated from the general community forum with dedicated database schema (`support_categories`, `support_topics`, `support_replies`). Seeded with 5 technical support categories (General Support, Technical Questions, Account & Security, Billing & Payments, Bug Reports & Feedback). Features question submission with live dynamic guidance (`/support/ask`), solution marking by staff/admins (`is_solution`) with distinctive styling, sticky pinned topics, locking controls, view counting, and instant category filtering.
    - **Technical Support Tickets System (`/tickets`):** Structured private ticketing workflow with collision-free ticket reference codes (`TKT-YYYYMMDD-XXXX`), 4 specialized departments (Technical Support, Billing & Payments, Customer Service, Security & Abuse), 4 priority levels (Low, Medium, High, Urgent), secure file attachments up to 5MB (`upload/support/`), real-time status progression (`open`, `in_progress`, `answered`, `closed`), and member ticket close capabilities.
    - **Administrative Support Hub & Duralux Integration (`/admin/tickets` & `/admin/support/*`):** Comprehensive moderation and ticket resolution suite in the admin panel with KPI metric cards, status/priority/department filtering, admin reply forms with status transition controls, category management with modal-backdrop isolation outside container stacking contexts, and topic moderation (pinning, locking, deletion).
    - **Bilingual Translation & Notification Parity:** 100% Arabic and English translation parity in `lang/ar/support.php` and `lang/en/support.php`, linked directly from Help Center (`/help`), and integrated with `NotificationService` for ticket reply, ticket status change, topic reply, and solution marked events.
68. **Phase 1 Evolution: Zero-Trust Security Hardening, AI Support Deflection, Webhook Replay Protection v2, Strict Nonce CSP & Dual DocumentRoot (v4.7.0)** — Complete implementation of Phase 1 of the MYADS Comprehensive Evolution Roadmap (`Documents/proposals_evolution_and_hardening_roadmap.md`):
    - **Dual DocumentRoot Architecture (`public/index.php`, `index.php`):** Added dynamic `$baseDir` resolution (`file_exists(__DIR__ . '/../vendor/autoload.php') ? dirname(__DIR__) : __DIR__`) supporting direct-public or root DocumentRoots across shared and cloud hosting configurations without path failures.
    - **Webhook Replay Attack Defense & Signature v2 (`WebhookDispatcherService`):** Timestamped webhooks with `X-MYADS-Timestamp: {epoch}` and `X-MYADS-Signature: t={timestamp},v1={hash}` binding timestamp + raw payload with constant-time tolerance verification (`verifySignature`) rejecting replays > 300 seconds, maintaining backward compatibility with `X-MYADS-Signature-256`.
    - **Content-Security-Policy & Cryptographic Nonce Architecture (`SecurityHeaders`, `csp_nonce()`):** Per-request cryptographically secure 16-byte random nonces generated pre-render and shared via `view()->share('cspNonce', $nonce)` and `csp_nonce()` helper, maintaining full compatibility for themes and Duralux admin panel inline styles and scripts while automatically whitelisting Turnstile endpoints.
    - **AI Support Deflection Engine (`SupportDeflectionService`, `/tickets/deflect`, `/support/deflect`, `/api/support/deflect`):** Semantic & keyword solution matcher scanning the 27 Help Center guides and verified solved community topics (`support_topics` with `is_solved = 1`), with Arabic & English text normalization (stripping tashkeel, normalizing alef/ya/ta-marbuta, stop-word removal) and debounced `@.superdesign` deflection cards in ticket and topic creation views.
    - **Cloudflare Turnstile Bot Defense (`TurnstileService`, `/admin/security`, `AuthController`, `<x-turnstile />`):** Integrated Turnstile into `SecuritySettings`, providing Frictionless CAPTCHA-free human verification across login, registration, and support forms with administrative controls and test-token bypass support.
    - **100% Automated Test Coverage:** Validated by `V470RoadmapHardeningTest.php` (9 tests, 62 assertions, 100% pass rate).
69. **Community Portal Modernization, Interactive Polls & Engagement Engine (v4.7.0)** — Comprehensive overhaul and modernization of `/portal`:
    - **Interactive Community Polls System (`polls`, `poll_options`, `poll_votes`, `TYPE_POLL = 15`):** Activated the previously disabled `create_poll` tool in the social feed composer, enabling custom poll questions, dynamic 2–6 options, configurable expiration periods, unique voting protection, animated progress bar cards (`poll.blade.php`), and instant AJAX voting with gamification integration.
    - **Portal Context Retention UX (`StatusController`):** Resolved posting redirect friction by preserving users on the `/portal` feed upon status creation with success toasts and AJAX responses instead of navigating to the forum topic view.
    - **Fast Clips & Stories Carousel (`portal_clips_reel_v1`):** Horizontal scrollable stories carousel above the feed featuring latest vertical clips, publisher avatar hexagons, hover silent previews, and 1-click quick upload shortcuts.
    - **Expanded Feed Filtering (`trending`, `my_posts`, `saved`):** Added dedicated tabs for engagement-ranked trending discussions, personal posts, and bookmarked statuses (`saved_statuses`).
    - **Live SSE Feed Stream Integration (`LiveEventStreamService`):** Real-time notice banner ("🔔 New posts available — Click to refresh") alerting active members of incoming community posts without page reloads.
    - **100% Automated Test Coverage:** Supported by `PortalPollsAndEnhancementsTest.php` (8 tests, 44 assertions, 100% pass rate).
70. **Limitless & Secure Plugin Architecture Overhaul (`PluginServiceProvider`, `Hooks`, `PluginManager`, `PLUGIN_GUIDE.md`) (v4.7.0)** — Complete modernization and opening of the platform's extension subsystem:
    - **Global Hooks & Filters Engine (`Hooks.php`, `helpers.php`):** First-class global helper functions (`add_action`, `do_action`, `add_filter`, `apply_filters`, `has_action`, `has_filter`, `remove_action`, `remove_filter`) eliminating cumbersome facade calls, paired with custom Blade directives (`@action('hook_name', ...$args)` and `@filter('filter_name', $value, ...$args)`).
    - **Zero-Configuration PSR-4 Autoloading:** Automatically maps `MyAds\Plugins\<StudlySlug>\` and `Plugins\<StudlySlug>\` to `plugins/<slug>/src/` (or custom mappings in `plugin.json`), eliminating boilerplate autoloaders. Also auto-requires plugin `helpers.php` globally.
    - **Dynamic View Overrides Architecture:** Allows plugins to override any template across the platform without altering core files (`views/overrides/theme/` prepended to `theme::` namespace, `views/overrides/admin/` prepended to `admin::` namespace, and `views/overrides/` to global views) with instant, zero-risk fallback when deactivated.
    - **Pre-Activation PHP Syntax Validation & Safe Mode:** Static PHP code parsing via `token_get_all(TOKEN_PARSE)` in `PluginManager::validatePluginSyntax()` preventing White Screen of Death (WSOD) compile errors before activation, combined with runtime Safe-Mode crash quarantine.
    - **Strategic Lifecycle Hooks:** Automatic hook triggers on `Status::booted()` (`post_created`, `post_updated`, `post_deleted`, `status_created`), `User::booted()` (`user_registered`, `after_user_register`, `user_updated`, `user_deleted`), Laravel Auth login/logout events (`user_logged_in`, `user_logged_out`), feed cards (`post_card_header`, `post_card_footer`, `post_card_actions`, `post_card_options`), profile hub (`user_profile_header`, `user_profile_navigation_tabs`, `user_profile_content`), and navigation bars (`theme_sidebar_nav_start/end`, `theme_sidebar_menu_start/end`, `admin_head`).
    - **100% Automated Test Coverage:** Validated by `LimitlessPluginSystemTest.php` (4 tests, 17 assertions, 100% pass rate).
71. **Advanced, Secure & Hierarchical Theme Architecture Overhaul (`ThemeServiceProvider`, `ThemeManager`, `theme:create`, `Documents/THEME_GUIDE.md) (v4.7.0)** — Complete modernization and opening of the platform's theme subsystem:
    - **Hierarchical Parent/Child Theme Inheritance:** Declarative `"parent": "default"` inheritance in `theme.json`, freeing child themes from duplicating 100+ core Blade templates. Multi-tier view resolution in `ThemeServiceProvider`: Priority 1 = Active Child Theme (`themes/{child}/views`), Priority 2 = Parent Theme (`themes/{parent}/views`), Priority 3 = Core Fallback (`themes/default/views`), with plugin view overrides preserving top priority. Multi-tier asset resolution in `theme_asset()` resolving child $\rightarrow$ parent $\rightarrow$ default assets, and automated safe-mode fallback to `default` if the configured active theme directory is corrupted or missing.
    - **Enterprise-Grade Theme Security & Archive Hardening:** `FileUploadSecurityService::validateThemeArchive()` enforcing strict directory traversal defense (`..`), blacklisting forbidden executable file extensions (`.exe`, `.sh`, `.bat`, `.cmd`, `.pif`, `.scr`, `.msi`, `.dll`), and verifying root `theme.json` structure. Pre-activation static PHP syntax parsing in `ThemeManager::validateThemeSyntax()` utilizing `token_get_all(TOKEN_PARSE)` across all theme scripts, preventing White Screen of Death (WSOD) crashes. Multi-layered deletion safeguards prohibiting deletion of `default`, active themes, and parent themes upon which child themes depend.
    - **Instant CLI & Web UI Scaffolding:** New Artisan command `php artisan theme:create <slug> [--name=] [--parent=default] [--author=] [--description=]` scaffolding complete theme directory, `theme.json`, starter CSS/JS assets, and sample partial overrides. Interactive Admin Web UI modal `#createThemeModal` allowing administrators to scaffold starter child themes with a single click directly from `/admin/themes`.
    - **Administrative Hub Modernization & Live Responsive Preview:** Added "Upload Theme" modal (`#uploadThemeModal`) with ZIP file selection, CSRF protection, and real-time validation via `POST /admin/themes/upload`. Built Live Theme Responsive Preview mode (`#themePreviewModal`) featuring interactive device viewport toggles (Desktop 100%, Tablet 768px, Mobile 375px), live page switcher dropdown (Landing `/`, Portal `/portal`, Forum `/forum`, Video `/video`, Store `/store`, Directory `/directory`), 1-click reload button, and external tab preview without activating the theme. Implemented `ThemePreviewMiddleware` and dynamic preview resolution in `ThemeServiceProvider::applyTheme()` supporting query params and 120-minute preview cookies without guest micro-cache collisions (`GuestPageCacheMiddleware`), and updated `GET /` to render the preview theme's welcome view for authenticated administrators instead of redirecting. Displayed parent/child inheritance badges (`Inherits from: {parent}`) and template counter tokens on theme cards. Connected theme deletion to `#extensionDeleteModal` via `POST /admin/themes/delete`.
    - **100% Automated Test Coverage:** Validated by `AdvancedThemeSystemTest.php` (9 tests, 54 assertions, 100% pass rate).
72. **Next-Gen Community Groups, VIP Paid Tiers & Enterprise Moderation Suite (`/groups`, `/admin/groups/*`, `/api/groups/*`) (v4.7.0)** — Complete modernization and opening of the platform's Groups subsystem from an early MVP to a flagship social hub competing with major platforms:
    - **Database Architecture & Model Enhancements:** Added `category` (10 curated taxonomy categories), `posting_permission` (`all_members` vs `moderators_only`), `join_fee_pts` (VIP paid groups deducting PTS from joining member and crediting group owner), and `pinned_post_id` with foreign key integrity to `groups`. Expanded `group_memberships` with `banned_at`, `banned_by`, and compound index `gm_group_status_role_idx`.
    - **Granular Moderation & Permissions (`GroupAccessService` & `GroupMembershipService`):** Owners and moderators can pin/unpin prominent announcements, delete spam/abusive feed posts belonging to their group (`status->group_id`), and temporarily or permanently ban disruptive members (`ban()`, `unban()`) with automatic removal of posting and viewing privileges in private groups. Includes safe group deletion (`deleteGroup`) with cascading cleanups of posts, topics, memberships, requests, and avatar/cover assets.
    - **Frontend Experience (`@.superdesign` Standards):** Completely overhauled `/groups`, `/groups/{slug}`, `/groups/create`, and `/groups/{slug}/edit` with glassmorphic hero headers, category filter pills, multi-criteria sorting (Trending, Most Members, Most Active, Newest), interactive 2-column group creation wizard with live preview card, PTS entry fee badge indicators, pinned post hero container, and in-feed moderation action dropdowns.
    - **Administrative Control Center (`/admin/groups/*`):** Upgraded admin hub with 5 real-time KPI cards (Total Groups, Active, Pending Review, Total Memberships, Paid VIP Groups), debounced live search, category filtering, avatar/cover media clearing tools (`clearMedia`), administrative group deletion, and direct member ban enforcement.
    - **Full Mobile Sanctum API Suite (`/api/groups/*`):** Implemented 15 RESTful endpoints covering discovery, group details, join/leave, member moderation (approve, reject, role change, ban, unban, kick), and post management (pin, unpin) powered by `GroupResource` and `GroupMembershipResource`.
    - **Bilingual & 14-Locale Parity:** Added 43 localized keys across all 14 languages (`lang/*/messages.php`).
    - **100% Automated Test Coverage:** Validated by `GroupsFeatureTest`, `GroupApiTest`, and `V430GroupsTranslationsFeatureTest` (20 passed, 2,657 assertions, 100% pass rate).
73. **Enterprise Mobile Push Notification Engine & Social Communication Parity (v4.7.0)** — Complete modernization of the mobile notifications and push architecture:
    - **Dual Firebase Push Engine (`FcmPushService`, FCM HTTP v1 & Legacy):** Enterprise-grade push dispatching supporting both Google FCM HTTP v1 (OAuth2 service account JSON parsing, JWT RSA-SHA256 signing via `firebase/php-jwt`, short-lived Bearer token caching) and Legacy Server Key protocol fallback, configured via database options (`o_type = 'firebase'`) or `.env`.
    - **Administrative Mobile Push Management Hub (`/admin/settings/mobile`):** Redesigned administrative center with status badges (Configured / Missing Config), interactive protocol selector (`v1` vs `legacy`), Google Cloud Project ID, service account JSON secure upload (`storage/app/firebase/`) and filesystem path resolution, server key inputs, active device token counter (`fcm_token`), and an instant 1-click test push dispatcher modal (`POST /settings/mobile/test-push`) with live recipient token selection and result feedback.
    - **Database Schema & Preference Enhancements:** Added `sender_id` with foreign key and index to `notifications` table for instant actor profile resolution. Added mobile push toggles to `user_notification_settings` (`push_on_comment`, `push_on_reaction`, `push_on_mention`, `push_on_follow`, `push_on_message`, `push_on_system`) with automatic default hydration.
    - **Automated Dispatch Pipeline (`NotificationService`):** Integrated `FcmPushService` into `NotificationService::send()`, automatically mapping notification events to mobile in-app deep links via `resolveMobileRoute()`, checking recipient user preferences, and dispatching localized push payloads with custom data.
    - **Enriched Mobile Sanctum API Suite (`Api\NotificationController` & `Api\SettingsController`):** Enriched `GET /api/notifications` with query filtering (`filter=all|mentions|reactions|comments|system`), rich sender profile hydration (`sender: {id, username, name, avatarUrl, is_verified}`), human-readable `time_ago`, `target_route`, and categorized unread counter breakdown in `GET /api/notifications/unread-count`. Added single notification deletion endpoint (`DELETE /api/notifications/{id}`) and full push preference interoperability in `GET/POST /api/settings/notifications`.
    - **Flutter Companion App Parity (`myads_app` v1.8.8+30):** Full modern Riverpod `Notifier` state architecture, interactive category filter chips with badge counters, swipe-to-delete dismissible tiles with undo snackbars, rich sender hexagonal avatars with action sub-badges, cold start and background tap deep linking via `PushNotificationService` and `rootNavigatorKey`, in-app foreground floating notification banners, and dedicated mobile push notification settings toggles.
    - **100% Automated Test Coverage:** Validated by `MobileNotificationApiTest` (5 passed, 19 assertions) and `AdminMobileSettingsTest` (6 passed, 20 assertions).
74. **Double-Entry PTS Ledger Engine & Banking-Grade Mathematical Verification (v4.7.0)** — Complete implementation of an enterprise-grade double-entry accounting engine (`pts_ledger_entries`, `PtsLedgerEntry.php`, `DoubleEntryLedgerService`, `2026_11_12_000001_create_pts_ledger_entries_table.php`). Every transaction creates equal and opposite debit and credit legs ($\sum \Delta = 0.00$) grouped under a single `transaction_uuid`, backed by isolated system contra accounts (`system:rewards`, `system:ad_network`, `system:marketplace`, `system:vouchers`, `system:group_treasury`, `system:platform_fees`, `system:admin_adjustments`). Seamlessly integrated into `PointLedgerService::award()` and peer-to-peer transfers (`POST /home/pts/transfer`), with pessimistic row locking (`lockForUpdate`), an automated CLI audit tool (`php artisan myads:pts:audit`) guaranteeing zero financial variance, and 100% automated test coverage in `DoubleEntryLedgerTest.php` (9 tests, 48 assertions).
75. **Point Transactions Statement & History Overhaul (`/history`, `exportHistoryCsv`, `@.superdesign`) (v4.7.0)** — Complete modernization and performance overhaul of the user PTS Statement & Transaction History hub (`ProfileController::history`, `ProfileController::exportHistoryCsv`, `history.blade.php`, `history_list.blade.php`, and `PointHistoryTest.php`):
    - **SQL-Level Pagination & Zero Memory Bottlenecks:** Replaced heavy in-memory PHP collection slicing with direct SQL `PointTransaction` queries with compound indexes (`user_id`, `created_at`, `id`), running in sub-10ms even for accounts with tens of thousands of ledger entries.
    - **Running Balance (Account Statement Ledger):** Added running balance column (`pts_running_balance`) to the statement table, displaying the balance snapshot after every transaction (`balance_after`) alongside transaction flow tags (Credit vs Debit).
    - **Interactive Filter Chips & Live Search:** Added category filter chips (`all`, `credits`, `debits`, `transfers`, `ads`, `rewards`) and a debounced live search bar (description, type, transaction ID) with browser URL synchronization (`history.pushState`), dynamic KPI summary recalculation (`#positivePointsTotal`, `#negativePointsTotal`, `#netPointsBalance`), and loading overlay.
    - **Excel-Compatible Statement CSV Export:** Implemented streaming UTF-8 BOM CSV export endpoint (`GET /history/export`) with filename timestamping and user scoping, allowing members to export filtered statements for auditing or record-keeping.
    - **Quick Wallet Actions:** Integrated 1-click shortcut actions directly in the hero header (Statement Export, Quick Transfer to members, and Earn More PTS via surf exchange).
    - **100% Automated Test Coverage:** Validated by `PointHistoryTest.php` (7 tests, 38 assertions, 100% pass rate).
76. **Enterprise VIP Billing, Conversion & Revenue Engine Modernization (`/billing`, `/plans`, `/admin/billing`) (v4.7.0)** — Complete modernization and opening of the platform's paid subscription & revenue subsystem:
    - **Granular VIP Entitlements Engine (`SubscriptionEntitlementService`, `SubscriptionPlanService`):** Extended plan entitlements schema with tangible, game-changing operational perks: 100% Ad-Free browsing (`ad_free`), customizable PTS multipliers (`pts_multiplier` up to 10x), reduced marketplace seller commission (`store_commission_pct` down to 0%), Traffic Exchange priority surge (`exchange_priority`), Featured Web Directory golden listing (`featured_directory_badge`), and custom media upload limits (`max_upload_size_mb` up to 1,000MB).
    - **Deep Platform Integration:** Integrated `hasAdFreeForUser()` into global `ads_site()` helper (instantly suppressing banners across all pages for VIP subscribers), `activePtsMultiplierForUserId()` into `VisitController::verify()` and `YoutubeExchangeController::verify()` (multiplying PTS awards on view completion), `hasExchangePriorityForUserId()` into `VisitController::surf()` (prioritizing subscriber sites in traffic rotation), and `storeCommissionPctForUserId()` into `StoreController`.
    - **Interactive Plan Comparison Matrix (`themes/default/views/billing/plans.blade.php`):** Responsive feature comparison matrix comparing Free Members vs every active plan across 10 vital dimensions, paired with a modern visual gateway selector and real-time currency synchronization.
    - **Corporate Tax Invoices & Renewal Reminders (`order.blade.php`, `dashboard.blade.php`):** Printable Official Tax Invoice component with `@media print` CSS for 1-click PDF export on `/billing/orders/{order}`, and automated 7-day subscription expiry warning banners on `/settings/billing` with 1-click renewal call-to-action.
    - **Executive SaaS Metrics & Modern Admin Console (`AdminBillingController.php`, `overview.blade.php`, `plans.blade.php`):** Real-time SaaS analytics dashboard calculating Estimated ARR, ARPU, and Paid Conversion Rate (%), paired with an upgraded Plan Management form with toggleable switches for VIP perks.
    - **100% Automated Test Coverage:** Validated by `BillingEnhancedEntitlementsTest.php` (5 tests, 35 assertions, 100% pass rate) and `BillingFeatureTest.php` (11 tests, 63 assertions, 100% pass rate).
77. **Subscription Plan Discounts, Promo Coupons Engine, Free Trials & Extensible Themes (`/billing`, `/plans`, `/admin/billing/coupons`, `/`) (v4.7.0)** — Complete implementation of advanced conversion, promotional, and customization features for the paid plans & billing ecosystem:
    - **Time-Limited Plan Discounts (`sale_price`, `sale_ends_at`):** Subscription plans support temporary sale prices with automated expiration tracking (`is_on_sale`, `current_price`, `discount_percentage`), displaying strikethrough base prices, red discount tags (`-X% OFF`), and humanized countdowns (`diffForHumans()`) returning to base price upon expiry.
    - **Promo Coupons & Discount Codes Engine (`billing_coupons`, `BillingCouponService`):** Dedicated coupons subsystem supporting percentage (`percent`) and fixed amount (`fixed`) savings, applicable platform-wide or restricted to specific plans, with configurable maximum redemption limits (`max_uses`), usage tracking (`used_count`), and expiration dates (`expires_at`). Features instant AJAX verification endpoint (`POST /plans/validate-coupon`) and automated 100% discount zero-amount checkout with instant subscription activation.
    - **Free Trial Option (`trial_days`, `userCanClaimTrial`, `claimTrial`):** Configurable trial periods (e.g. 7, 14, 30 days) per plan allowing eligible members to test premium features without upfront payment (`POST /plans/{plan}/trial`), with automatic duplicate trial claim prevention.
    - **Visitor Landing / Welcome Showcase (`landing_plans.blade.php`, `/`):** Dynamic showcase on the homepage featuring active plans with sale pricing, trial tags, and call-to-action buttons when billing is enabled.
    - **Customizable Plan Themes & Limitless Plugin Hooks:** Plan layout options (`default`, `glassmorphism`, `neon_glow`, `minimal`) paired with developer filter and action hooks (`billing_plans_card_class`, `billing_plans_card_badge`, `billing_plans_card_footer`, `billing_landing_plans_card_class`, etc.) enabling 3rd-party developers to easily build plugins with pre-styled themes and customized plan cards.
    - **Admin Coupons Hub (`/admin/billing/coupons`):** Full `@.superdesign` management interface for coupons with search, creation, editing, deletion, and active status toggling.
    - **100% Automated Test Coverage:** Validated by `BillingDiscountsTrialsAndCouponsTest.php` (8 tests, 63 assertions, 100% pass rate).
78. **Mobile App & Alternate Themes Billing Compatibility (`myads_app`, `themes/bootstrap-sample`, `AuthenticateMobileWebViewToken`, `BillingApiController`) (v4.7.0)** — Complete cross-platform compatibility and architectural synchronization:
    - **Mobile WebView Token Bridge (`AuthenticateMobileWebViewToken.php`):** Transparent web middleware prioritized before `AuthenticatesRequests` that automatically authenticates mobile WebView requests (`Authorization: Bearer <sanctum_token>`) into the Laravel web session (`Auth::guard('web')->login($user)`), eliminating login redirects and providing a seamless in-app billing dashboard experience.
    - **Native Mobile Billing REST API (`BillingApiController.php`, `/api/billing/*`):** 4 dedicated Sanctum-authenticated API endpoints for mobile consumption: `GET /api/billing/plans` (plans with promotions and trial flags), `GET /api/billing/subscription` (active subscription status and renewal info), `POST /api/billing/validate-coupon` (coupon validation with real-time math), and `POST /api/billing/trial` (one-tap trial claims).
    - **Mobile Feed VIP Badge Parity (`myads_app`):** `UserResource` now broadcasts `subscription_badge`, deserialized by Flutter `UserModel`, and rendered as a stylized badge pill on feed `PostCard` authors and quote reposts. Flutter code is 100% verified with 0 analyzer issues and all 11 tests passing.
    - **Bootstrap-Sample Theme Full Parity:** Full synchronization of `themes/bootstrap-sample` with modern billing features: visitor landing plans partial on welcome page, responsive 8-row Feature Comparison Matrix, live coupon input, trial activation buttons, 7-day expiration alert banner with renewal CTA, official printable tax invoice `#INV-...` card with `@media print` CSS, and developer plugin hooks (`billing_plans_card_class`, `billing_plans_card_badge`, etc.).
    - **100% Automated Test Coverage:** Validated by `MobileBillingApiTest.php` (5 tests, 37 assertions, 100% pass rate) and `BootstrapSampleBillingTest.php` (5 tests, 30 assertions, 100% pass rate).
79. **Emergency Platform Security Hardening, Multi-Layered Web Shell & Arbitrary File Upload Defense, Installer Sandbox Isolation & Update Safety Preflight (v4.7.1)** — Enterprise security overhaul eliminating Web Shell and Remote Code Execution (RCE) vectors across the entire platform:
    - **Deep Binary Inspection & Polyglot Neutralization (`FileUploadSecurityService`):** Scans all uploaded files for embedded server-side executable PHP code signatures (`containsExecutableCode`), neutralizing polyglot attacks where PHP payloads are appended to valid image binary headers (`GIF89a`, `\xFF\xD8\xFF`). Completely discards untrusted client extensions (`getClientOriginalExtension()`) in favor of server-side MIME deduction via `guessExtension()` validated against strict whitelists (`['jpg', 'jpeg', 'png', 'gif', 'webp']`).
    - **Universal Upload Handler Hardening:** Hardened status images (`/status/upload-image`), rich text editor (`/editor/upload-image`), forum topic media & video thumbnails (`ForumController`), forum attachments (`storeTopicAttachments`), group topic images (`GroupController`), and store screenshots (`StoreController`).
    - **Multi-Layered Directory Shields & Self-Healing Engine:** Fortified `upload/.htaccess`, `storage/.htaccess`, `storage/logs/.htaccess`, and `storage/framework/.htaccess` (tracked in Git via updated `.gitignore`), disabling directory indexing (`Options -Indexes -ExecCGI`), removing script handlers (`RemoveHandler .php .phtml ...`), and turning off PHP engines (`php_flag engine off`). Self-healing runtime hooks in `index.php`, `public/index.php`, and `AppServiceProvider` automatically regenerate missing `.htaccess` files upon any request.
    - **Pre-Boot Request URI Blocking:** Extended pre-boot pattern shields in `index.php`, `public/index.php`, and `BlockSensitivePaths` middleware, immediately aborting with HTTP 403 Access Denied for any direct requests attempting to reach `/storage/logs/*`, `/storage/framework/*`, or any `.php` files inside `/upload/*` before the Laravel router or framework boots.
    - **Installer Sandbox Isolation & Lifecycle Resilience (`ReleaseUpdateService`, `InstallerServiceProvider`):** Excluded `installer/` from release archive extraction in `ReleaseUpdateService::finalizeUpdate()`, added automatic `installer/` directory deletion upon upgrade completion (`cleanupUpdate()`), and provided graceful `file_exists()` pre-checks in `InstallerServiceProvider` so deleting the installer directory never causes fatal stream errors.
    - **Update Safety Preflight & Migration Inspection (`UpdateSafetyService`):** Extended migration safety analyzer with `@allow-destructive` docblock annotation support, preventing false-positive blocks on intentional schema cleanups while blocking accidental drops.
    - **100% Automated Test Coverage:** Validated by `V471SecurityHardeningTest.php` (10 tests, 32 assertions, 100% pass rate) and `UpdateSafetyFeatureTest.php` (14 tests, 63 assertions, 100% pass rate).
80. **Core Security Hardening, Path-Containment, Anti-Disclosure, Anti-Delete & Upload Defense Parity Release (v4.7.2)** — Comprehensive security remediation closing residual filesystem, disclosure, traversal, and upload bypass vectors across the platform:
    - **Centralized Path-Containment & Safe Deletion Engine (`FileUploadSecurityService`):** Added `resolveSafeExistingFile()`, `safeDeleteFile()`, `resolveSafeChildDirectory()`, `isPathWithinDirectories()`, `validateExistingUploadImage()`, and `validateZipUpload()` enforcing canonical `realpath()` containment inside explicit upload/attachment directories, sibling-prefix trailing-separator protection, and protected file safeguards (`.htaccess`, `.env`, `index.php`).
    - **Arbitrary File Deletion Fix (`StatusPostService`, `StatusController`, `ForumController`):** Validated legacy `img` gallery inputs strictly as real images inside `upload/` (`validateExistingUploadImage`) and routed all attachment unlinks through `safeDeleteFile()`, eliminating arbitrary root/system file deletion (`@unlink(base_path(...))`).
    - **Arbitrary File Disclosure & Store ZIP Hardening (`StoreController`, `MarketplaceExtensionFeedController`):** Validated `linkzip` sources strictly as HTTP(S) URLs or `.zip` packages inside approved upload/store directories, restricted `deliverShort()` local downloads via `resolveSafeExistingFile()`, and fortified `StoreController::uploadZip()` with `PK` magic bytes, `ZipArchive::CHECKCONS`, and archive traversal inspection.
    - **Admin Language Traversal & Deletion Protection (`AdminController`):** Enforced strict locale regex (`^[a-zA-Z]{2,5}(?:[_-][a-zA-Z0-9]{2,8})?$`) in `storeLanguage()` and `updateLanguage()` and canonical child-directory containment (`resolveSafeChildDirectory`) in `deleteLanguage()`, `editLanguageTerms()`, and `updateLanguageTerms()`.
    - **Complete Upload Handler Parity & Pre-Boot `.phtml`/`.env` Hardening:** Eliminated SVG banner uploads (`BannerImageUploadService`), routed profile, comment, group, news, order, message, and admin media uploads through `FileUploadSecurityService`, added `.phtml` and script/config patterns to `BlockSensitivePaths`, `index.php`, `public/index.php`, and `nginx-security.conf`, prevented auto-removal of `storage/installed` on installed sites, and failed closed in `InstallerGuard` on DB errors for installed instances.
    - **100% Automated Test Coverage:** Validated by `V472SecurityHardeningTest.php`.
81. **Extensible Billing Gateway Plugin Architecture & Dependency Security Updates (v4.7.3)** — Core billing extensibility and dependency security hardening:
    - **Dynamic Gateway Registration (`SubscriptionGatewaySettings`, `BillingGatewayRegistry`):** Added `registerGateway()`, `unregisterGateway()`, `allDefaults()`, `secretFieldsFor()`, `supportsMode()`, `billing_registered_gateways` / `billing_gateway_admin_definition` filter hooks, and dynamic `gatewayLabel()` resolution in `BillingOrder` and `BillingTransaction`.
    - **Admin Validation & UI Hooks (`AdminBillingController`, `admin::admin.billing.gateways`):** Added `billing_gateway_validation_rules` filter, custom icon/badge/setup-guide rendering, and `billing_gateway_admin_fields` / `billing_gateway_admin_after_form` action hooks.
    - **Dependency Security Hardening (`composer.lock`, `package.json`, `package-lock.json`):** Updated `laravel/framework` (PR #151), bumped `vite` to `^8.4.5` (Dependabot alert #119), and bumped `axios` from `1.20.0` to `1.22.0` (PR #152) resolving Dependabot alerts #120 (`GHSA-6746-99mh-37fc`, High, `CWE-1321`) and #121 (`GHSA-26pv-57r2-4g6r`, Moderate, `CWE-918`). Verified clean `npm audit` (`0 vulnerabilities`).

---


## 3. Technology Stack & Dependencies

| Layer | Technology |
|-------|-----------|
| Backend | Laravel 12, PHP 8.2+ |
| ORM | Eloquent (40+ models) |
| Auth | Laravel Auth + Sanctum (API), Social OAuth via Socialite (Google, Facebook) |
| Templates | Blade (theme-namespaced as `theme::`) |
| CSS/JS | Bootstrap 5, FontAwesome 6, SCEditor (forum), StackEdit (Wiki MDL), custom vanilla JS |
| DB | MySQL/MariaDB via PDO |
| Caching | File-based (configurable) |
| Sessions | File-based (configurable) |
| Queues | Database (default) / Redis / Sync (configurable via `config/queue.php`) |
| Mail | SMTP (database-configurable via `MailConfigServiceProvider`) |
| Mobile App | Flutter 3.27+, Dart, Riverpod, Dio, flutter_html, url_launcher |
| Dev tools | PHPUnit 11, Faker, Pint, Pail |

**Key composer packages:** `laravel/framework`, `laravel/socialite`, `laravel/tinker`, `laravel/sanctum`

---

## 4. Directory Structure

```
myads/
├── .github/                # GitHub templates, workflows, and sponsorship configuration
│   ├── ISSUE_TEMPLATE/     # Structured bug report, feature request, and issue config forms
│   ├── workflows/          # GitHub Actions CI/CD workflows (tests.yml)
│   ├── FUNDING.yml         # Sponsorship configuration (Patreon, Ko-fi, Ba9chich)
│   ├── PULL_REQUEST_TEMPLATE.md # PR description & checklist template
│   └── dependabot.yml      # Dependency update configuration
├── admin_themes/           # Admin-only themes (Duralux lives here)
│   └── default/
│       ├── assets/         # Admin CSS, JS, images
│       └── views/          # Admin Blade templates via `admin::`
├── app/
│   ├── Console/Commands/  # Artisan commands such as update safety preflight
│   ├── Helpers/           # Hooks.php (WordPress-like action/filter system)
│   ├── helpers.php         # Global helpers: theme_asset(), ads_site(), locale_direction(), is_locale_rtl(), http_secure()
│   ├── Http/
│   │   ├── Controllers/    # 50+ controllers (see §5)
│   │   └── Middleware/     # AdminMiddleware, SetLocale, UpdateUserOnline, CheckSystemVersion, InstallerGuard, TrackSeoMetrics, RequireMobileApiKey, SecurityHeaders
│   ├── Models/             # 50+ Eloquent models (see §6)
│   ├── Providers/          # AppServiceProvider, ThemeServiceProvider, PluginServiceProvider, InstallerServiceProvider, MailConfigServiceProvider
│   ├── Services/           # Business logic services (see §7)
│   ├── Support/            # Value objects, formatters, settings bags, version metadata, embed code generators
│   ├── Traits/             # HasPrivacy
│   └── View/Components/    # WidgetColumn
├── bootstrap/
├── config/                 # Standard Laravel config (app, auth, cache, database, etc.)
├── database/
│   ├── migrations/         # 44 migration files (chronological, prefixed by date)
│   ├── seeders/            # DatabaseSeeder.php
│   └── factories/
├── Documents/              # Project documentation (README, API_DOCS, changelogs, guides)
├── installer/              # Visual web installer (views/)
├── lang/                   # 9 languages: ar, de, en, es, fa, fr, it, pt, tr
├── myads_app/              # Mobile App (Flutter Phase 1) - Community Feed, Social & Multimedia
│   ├── lib/
│   │   ├── core/           # App routes, themes, network clients, state providers
│   │   ├── features/       # Modular features (auth, home, posts)
│   │   └── main.dart       # App entry point
│   └── pubspec.yaml
│   └── {locale}/
│       ├── messages.php    # Main translation file (thousands of keys)
│       ├── auth.php
│       ├── pagination.php
│       ├── passwords.php
│       └── validation.php
├── plugins/                # Plugin directory (each plugin in its own folder)
├── public/                 # Web root (when document root points here)
│   ├── assets/
│   ├── themes/             # Symlinked or served theme assets
│   └── upload/             # User uploads (avatars, banners, images)
├── resources/
│   ├── views/              # Minimal (welcome.blade.php, widget component)
│   ├── css/
│   └── js/
├── routes/
│   ├── web.php             # ~500 lines, all web routes (see §8)
│   ├── api.php             # REST API routes (Sanctum-based, alpha)
│   ├── installer.php       # Installer routes
│   └── console.php
├── storage/
├── tests/
│   ├── Feature/            # 99 feature tests (including PluginMigrationActivationTest.php, ThemeAjaxActivationTest.php & AdminDashboardAjaxTest.php)
│   ├── Unit/
│   └── Concerns/           # SeedsSiteSettings trait
├── themes/
│   └── default/
│       ├── theme.json      # Theme metadata
│       ├── assets/         # CSS, JS, images (admin-duralux/ for admin)
│       └── views/          # All Blade templates (see §9)
├── upload/                 # Legacy upload directory
├── .env.example            # Environment template
├── .htaccess               # Subdirectory routing to public/
├── CODE_OF_CONDUCT.md      # Contributor Covenant Code of Conduct
├── CONTRIBUTING.md         # Contribution guidelines and developer setup
├── composer.json
├── package.json
├── vite.config.js
└── artisan
```

---

## 5. Controllers Reference

| Controller | Purpose |
|-----------|---------|
| `AuthController` | Login, register, logout |
| `SocialAuthController` | Google/Facebook OAuth |
| `ForgotPasswordController` | Password reset flow |
| `HomeController` | Dashboard (`/home`), zero-reload AJAX points conversion, peer transfer, and voucher generation/redemption |
| `PortalController` | Community feed (`/portal`), smart feed algorithm |
| `StatusController` | Create posts (text, link, gallery, repost, multimedia: video, audio, file, music, clips), image upload, link preview |
| `CommentController` | Load, store, delete comments, true threaded replies (`parent_id`), eager-loaded `replies.user`, and profanity filter |
| `ReactionController` | Toggle reactions |
| `MentionController` | `@mention` user lookup |
| `ForumController` | Forum index, categories, topics, CRUD, moderation |
| `DirectoryController` | Web directory CRUD, categories, metadata fetch |
| `StoreController` | Store products, customer 5-star reviews submission/deletion, media preview attachments, downloads, knowledgebase, and buyer library (`/store/my-purchases`) |
| `LicenseApiController` | Verification endpoint for paid plugins |
| `MarketplaceExtensionFeedController` | Marketplace extension discovery feed and secure auto-update checker/download handlers |
| `AdsController` | Banner/link ad management, embed codes, promote, referrals |
| `StatusPromotionController` | Member promoted-post campaigns: create quote, purchase, dashboard |
| `SearchLiveController` | Live global search AJAX endpoint (`/search/live`) across Users, Products, Forum Topics, and Posts |
| `SmartAdsController` | Smart ads CRUD, embed code |
| `AdsServingController` | Public ad serving endpoints (`bn.php`, `link.php`, `smart.php`, embed scripts) |
| `CustomAdsController` | Member custom ad placements, marketplace requests, private invites, deal lifecycle, code, and analytics views |
| `CustomAdsServingController` | Public custom ad embed, serving, impression/click tracking, and click redirects |
| `VisitController` | Visit exchange system (AJAX token-based verification, 7-layer anti-fraud: daily cap, JS math challenge, token expiry, replay prevention, focus detection, IP monitoring, PointLedgerService integration) |
| `YoutubeAdvertiserController` | YouTube campaigns and views exchange |
| `YoutubeExchangeController` | YouTube watch and earn points |
| `VideoHubController` | YouTube-style Video Hub page (`/video` and `/video/{filter}`), category/tag filter pills, multi-source video thumbnail resolution engine, search filtering, and Shorts shelf |
| `ProfileController` | Profile view/edit, follow, privacy, sessions/revocation, badges, history, personal activity timeline |
| `UserBlockController` | User block management, block creation view, and blocked users dashboard |
| `MessageController` | Private messaging |
| `NotificationController` | Notification center, mark-all-read |
| `OrderRequestController` | Marketplace request discovery, CRUD, workflow actions, and completion ratings |
| `OrderOfferController` | Structured marketplace offer create/update/withdraw flows |
| `BillingController` | Member paid plans catalog, billing dashboard, purchases, receipts, returns, webhooks |
| `NewsController` | Public news pages |
| `ReportController` | Content and member profile reporting with 7 standardized categories, duplicate prevention, and automated quarantine evaluation |
| `Api\SettingsController` | Mobile API endpoints for member settings, privacy, social links, sessions, and points ledger |
| `TagController` | Tag/hashtag pages |
| `PageController` | Static pages (privacy, terms, refund, custom) |
| `AdminController` | **Main admin controller** — users (overhauled `@.superdesign` suite with 5 global KPIs, debounced search, sorting, inline verification, and 7 interactive modals), ads & traffic management (overhauled `@.superdesign` suite across banners, links, visits, smart ads, and ads hub with zero-reload AJAX, live previews, inline status toggles, and bulk operations), forum, directory, store (supervision, reviews moderation at `/admin/store/reviews`, and sales intelligence at `/admin/store/sales`), widgets (redesigned `@.superdesign` hub with `place` pre-selection & location filter chips), menus, plugins & themes (zero-reload AJAX activate/deactivate endpoints and asset serving), settings (including performance settings and system monitor), news, reports (professional moderation suite at `/admin/reports` with executive Action Modal and 5 enforcement actions), knowledgebase, KB categories CRUD, maintenance mode settings, and the **Instant Admin Dashboard Sequential AJAX Endpoints** (`ajaxDashboardKpis`, `ajaxDashboardReactions`, `ajaxDashboardActivity`, `ajaxDashboardAdCharts`, `ajaxDashboardCommunityCharts`, `ajaxDashboardVersionCheck`) |
| `AdminAdminsController` | Admin ACL management |
| `AdminBillingController` | Admin billing suite (`/admin/billing/*`): overview, settings, subscription plans, orders, order details & manual review (bank transfer receipts, admin notes, local test webhook simulation), transactions, currencies, and payment gateways |
| `AdminOrderController` | Admin marketplace dashboard and moderation actions for service requests |
| `AdminSeoController` | SEO suite admin (Dashboard, Settings, Head Meta, Custom Rules, Indexing & Robots, Ads.txt, and Performance/DB Cleanup integration) |
| `AdminPageController` | Custom pages admin CRUD |
| `AdminMailSettingsController` | Database-driven mail configuration admin page (`/admin/settings/mail`) |
| `AdminSecurityController` | Admin security settings (`/admin/security`), including IP bans, force HTTPS, login CAPTCHA, and registration controls |
| `AdminStatusPromotionController` | Admin monitoring and settings for promoted community posts |
| `AdminCustomAdsController` | Admin custom ads dashboard, settings, creative review, and placement/deal moderation |
| `AdminYoutubeController` | Admin YouTube campaigns and settings management |
| `AdminUpdatesController` | System update management and "About MYADS" post-update page (`/admin/about`) |
| `AdminMediaController` | **Media Manager** — administrative hub for monitoring, drag-and-drop uploading, multi-media previewing (images, HTML5 video/audio, code), renaming, filtering, sorting, bulk deleting, and caching media files (`/admin/media`) |
| `SitemapController` | Dynamic sitemap generation |
| `SeoPublicController` | Public robots.txt |
| `SeoCheckerController` | Free SEO Checker frontend (analysis, landing page) |
| `AdminSeoCheckerController` | Admin settings for SEO Checker permissions |
| `CaptchaController` | CAPTCHA image generation |
| `InstallerController` | Visual web installer |
| `SupportForumController` | Dedicated Support Forum (`/support`): category filtering, ask question, topic view, reply submission, mark solution |
| `SupportTicketController` | Technical Support Tickets (`/tickets`): ticket creation with collision-free reference numbers, member ticket conversation, attachments, close ticket |
| `AdminSupportController` | Support Admin Hub: tickets management (`/admin/tickets`), replies, status/priority updates, support forum categories CRUD (`/admin/support/categories`), topic pinning/locking/deletion (`/admin/support/topics`) |

---

## 6. Key Models

| Model | Table | Purpose |
|-------|-------|---------|
| `User` | `users` | Members. `id=1` is super-admin. Has `pts` (points), ad credits, verified status, and uses `HasApiTokens` for API authentication |
| `Setting` | `setting` | Single-row site settings (name, description, theme slug, etc.) |
| `Option` | `options` | Key-value config store (plugins active state, misc settings, `last_seen_about_version` tracking) |
| `Status` | `status` | Community feed posts. `s_type`: `0` (community post), `1` (directory listing), `2` (regular forum topic), `4` (forum image/gallery post), `5` (news article), `6` (order request), `10` (video), `11` (audio), `12` (file), `13` (music), `14` (clips), `100` (forum text post), `205` (knowledgebase), `7867` (store product). |
| `StatusPromotion` | `status_promotions` | Paid promoted-post campaigns shown inside the community feed |
| `StatusLinkPreview` | `status_link_previews` | Link previews for posts |
| `StatusMention` | `status_mentions` | @mention records |
| `StatusRepost` | `status_reposts` | Quote repost records |
| `ForumTopic` | `forum` | Forum topics. Note: category column is `cat`, user relationship is `user`, pinned column is `is_pinned`. |
| `ForumComment` | `f_comment` | Forum/activity comments |
| `ForumCategory` | `f_cat` | Forum categories. Note: `visibility` is an integer: `0` (Public), `1` (Members), `2` (Moderators). |
| `ForumModerator` | `forum_moderators` | Moderator assignments |
| `ForumAttachment` | `forum_attachments` | File attachments |
| `Banner` | `banner` | Banner ads |
| `BannerImpression` | `banner_impressions` | Banner tracking |
| `Link` | `link` | Text/link ads |
| `SmartAd` | `smart_ads` | Smart ad campaigns |
| `SmartAdImpression` | `smart_ad_impressions` | Smart ad tracking |
| `CustomAdPlacement` | `custom_ad_placements` | Publisher-owned custom ad space with format, size, visibility, styling, and embed key |
| `CustomAdDeal` | `custom_ad_deals` | Publisher/advertiser agreement with source, status, payment type, PTS reservation, dates, and counters |
| `CustomAdCreative` | `custom_ad_creatives` | Approved/pending/rejected ready-made banner/text/native creative attached to a custom ad deal |
| `CustomAdEvent` | `custom_ad_events` | Independent custom ad impression/click log with visitor key, referrer, country, device, and timestamp |
| `CustomAdPayout` | `custom_ad_payouts` | Daily PTS payout and refund ledger for custom ad deals |
| `Visit` | `visit` | Visit exchange entries |
| `YtVideo` | `yt_videos` | YouTube campaigns |
| `YtViewsLog` | `yt_views_log` | Log of watched YouTube videos by members |
| `Directory` | `directory` | Website directory listings |
| `DirectoryCategory` | `directory_cat` | Directory categories |
| `Product` | `options` | Store products. Note: Maps to `options` table with `o_type=store`. Uses `current_price` (price), `product_description` (description), `product_image` (thumbnail), `product_category` (category). Does not have a `vu` (view count) column. |
| `ProductFile` | `product_files` | Store file versions |
| `ProductLicense` | `product_licenses` | Binds purchased products to license keys and active client domains |
| `ProductReview` | `product_reviews` | 5-star customer ratings, verified buyer badge resolution via product licenses, review titles and comments |
| `ProductMedia` | `product_media` | Store product screenshot galleries, live demo URL links, and video preview embeds |
| `StoreSale` | `store_sales` | Temporary product sales with discounted price and start/end dates |
| `StoreDiscountCode` | `store_discount_codes` | Promotional codes generated by sellers or admins for store items |
| `StoreDiscountRedemption` | `store_discount_redemptions` | Log of used discount codes to enforce max usage limits |
| `Knowledgebase` | `options` | Wiki-style articles per product (Markdown-based), scoped model with global `knowledgebase` + `o_order=0` scope, optional `kb_category_id` FK |
| `KbCategory` | `kb_categories` | Knowledgebase article categories with auto-generated slug, sort order, and `articles()` relationship |
| `Message` | `message` | Private messages |
| `Notification` | `notification` | User notifications |
| `News` | `news` | News articles |
| `Report` | `report` | Content and profile reports with 7 standardized categories, quarantine status, and moderator resolutions |
| `ModerationLog` | `moderation_logs` | Immutable audit trail of executive moderation enforcement actions |
| `UserWarning` | `user_warnings` | Official user strikes, warnings history, and PTS point penalties |
| `Like` | `like` | Reactions + follows |
| `Menu` | `menu` | Navigation menus |
| `Page` | `pages` | Custom static pages |
| `Badge` / `UserBadge` / `BadgeShowcase` | `badges` / `user_badges` / `badge_showcase` | Gamification badges |
| `PointTransaction` | `point_transactions` | Points ledger |
| `Quest` / `QuestProgress` | `quests` / `quest_progress` | Daily/weekly quests |
| `OrderRequest` | `order_requests` | Service marketplace requests with budget, delivery, workflow, and awarded-offer tracking |
| `OrderOffer` | `order_offers` | Structured provider offers attached to service requests |
| `OrderContract` | `order_contracts` | Awarded-offer snapshots that drive execution and completion state |
| `SubscriptionPlan` | `subscription_plans` | Paid plan catalog with pricing, duration, bullets, and entitlements |
| `MemberSubscription` | `member_subscriptions` | Active/queued/expired member subscription lifecycle records |
| `BillingOrder` | `billing_orders` | Subscription checkout orders and manual-review state |
| `BillingTransaction` | `billing_transactions` | Minimal payment event log per order |
| `BillingCurrency` | `billing_currencies` | Billing currencies, base-currency flag, and manual exchange rates |
| `SiteAdmin` | `site_admins` | Admin ACL (module-scoped permissions) |
| `UserPrivacySetting` | `user_privacy_settings` | Per-member privacy controls |
| `UserBlock` | `user_blocks` | User-to-user blocking rules (messages_only, full_platform) and optional expiration dates |
| `MailSetting` | `mail_settings` | Singleton mail configuration (mailer, host, port, credentials, encryption, sender info) with encrypted password |
| `SeoSetting` / `SeoRule` / `SeoDailyMetric` | `seo_settings` / `seo_rules` / `seo_daily_metrics` | SEO engine |
| `DeveloperApp` | `developer_apps` | Third-party developer OAuth 2.0 applications with client credentials, redirect URIs, requested scopes, and moderation status |
| `DeveloperAccessToken` | `developer_access_tokens` | Bearer access tokens issued to third-party developer apps with scoped permissions and expiration |
| `DeveloperRefreshToken` | `developer_refresh_tokens` | Refresh tokens for renewing developer access tokens |
| `DeveloperAuthorization` | `developer_authorizations` | User-authorized app permissions record for third-party OAuth access |
| `DeveloperAuthorizationCode` | `developer_authorization_codes` | Short-lived OAuth authorization codes exchanged for tokens |
| `SupportCategory` | `support_categories` | Dedicated support forum categories with bilingual names, description, icons, colors, sort orders, and active toggle |
| `SupportTopic` | `support_topics` | Dedicated support questions/topics with views, pinned/locked status, replies count, and solution resolution |
| `SupportReply` | `support_replies` | Support replies with solution flag (`is_solution`) and rich content |
| `SupportTicket` | `support_tickets` | Technical support tickets with unique reference code (`TKT-YYYYMMDD-XXXX`), department, priority, status, and last reply tracker |
| `SupportTicketMessage` | `support_ticket_messages` | Individual ticket messages, admin reply flag (`is_admin_reply`), and file attachments (`upload/support/`) |

---

## 7. Key Services

| Service | Purpose |
|---------|---------|
| `FeedService` | Hybrid ranking algorithm for `/portal?filter=all` (recency, follows, affinity, social proof, reactions, diversity penalties) |
| `AdminAccessService` | Centralized admin ACL — checks if user can access admin routes by module |
| `DeveloperScopeCatalog` | Centralized OAuth 2.0 permission catalog defining 27 scopes across 7 categories with sensitivity flags and i18n support |
| `DeveloperOAuthService` | Handles OAuth 2.0 authorization code generation, token exchange, verification, and revocation |
| `DeveloperEligibilityService` | Evaluates user eligibility requirements (account age, points, verification) to register developer applications |
| `PointLedgerService` | Awards/deducts PTS, records transactions |
| `GamificationService` | Centralized badge/quest progress tracking (handles daily/weekly premium quests and 20+ dynamic engagement badges) |
| `UserPrivacyService` | Enforces per-member privacy rules across profile, DMs, mentions, reposts |
| `UserBlockService` | Manages block creation, expiration, querying, and enforces block boundaries between users |
| `MentionService` | Extracts and stores @mentions, sends notifications |
| `ContentFormatter` | Shared formatter for hashtags, links, Markdown, mentions |
| `LinkPreviewService` | Fetches URL metadata for link posts |
| `NotificationService` | Creates and manages notifications |
| `StatusActivityService` | Status/activity card rendering logic (bulk eager-loading optimized, supports `LengthAwarePaginator` for Mobile API hydration) |
| `StatusPostService` | Centralized business logic for creating, editing, and deleting community statuses across Web and Mobile (supports 9 post kinds, array multipart keys `images[]`/`videos[]`/`audios[]`/`files[]`, video titles & cover thumbnails, live link previews, and directory publishing) |
| `ReactionService` | Centralized atomic reaction processing, input whitelisting, owner notification resolution, and Web/Mobile API parity across 11+ item types |
| `StatusPromotionPricingService` | Smart PTS pricing, delivery caps, duration estimates, and active-subscription discount support for promoted posts |
| `StatusPromotionService` | Campaign creation, feed injection, pacing, progress tracking, and admin actions for promoted posts |
| `OrderOfferService` | Validates and persists structured marketplace offers, including legacy compatibility mapping |
| `OrderContractService` | Freezes awarded-offer snapshots into executable marketplace contracts |
| `OrderWorkflowService` | Enforces marketplace authorization and transitions for award, start, delivery, completion, close, and cancellation |
| `BillingGatewayRegistry` | Resolves enabled payment gateways and prepares admin/member gateway definitions |
| `BillingCurrencyService` | Base currency, conversions, supported currency filtering, and currency CRUD helpers |
| `SubscriptionPlanService` | Plan CRUD, search/pagination, snapshots, and entitlement normalization |
| `SubscriptionLifecycleService` | Order creation, receipt upload, payment completion, manual bank-transfer review, and active/queued subscription transitions |
| `SubscriptionEntitlementService` | Applies subscription entitlements (PTS, ad credits, profile badge, promotion discount) |
| `PluginManager` | Discovers, activates, and manages plugins (including automated database migration execution on activation/upgrades via Artisan) |
| `ThemeManager` | Theme discovery and management |
| `SeoManager` | Centralized SEO context (titles, OG, structured data) |
| `SeoAuditService` / `SeoMetricsService` | SEO analytics and auditing |
| `RobotsTxtService` | Dynamic robots.txt generation |
| `SmartAdAnalyzer` | Analyzes landing pages for Smart Ads metadata |
| `SmartAdGeoResolver` | Geo-targeting for Smart Ads |
| `MaintenanceModeManager` | Stores maintenance state, uploads the maintenance logo, handles emergency bypass, and writes maintenance logs |
| `ReleaseUpdateService` | Applies downloaded release packages, runs migrations, clears caches, and centralizes updater file replacement |
| `V420SchemaService` | Graceful fallback detection for incomplete v4.2.0 upgrades, including the `subscriptions_billing` feature set |
| `TestingSafetyGuard` | Hard-fails tests unless they are using the isolated SQLite testing database |
| `UpdateSafetyService` | Preflight safety checks for updates: DB connection, writable paths, pending migrations, destructive migration detection |
| `AdminNotificationService` | Aggregates pending admin tasks (billing, reports, updates) with permission-aware filtering |
| `AdStatsService` | Generates hourly click heatmaps for ad performance analytics |
| `AdGeoService` | (WIP) Resolves member location for country-based ad targeting |
| `CustomAdServingService` | Selects active custom ad deals, renders safe banner/text/native markup, and records impressions/clicks |
| `CustomAdSettlementService` | Accepts/rejects/cancels custom ad deals, reserves/refunds PTS, and releases daily publisher payouts |
| `CustomAdAnalyticsService` | Aggregates custom ad summaries, daily/hourly series, referrers, countries, devices, and CTR |
| `MessageConversationService` | Manages message conversation resolution, partner lookup, pagination, unread counts, and read-state updates (optimized MAX(id_msg) memory fetching) |
| `BannerImageUploadService` | Handles banner creative image uploads (validation, unique naming, `upload/banners/` storage) with intelligent fallback to image URLs or existing creatives for user and admin banner forms |
| `MailConfigServiceProvider` | Boots early to override `config('mail.*')` from the `mail_settings` database table at runtime, with graceful fallback |
| `ModerationService` | Centralized community moderation service handling report category normalization, automated quarantine checks ($\ge 3$ reports threshold), profanity/banned words dictionary detection (`moderation_banned_words`), and administrative enforcement actions (dismiss, hide, delete with PTS deduction, official strikes, IP banning) with immutable logging in `moderation_logs` |

---

## 8. Routing Patterns

### Route Files
- **`routes/web.php`** (~500 lines) — All web routes
- **`routes/api.php`** — REST API (Sanctum, Phase 1 Mobile App features)
- **`routes/installer.php`** — Installer wizard

### URL Conventions
| Pattern | Example | Purpose |
|---------|---------|---------|
| `/f{id}` | `/f3` | Forum category |
| `/t{id}` | `/t42` | Forum topic |
| `/u/{username}` | `/u/john` | User profile |
| `/dr{id}` | `/dr5` | Directory listing (short) |
| `/quests` | `/quests` | Premium Quests Hub |
| `/cat/{id}` | `/cat/12` | Directory category (legacy alias) |
| `/kb/{name}:{article}` | `/kb/MyScript:setup` | Wiki article (redirects to create if missing) |
| `/kb/{name}?st={article}` | `/kb/MyScript?st=setup` | Wiki-style create/find article |
| `/e{id}`, `/p{id}` | `/e1` | Legacy profile redirects |
| `/my-activity` | `/my-activity` | Member personal activity timeline |
| `/store/discounts` | `/store/discounts` | Member dashboard for generating and managing store discount codes |
| `/store/discounts/validate` | `/store/discounts/validate` | Public AJAX endpoint for validating coupons during checkout |
| `/admin/store/discounts` | `/admin/store/discounts` | Admin dashboard for global/category store coupons |
| `/store/{name}/downloads` | `/store/my-script/downloads` | Store product publishers dashboard for tracking downloads |
| `/store/{name}/updates-management` | `/store/my-script/updates-management` | Store product publishers dashboard for managing updates |
| `/ads/posts` | `/ads/posts` | Member promoted-post campaigns dashboard |
| `/ads/posts/{status}/promote` | `/ads/posts/55/promote` | Member promoted-post setup and purchase page |
| `/ads/custom` | `/ads/custom` | Member custom ads dashboard for placements and deals |
| `/ads/custom/marketplace` | `/ads/custom/marketplace` | Discoverable custom ad placement marketplace |
| `/ads/custom/placements/{placement}/code` | `/ads/custom/placements/15/code` | Owner-only embed code and placement analytics |
| `/embed/custom.js` | `/embed/custom.js` | Public custom ad loader script |
| `/ads/custom/serve` | `/ads/custom/serve?placement=cap_x` | Public custom ad serving endpoint |
| `/ads/custom/click/{token}` | `/ads/custom/click/abc` | Custom ad click tracking and redirect endpoint |
| `/youtube/exchange` | `/youtube/exchange` | Member YouTube views exchange dashboard |
| `/youtube/advertiser` | `/youtube/advertiser` | Member YouTube campaigns dashboard |
| `/admin/ads/posts` | `/admin/ads/posts` | Admin monitoring for all promoted-post campaigns |
| `/admin/ads/posts/settings` | `/admin/ads/posts/settings` | Admin pricing and delivery settings for promoted posts |
| `/admin/ads/custom` | `/admin/ads/custom` | Admin custom ads placements/deals dashboard |
| `/admin/ads/custom/settings` | `/admin/ads/custom/settings` | Admin custom ads service, marketplace, review, and PTS limit settings |
| `/admin/youtube` | `/admin/youtube` | Admin YouTube campaigns management dashboard |
| `/admin/youtube/settings` | `/admin/youtube/settings` | Admin YouTube settings for view limits and costs |
| `/admin/maintenance` | `/admin/maintenance` | Admin maintenance dashboard, toggle, message, and logo settings |
| `/admin/maintenance/settings` | `/admin/maintenance/settings` | Persists maintenance mode configuration from the admin panel |
| `/admin/kb/categories` | `/admin/kb/categories` | Admin KB categories CRUD (create, edit, delete) with article counts |
| `/plans` | `/plans` | Public/member paid plans catalog (hidden when billing is disabled) |
| `/settings/billing` | `/settings/billing` | Member billing dashboard and subscription history |
| `/billing/orders/{order}` | `/billing/orders/15` | Member order details and bank-transfer receipt upload |
| `/billing/apple-pay/simulate/{order}` | `/billing/apple-pay/simulate/15` | Premium Apple Pay FaceID simulation checkout screen |
| `/orders` | `/orders?status=open` | Service marketplace discovery and filtering |
| `/orders/mine` | `/orders/mine` | Member dashboard for owned service requests |
| `/orders/offers` | `/orders/offers` | Provider dashboard for submitted marketplace offers |
| `/orders/{order}` | `/orders/44` | Service marketplace request detail and workflow page |
| `/billing/return/{gateway}/{order}` | `/billing/return/stripe/15` | Hosted checkout return handler |
| `/billing/webhook/{gateway}` | `/billing/webhook/paypal` | Payment gateway webhook endpoint |
| `/admin/billing` | `/admin/billing` | Admin billing overview and financial KPI dashboard |
| `/admin/billing/orders` | `/admin/billing/orders` | Admin orders listing with status filters and AJAX badges |
| `/admin/billing/orders/{order}` | `/admin/billing/orders/15` | Admin order inspection, receipt preview, and review actions |
| `/admin/billing/plans` | `/admin/billing/plans` | Admin subscription plan management hub |
| `/admin/billing/currencies` | `/admin/billing/currencies` | Admin billing currencies and exchange rates manager |
| `/admin/billing/gateways` | `/admin/billing/gateways` | Admin gateway configuration for Stripe, PayPal, Bank Transfer, Lemon Squeezy, Paddle, Tabby, Flouci, and Apple Pay |
| `/admin/billing/transactions` | `/admin/billing/transactions` | Admin transaction log and audit timeline |
| `/admin/billing/settings` | `/admin/billing/settings` | Admin global billing and subscription settings |
| `/admin/orders` | `/admin/orders` | Admin marketplace moderation dashboard under the `community` ACL scope |
| `/admin/reports` | `/admin/reports` | Professional social moderation suite, KPI cards, and executive action workflows |
| `/store/my-purchases` | `/store/my-purchases` | Customer digital goods library with instant license keys and downloads |
| `/admin/store/reviews` | `/admin/store/reviews` | Admin store reviews moderation dashboard |
| `/admin/store/sales` | `/admin/store/sales` | Admin store sales & licenses intelligence dashboard |
| `/api/statuses/{status}/report` | `/api/statuses/12/report` | Sanctum mobile/web status reporting endpoint |
| `/api/profile/{identifier}/report` | `/api/profile/john/report` | Sanctum mobile/web member profile reporting endpoint |
| `/admin/settings/mail` | `/admin/settings/mail` | Database-driven mail configuration (SMTP, sendmail, log, array) |
| `/admin/security` | `/admin/security` | Admin security settings dashboard (HTTPS, CAPTCHA, IP blocks) |
| `/admin/media` | `/admin/media` | Admin Media Manager dashboard and file operations |
| `/admin/dashboard/ajax/*` | `/admin/dashboard/ajax/kpis` | Dedicated sequential AJAX endpoints for progressive admin dashboard data hydration (KPIs, reactions, activity, charts, updates) |
| `/api/license/verify` | `/api/license/verify` | Verification endpoint for paid plugins |
| `/api/marketplace/extensions/plugins` | `/api/marketplace/extensions/plugins` | Marketplace plugin feed & auto-update check endpoint |
| `/api/marketplace/extensions/themes` | `/api/marketplace/extensions/themes` | Marketplace themes discovery feed endpoint |
| `/api/marketplace/extensions/download` | `/api/marketplace/extensions/download` | Secure plugin and extension zip package download endpoint |
| `/visits/verify` | `POST /visits/verify` | Token-based visit verification endpoint (anti-fraud) |
| `/share` | `/share?text={content}` | External share endpoint (requires auth) |
| `/developer` | `/developer` | Developer Platform hub, apps dashboard, and API documentation |
| `/developer/apps/create` | `/developer/apps/create` | Third-party developer application creation wizard with categorized scopes |
| `/developer/apps/{app}` | `/developer/apps/5` | Developer application management, client secret rotation, and widget codes |
| `/oauth/authorize` | `/oauth/authorize` | OAuth 2.0 user consent & authorization screen |
| `/oauth/token` | `POST /oauth/token` | OAuth 2.0 authorization code and refresh token exchange endpoint |
| `/api/developer/v1/*` | `GET/POST /api/developer/v1/*` | Developer API v1 endpoints with Bearer token authentication |
| `/refund` | `/refund` | Refund policy legal page |
| `/support` | `/support` | Dedicated Support Forum homepage with category cards, latest questions, and solved filters |
| `/support/category/{slug}` | `/support/category/technical` | Support questions filtered by category |
| `/support/ask` | `/support/ask` | Submit new technical support inquiry with category selection and guidelines |
| `/support/topic/{id}/{slug?}` | `/support/topic/15` | Support topic discussion, replies stream, and solution marking |
| `/tickets` | `/tickets` | Member Technical Support Tickets dashboard with status badges and department tags |
| `/tickets/create` | `/tickets/create` | Open new support ticket with department, priority, and attachments |
| `/tickets/{ticketNumber}` | `/tickets/TKT-20261026-A1B2` | Ticket conversation view, member replies, and ticket close action |
| `/admin/tickets` | `/admin/tickets` | Admin Technical Support Tickets management dashboard with filters and KPI cards |
| `/admin/tickets/{id}` | `/admin/tickets/4` | Admin ticket reply, status transitions, and priority controls |
| `/admin/support/categories` | `/admin/support/categories` | Admin support categories management (CRUD) |
| `/admin/support/topics` | `/admin/support/topics` | Admin support topics moderation (pin, lock, delete) |

### Middleware Groups
- **`auth`** — Standard Laravel auth
- **`admin`** — `AdminMiddleware` (checks `AdminAccessService`)
- **Global middleware** — `SecurityHeaders`, `SetLocale`, `CheckForMaintenanceMode`, `UpdateUserOnline`, `CheckSystemVersion`, `InstallerGuard`, `TrackSeoMetrics`
- **API rate limiting** — Public auth endpoints use `throttle` middleware: `/api/login` (5/min), `/api/register` (3/min), `/api/license/verify` (10/min), Developer API v1 (30/min)

### Orders Workflow Routes
- Member offer CRUD uses `/orders/{order}/offers` and `/orders/offers/{offer}`.
- Member workflow actions use `/orders/{order}/award`, `/start`, `/deliver`, `/complete`, `/cancel`, and `/close`.
- Legacy compatibility aliases remain available at `/orders/{order}/select-best` and `/orders/{order}/rate-offer`.

### Admin Routes
All under `/admin` prefix with `['auth', 'admin']` middleware.

---

## 9. Theme & View System

### View Namespacing
Public/member views use `theme::`, while admin views use `admin::`. Examples:
```blade
return view('theme::home', $data);
return view('admin::admin.billing.overview', $data);
@include('theme::partials.header.nav')
```

### View Directory (themes/default/views/)
```
layouts/       → master.blade.php (public), admin.blade.php, app.blade.php
partials/      → header/, activity/ (types/), ajax/, forum/, status/, widgets/
admin/         → All admin panel views (Duralux theme)
auth/          → login, register, password reset
portal/        → Community feed
forum/         → Forum pages
directory/     → Directory pages
store/         → Store pages
ads/           → Ad management views + serving views
ads/posts/     → Member promoted-post setup + dashboard
ads/custom/    → Member custom ads dashboard, placement forms, marketplace, deal forms, code, and analytics
profile/       → Profile, settings, privacy, badges, history
messages/      → Private messaging
notifications/ → Notification center
orders/        → Service marketplace discovery, request form, detail, mine, offers, and shared partials
news/          → News pages
visits/        → Visit exchange
pages/         → Static pages (privacy, terms, refund, custom)
billing/       → Member billing catalog, dashboard, order details
```

### Admin Theme Directory (`admin_themes/default/views/`)
```
layouts/       → admin shell layout (`admin::layouts.admin`)
admin/billing/ → Billing hub, plans, orders, transactions, currencies, gateways
admin/orders/  → Marketplace moderation dashboard and request detail views
admin/custom_ads/ → Custom ads admin dashboard and settings
admin/media/   → Media Manager dashboard and modals
admin/partials/→ Asynchronous dashboard partials (dashboard_kpis, dashboard_reactions, dashboard_activity)
admin/mail_settings.blade.php → Database-driven mail configuration form
```

### Theme Assets Helper
```blade
{{ theme_asset('css/styles.css') }}
<!-- Resolves to: /themes/{active_theme}/assets/css/styles.css -->
```

---

## 10. Localization (i18n)

- **9 languages:** `en`, `ar`, `de`, `es`, `fa`, `fr`, `it`, `pt`, `tr`
- **RTL languages:** `ar`, `fa` — detected via `locale_direction()` / `is_locale_rtl()`
- **Main file:** `lang/{locale}/messages.php` (thousands of keys)
- **Usage:** `__('messages.key_name')` or `@lang('messages.key_name')`
- **Primary Source Language:** English is the mandatory primary language across all core Blade templates and PHP codebase files.
- **Strict Prohibition of Hardcoded Non-English Strings & Fallbacks:** Core Blade views and PHP controllers must NEVER contain hardcoded non-English strings or null-coalescing fallbacks (e.g. `?? 'Arabic fallback'`). All user-facing strings must invoke `__('messages.key')`.
- **Parameterized Pluralization & Units:** Never concatenate dynamic quantities with hardcoded language-specific unit strings (e.g. `$days . ' days'`). Always use parameterized translation strings: `__('messages.billing_duration_days_value', ['days' => $days])`.
- **Bilingual Key Parity Requirement:** Whenever a new key is added, it MUST be synchronized in both `lang/en/messages.php` and `lang/ar/messages.php` at minimum, ensuring flawless language switching with zero missing key fallbacks.
- **Switching:** Via `SetLocale` middleware, `?lang=xx` URL param, session + cookie persistence
- **RTL CSS:** Dedicated RTL override stylesheets for public theme, dark theme, and Duralux admin

---

## 11. Plugin System

- **Location:** `/plugins/{PluginName}/`
- **Metadata:** `plugin.json` (name, slug, version, author, thumbnail, latest, min_myads)
- **Boot file:** `boot.php` — loaded by `PluginServiceProvider` when activated
- **Activation state:** Stored in `options` table (`o_type = 'plugins'`)
- **Automatic Migrations:** Activating a plugin (`PluginManager::activate`) or upgrading an active plugin (`PluginManager::upgrade`) automatically runs pending database migrations located in `/plugins/{PluginName}/database/migrations/` via `Artisan::call('migrate', ['--path' => '...', '--force' => true])`. No manual visit to `/admin/maintenance` is needed.
- **Zero-Reload AJAX Management:** The `/admin/plugins` dashboard supports instant AJAX toggling for activation and deactivation (`AdminController::activatePlugin` and `deactivatePlugin`) without reloading the page, returning structured JSON, updating UI status badges, swapping action buttons, updating delete protection, and providing floating toast alerts.
- **Client-Side Live Filtering & Search:** Instant filtering chips (All, Active, Inactive, Available Updates) with dynamic counts that update in real-time on toggle, coupled with real-time keyword search across plugin titles, slugs, and descriptions, and contextual empty state messaging.
- **Hooks:** WordPress-like `add_action()` / `add_filter()` via `App\Helpers\Hooks`
- **Admin:** Upload ZIP, activate/deactivate, GitHub update checks, changelog modal
- **Safety:** Active plugins cannot be deleted; compatibility locking via `min_myads`
- **Licensing:** Standard protocol for paid plugins utilizing the `product_licenses` table and the `/api/license/verify` core API endpoint for domain-bound verification.

---

## 12. Authentication & Authorization

- **Login:** Email or username (auto-detected)
- **Social:** Google and Facebook OAuth via Socialite (optional, config-based)
- **Registration defaults:** Standard signups start with avatar `upload/avatar.png` and cover `upload/cover.jpg`. Social signups keep the provider avatar but also start with cover `upload/cover.jpg`.
- **Hashing:** Bcrypt (with legacy MD5 auto-upgrade on login)
- **Admin:** `user_id=1` is **permanent super-admin** (cannot be removed)
- **Admin ACL:** `site_admins` table with module-scoped permissions, managed via `/admin/admins`. Current module list includes `ads`, `community`, `security`, `billing`, `developers`, and other admin areas in `AdminAccessService::MODULES`.
- **CAPTCHA:** On registration
- **CSRF:** Laravel middleware on all forms (installer routes excluded). Billing webhooks are isolated exceptions via `billing/webhook/*`.
- **API Auth:** Sanctum bearer tokens + `X-API-KEY` header (query parameter acceptance removed for security)
- **API Rate Limiting:** Public auth endpoints throttled per-IP; Developer API v1 routes throttled at 30/min
- **Security Headers:** `SecurityHeaders` middleware adds `X-Content-Type-Options`, `X-Frame-Options`, `X-XSS-Protection`, `Referrer-Policy`, `Permissions-Policy`, `Strict-Transport-Security` (HTTPS only), and `Cross-Origin-Opener-Policy` to all responses
- **Upload Security:** File extension whitelist + MIME blocklist in `StatusController`, dynamic file size and type enforcement in `StatusPostService` driven by database `file_upload_settings`, and `.htaccess` in `upload/` blocks PHP execution
- **Ad Fraud Prevention:** IP-based rate limiting on banner/link impression serving (10s cooldown) and click tracking (5s cooldown) to prevent automated point farming; URL scheme validation on ad redirects to block open redirect attacks
- **Point Economy Safety:** Point conversion uses `DB::transaction()` with `lockForUpdate()` to prevent double-spend race conditions; conversion type validated against whitelist
- **Reaction Validation:** Reaction names validated against a strict whitelist (`like, love, haha, wow, sad, angry, care`) before being used in HTML output
- **Installer Guard:** `/install/update` route requires Super Admin authentication after initial installation to prevent unauthorized migration execution
- **Visit Exchange Anti-Fraud:** AJAX token-based verification model replaces instant-reward surfing; 7 protection layers: daily visit cap (50/day), JS math challenge, encrypted token expiry (300s), one-time token replay prevention via Cache, site repeat cooldown (1h), owner balance verification before PTS deduction, IP consistency monitoring between token creation and verification; browser focus detection pauses timer when tab is inactive; all points awarded via `PointLedgerService` with full transaction audit trail

---

## 13. Key Architectural Patterns

### Points System (PTS)
- Central virtual currency for the platform
- Earned by: posting, commenting, reactions, referrals, visit exchange, quest completion
- Spent on: ad credits (banner, link, smart), store purchases, and accepted Custom Ads `pts_daily` deals
- Tracked via `PointLedgerService` and `point_transactions` table

### Smart Feed Algorithm (FeedService)
- `/portal?filter=all` uses hybrid ranking: recency decay, follow boost (+20), social proof (+10), author/content affinity, reaction weight, comment weight, repost count, capped view boost, diversity penalties
- `/portal?filter=me` stays chronological (followed accounts + self)
- 5-minute cache

### Deletion Pattern
- Unified 'in-place' confirmation system across all modules
- Centralized in `master.blade.php`
- Replaces content with themed confirmation box, supports type-specific API routing

### Schema Compatibility
- `V420SchemaService` — graceful fallback when upgrade tables are missing
- Controllers/views degrade gracefully with translated upgrade notices instead of 500 errors
- Promoted posts use the `post_promotions` feature flag, which currently checks for the `status_promotions` table before exposing member/admin UI
- Paid subscriptions use the `subscriptions_billing` feature flag, which requires `subscription_plans`, `member_subscriptions`, `billing_orders`, `billing_transactions`, and `billing_currencies`

### Paid Subscriptions & Billing (v4.3.0)
- **Feature Toggle:** System-wide billing state is stored in `options` via `App\Support\SubscriptionSettings` (`o_type = subscription_settings`) and can be enabled/disabled from `/admin/billing/settings`
- **Gateway Config:** Per-gateway settings live in `options` via `App\Support\SubscriptionGatewaySettings` (`o_type = subscription_gateway_settings`); secrets are encrypted with Laravel `Crypt` and masked in admin
- **Supported Gateways:** First-party billing release supports `Stripe`, `PayPal`, `Bank Transfer`, `Lemon Squeezy`, `Paddle`, `Tabby`, `Flouci`, and `Apple Pay`
- **Routes:** Member flows use `/plans`, `/settings/billing`, `/billing/orders/{order}`, `/billing/return/{gateway}/{order}`, and `/billing/webhook/{gateway}`; admin flows live under `/admin/billing/*`
- **Hosted Checkout Rule:** `Stripe` and `PayPal` must use hosted external checkout only; MYADS must not collect card data or personal payment data directly
- **Manual Review Flow:** `Bank Transfer` orders move through `pending_receipt` → `pending_review` → `paid`/`rejected`, with receipt uploads stored under `public/upload/billing/receipts/`
- **Subscription Logic:** Same-plan repurchase extends the active subscription, while a different paid plan is queued to start after the current active subscription ends
- **Entitlements:** Plans can grant `bonus_pts`, `bonus_nvu`, `bonus_nlink`, `bonus_nsmart`, `profile_badge_label`, `profile_badge_color`, and `status_promotion_discount_pct`
- **Privacy Rule:** Persist only minimal payment metadata (`external ids`, `amount`, `currency`, `exchange snapshot`, sanitized `meta`); never store bank/card identity data inside MYADS
- **UI Integration:** Billing appears in the Duralux admin sidebar, in `profile.settings_nav`, and active subscription badges can surface on public profile pages

### Order Marketplace (v4.3.0)
- **Primary Domain:** `OrderRequest` remains the main service-request entity and still publishes community feed posts through `Status` type `6`.
- **Offer/Contract Split:** Structured provider bids now live in `order_offers`, while awarded work is snapshotted into `order_contracts` so `/orders` no longer depends on `CommentController` for offer management.
- **Workflow States:** Requests move through `open`, `awarded`, `in_progress`, `delivered`, `completed`, `cancelled`, and `closed`; `under_review` is a derived UI state when an open request already has active offers.
- **Member Surfaces:** Discovery and workflow pages live at `/orders`, `/orders/create`, `/orders/{order}`, `/orders/mine`, and `/orders/offers`, with offer CRUD and lifecycle actions mapped to dedicated routes.
- **Admin Surface:** `/admin/orders` provides moderation and oversight for the marketplace and is protected by the existing `community` admin ACL scope through `AdminAccessService`.
- **Compatibility:** `OrderMarketplaceBackfill` migrates legacy offer data from `options` / old order-comment metadata into the new marketplace tables and can generate `OrderContract` snapshots for previously awarded requests.
- **Categories:** Request categories are normalized through `App\Support\OrderCategoryOptions`, using `options`-backed values with an `Uncategorized` fallback.
- **Community & Gamification:** Feed ranking, latest-order widgets, badge progress, and recent-trend metrics now read marketplace engagement from `order_offers`; ratings are finalized after contract completion only.
- **Commercial Scope:** v4.3.0 keeps agreement and execution tracking inside MYADS without adding internal payments, escrow, attachments, milestones, or disputes.

### Admin Notification System
- **Implementation:** Centralized in `App\Services\Admin\AdminNotificationService` and injected into the admin layout via `AdminNotificationComposer`.
- **Alert Types:** Highlights pending **Billing Orders** (manual review), **Community Reports**, **System Updates**, **Plugin Updates**, and **Theme Updates**.
- **Permission Awareness:** Automatically filters alerts based on the logged-in admin's authorized modules (e.g., billing notifications are hidden if the admin lack `billing` access).
- **Performance:** External update checks for the system and extensions are cached for 1 hour to prevent dashboard latency.
- **UI:** Interactive dropdown in the dashboard header with a dynamic red badge, category icons, and deep links to management modules.

### Ad Serving
- Legacy endpoints preserved: `bn.php`, `link.php`, `smart.php`
- Modern embed scripts: `/embed/banner.js`, `/embed/link.js`, `/embed/smart.js`, `/embed/custom.js`
- Slot-based injection (not `document.write`)
- Repeat-window avoidance for banners
- Custom Ads serving uses `/ads/custom/serve` and `/ads/custom/click/{token}` with its own analytics tables; public serving degrades gracefully while custom ad tables are missing during upgrades.

### Custom Ads (v4.3.3)
- **Member Surfaces:** `/ads/custom` for the dashboard, `/ads/custom/placements/create` and edit routes for publisher spaces, `/ads/custom/marketplace` for public discovery, request/invite routes for deals, and owner-only placement code/analytics pages.
- **Formats:** v1 supports safe ready-made Banner, Text Ad, and Native Card creatives only. Do not add custom HTML creatives without a separate XSS/security design.
- **Deal Types:** `pts_daily` reserves the advertiser's total PTS at acceptance, pays the publisher one daily amount only when impressions exist for that day, and refunds unpaid balance on cancellation/completion. `external` stores amount, currency, and notes only; MYADS does not process payment or store bank/card data.
- **Services:** Business logic is in `app/Services/CustomAds/`; controllers should stay thin and delegate serving, settlement, and analytics behavior there.
- **Settings:** Admin settings use `App\Support\CustomAdsSettings` with `options.o_type = custom_ads_settings` for service enablement, marketplace enablement, required review, min PTS, and max duration.
- **Admin & ACL:** Admin routes live under `/admin/ads/custom` and map to the existing `ads` ACL module through `AdminAccessService`.
- **Settlement:** Scheduled command `myads:custom-ads-settle` runs daily from `routes/console.php` and settles the previous day by default.
- **Tracking:** `CustomAdEvent` records impressions/clicks independently from legacy `state`, banner, link, and smart ad tables.

### Promoted Post System
- Community owners can promote supported `status` types `1, 2, 4, 100, 7867, 6`; admin/news posts are excluded.
- Campaign settings are stored in `options` using `o_type = status_promotion_settings` and normalized through `StatusPromotionSettings`.
- Creation flow: owner opens `Promote` from the post card, requests a smart quote, then buys the campaign with PTS through `PointLedgerService` using `description_key = post_promotion_purchase`.
- Feed delivery is applied only to `/portal?filter=all` after the organic smart-feed page is built. Promoted posts never appear as the first card, never adjacent, respect a cooldown per viewer, and are labeled as `Ad`.
- Progress logic: `views` uses promoted-feed impressions, `comments`/`reactions` use deltas from campaign baselines, and `days` uses elapsed campaign days. Final states are `completed`, `expired`, or `budget_capped`.

### Admin Inventory Filters
- Admin inventory pages for `/admin/banners`, `/admin/links`, `/admin/smart-ads`, and `/admin/visits` use the same toolbar pattern with icon actions and a Bootstrap dropdown filter panel.
- Advanced filter preferences are stored in `options` using `o_type = 'admin_inventory_filters'`, `name = '{page-key}'`, and `o_parent = {admin_user_id}` with a JSON payload in `o_valuer`.
- Filter logic supports both `AND` and `OR` matching and auto-loads saved preferences when the admin revisits a supported inventory page without query parameters.

### Wiki/Markdown System (v4.2.0)
- **Engine:** Client-side rendering using `marked.js` and `DOMPurify`.
- **Editor:** Integrated **StackEdit** for premium Markdown editing experience.
- **Missing Pages:** Wiki-style redirection for non-existent pages (auto-prompts creation).
- **Storage:** Raw Markdown stored in `options.o_valuer`.
- **Review System:** Side-by-side AJAX preview for historical/pending versions using a `340px 1fr` grid (`.kb-review-layout`).
 - **Security:** Strict HTML sanitization on the client side to prevent XSS.

### Product Suspension System
- **Mechanism:** Uses `Option` records with `o_type = 'store_status'` and `name = 'suspended'`.
- **Visibility:** `Product::visible()` and `Status::visible()` scopes are overridden to integrate suspension logic—hidden from the public, but visible to owners and admins.
- **Sitemap:** `SitemapController` respects product visibility, automatically excluding suspended products from the public XML index.
- **Enforcement:** `StoreController` blocks unauthorized viewing and downloading of suspended products.
- **UI:** Includes a high-visibility suspension notice on the product page, status badges in the store listing, and "Suspended" badges on community activity cards.

### Maintenance Mode System
- **Storage:** Uses `options` rows with `o_type = 'maintenance_settings'` to persist the enabled flag, custom visitor message, custom logo path, timestamps, and actor IDs.
- **Enforcement:** `CheckForMaintenanceMode` runs in the global web stack after locale setup and returns a themed `503 Service Unavailable` response with a `Retry-After` header for non-admin traffic.
- **Bypass Rules:** Full admin users can browse the site normally during maintenance; developers can bypass with `MAINTENANCE_EMERGENCY_TOKEN` through a signed cookie, query string, or request header.
- **Updater Integration:** `/admin/updates` automatically enables maintenance before applying a release, disables it after a successful update, and leaves it enabled when the update fails.
- **Logging & Assets:** All maintenance toggles are written to the application log, and optional maintenance logos are uploaded under `public/upload/maintenance/`.

### Version Metadata & Release Consistency (v4.2.1)
- **Single Source of Truth:** `App\Support\SystemVersion` now owns the current application version through `CURRENT`, `name()`, and `tag()`.
- **Runtime Sync:** `AdminUpdatesController::CURRENT_VERSION` now proxies to `SystemVersion::CURRENT`, keeping updater, installer, middleware, and extension compatibility checks aligned.
- **Database Versioning:** `CheckSystemVersion`, `DatabaseSeeder`, and the installer upgrade flow now persist version metadata from `SystemVersion` instead of hardcoded release strings.
- **Cache Safety:** Version-sync caching is scoped per version key (`system_version_checked_{version-name}`) so post-upgrade requests do not wait on stale cache state before the `options` table is corrected.
- **Installer UI:** Installer update and finish screens display the active runtime version from `SystemVersion`, reducing patch-release drift.

### User Social Links System (v4.2.2+)
- **Storage:** Uses JSON-encoded records in the `options` table with `o_type = 'user_social_links'`.
- **Validation:** `ProfileController@normalizeSocialLink` performs smart validation and normalization for 12 platforms (Facebook, Twitter, Vkontakte, LinkedIn, Instagram, YouTube, Threads, Reddit, GitHub, ADStn, TikTok, Discord), converting raw handles or malformed URLs into clean, canonical profile links. Discord specifically supports server invite links.
- **Display:** Icons are rendered with brand-specific secondary colors and FontAwesome icons, opening in new tabs for a seamless profile experience.

### Member Session Monitoring System (v4.2.5)
- **Feature**: Member-facing dashboard at `/settings/sessions` to view active login sessions.
- **revocation**: Supports remote session revocation via `SecuritySessionService`, allowing users to end other devices' sessions instantly.
- **UI**: Uses "Superdesign" aesthetics with glassmorphism, device icons, and localized metadata.
- **Safety**: Uses `V420SchemaService` for database-compatibility checks and ensures a confirmation step before revocation.

- **Implementation**: Logic is centralized in a try-catch block within the Blade template to ensure front-page stability.
- **Footer Navigation**: Integrated links to Sitemap, Developers, Privacy, and Terms with "Powered by" branding and dynamic versioning.

### Widget System Upgrades (v4.2.5)
- **New Widget**: `widget_landing_footer` allows administrators to inject the stylized landing footer into any sidebar.
- **Styling**: Standardized on `widget-box` with theme-aware CSS for Light/Dark modes.
- **Flexibility**: Removed legacy restrictions in `AdminController@getAllowedPlaceIds`, allowing all widget types (HTML, Stats, Forum, Footer, etc.) to be placed in Profile sidebars (`profile_left`, `profile_right`).

### External Share API
- **Endpoint:** `/share?text=...` takes a URL-encoded string.
- **Process:** Checks for authentication (redirects if guests), then pre-fills the `add_post.blade.php` composer using the `text` parameter as a fallback when no session (`old`) input exists.
- **Documentation:** A public `/developer` page provides HTML/JS implementation guides, localized across all 9 languages.

### Repost (Share) System (v4.3.4)
- **Concept:** Enables users to share (quote-repost) other member statuses (including text, media, files, store items, directories) into the community feed with an optional attached quote text.
- **Web Rendering:** Uses `repost_embed.blade.php` to render the original post inside a nested widget box. Supports images, videos, clips, audio, music, and file attachments dynamically.
- **Hydration:** Relies on recursive decoration in `StatusActivityService::decorate` to ensure the nested original status and its associated models (user, attachments, link previews, related content) are fully loaded, avoiding blank embeds on single post detail views.
- **REST API & Mobile Client:** Upgrades `StatusResource` to format `repost_record` with the nested `original_status` resource formatted using `StatusResource`. The mobile app parses this structure into `RepostRecordModel` and renders it via `_buildRepostEmbed` in `PostCard`, matching the web layout and functionality.

### Plugin System & Automated Migrations (v4.5.6)
- **Automatic Migration Execution:** When a plugin containing a `database/migrations` directory is activated or upgraded, `PluginManager::runMigrations($slug)` executes `Artisan::call('migrate', ['--path' => "plugins/{$dirName}/database/migrations", '--force' => true])`. This ensures that required database tables are immediately created without requiring site administrators to manually navigate to `/admin/maintenance`.
- **Zero-Reload AJAX Management:** `/admin/plugins` implements asynchronous form submission for plugin activation and deactivation. `AdminController::activatePlugin` and `deactivatePlugin` detect AJAX requests (`$request->expectsJson() || $request->ajax()`) and return structured JSON responses, updating plugin cards, status badges, action buttons, delete modal attributes, and dynamic counters (`stat-active-plugins`, `count-active`, `count-inactive`) in real time, accompanied by auto-dismissing toast notifications.
- **Client-Side Live Filtering & Search:** `/admin/plugins` features instant, zero-reload filter chips (`All`, `Active`, `Inactive`, `Available Updates`) with live badge counts and instantaneous keyword search across plugin names, slugs, and descriptions.

### Admin Dashboard Sequential AJAX Architecture (v4.6.0)
- **Instantaneous Initial Shell Render:** The main admin route (`/admin` via `AdminController::index`) returns the layout shell with lightweight system defaults and zero blocking database aggregations or external network requests, slashing server response time (TTFB) to <30ms.
- **Asynchronous Sequential Hydration:** Blade view `index.blade.php` executes a chained client-side async/await runner (`loadDashboardSequentially()`) that requests data component-by-component rather than firing simultaneous bulk requests, preventing server worker exhaustion and database lockups.
- **Dedicated AJAX Endpoints:** 6 protected endpoints under `/admin/dashboard/ajax/*` protected by `['auth', 'admin', 'admin.password.confirm']`:
  - `GET /admin/dashboard/ajax/kpis` (`ajaxDashboardKpis`) → Renders `admin::admin.partials.dashboard_kpis`
  - `GET /admin/dashboard/ajax/reactions` (`ajaxDashboardReactions`) → Renders `admin::admin.partials.dashboard_reactions`
  - `GET /admin/dashboard/ajax/activity` (`ajaxDashboardActivity`) → Renders `admin::admin.partials.dashboard_activity`
  - `GET /admin/dashboard/ajax/charts/ads` (`ajaxDashboardAdCharts`) → Returns JSON dataset for Ad Analytics Chart.js graphs
  - `GET /admin/dashboard/ajax/charts/community` (`ajaxDashboardCommunityCharts`) → Returns JSON dataset for Community 30-day interaction charts
  - `GET /admin/dashboard/ajax/version-check` (`ajaxDashboardVersionCheck`) → Asynchronously queries GitHub API / extension catalog and returns update badge HTML
- **Zero-Layout-Shift Shimmer Placeholders:** Unloaded containers feature `.sd-skeleton` placeholders styled for both light and dark mode (`app-skin-dark`), preserving precise component dimensions during hydration without layout reflow.

---

## 14. Environment Configuration

Key `.env` variables:
```env
APP_NAME=myads
APP_URL=http://localhost
APP_LOCALE=en
APP_MAINTENANCE_DRIVER=file
MAINTENANCE_EMERGENCY_TOKEN=

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=...
DB_USERNAME=...
DB_PASSWORD=...

SESSION_DRIVER=file
CACHE_STORE=file

# Social Login (optional — leave empty to disable)
FACEBOOK_CLIENT_ID=
FACEBOOK_CLIENT_SECRET=
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=

MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
```

---

## 15. Testing

- **Framework:** PHPUnit 11
- **Location:** `tests/Feature/` (40+ feature tests, including `BillingFeatureTest.php`), `tests/Concerns/`
- **Run:** `php artisan test --env=testing` or `composer test`
- **Isolation:** Tests must run only against `.env.testing` with `sqlite` and `database/testing.sqlite`. Never point tests at a MySQL/MariaDB site database.
- **Coverage areas:** Installer flow, forum features, banner/link/smart ads, store, SEO, locale/RTL, notifications, profile/follow, directory, maintenance/update safety, paid subscriptions/billing, and v4.2.x+ features (community, privacy, ACL, translations, upgrade fallbacks)

---

## 16. Development Commands

```bash
# Install dependencies
composer install
npm install && npm run build

# Setup environment
cp .env.example .env
php artisan key:generate

# Run migrations
php artisan migrate --force

# Dev server (concurrent: server + queue + logs + vite)
composer dev

# Run tests
composer test
# or
php artisan test --env=testing

# Run update safety preflight before upgrading
php artisan myads:update:preflight

# Generate sitemap
# Via admin panel or: GET /admin/sitemap/generate

# Storage symlink
php artisan storage:link
```

---

## 17. Rules for Agents

### ⚠️ CRITICAL RULES

1. **Never modify files in `vendor/`** — these are managed by Composer.
2. **Never commit `.env`** — it contains secrets. Use `.env.example` for templates.
3. **User ID 1 is sacred** — it's the permanent super-admin. Never delete or demote it.
4. **Always use `theme::` namespace** for view references in controllers (e.g., `view('theme::home')`).
5. **Always wrap new DB queries in try-catch** if they reference tables that may not exist on older installs (follow `V420SchemaService` pattern).
6. **Never use `document.write`** in ad serving — use slot-based injection.
7. **Never run tests or destructive DB commands against a live site database.** Any `php artisan test`, `migrate:fresh`, `db:wipe`, or similar command requires a verified isolated test database first.
8. **Release migrations must be non-destructive in `up()`.** Table drops, column drops, truncates, and destructive raw SQL belong only in explicit manual recovery paths, never in normal upgrade migrations.
9. **Codex incident note (2026-03-27):** A previous non-isolated test run rebuilt a real MYADS database. Future agents must treat DB isolation and backup requirements as hard safety gates, not suggestions.

### Code Conventions

10. **Translations & Core Source Language:** English is the mandatory primary language across all core Blade templates and PHP codebase files. Never hardcode strings in views or controllers. Never put non-English null-coalescing fallbacks (e.g. `?? 'Fallback text'`) in Blade templates or controllers. Always use clean `{{ __('messages.key_name') }}` calls and ensure keys are synchronized across both `lang/en/messages.php` and `lang/ar/messages.php` at minimum. Never concatenate quantities with hardcoded units; always use parameterized translation strings.
11. **RTL:** Always test UI changes in both LTR and RTL. Use `locale_direction()` helper. Add RTL overrides when needed.
12. **Routes:** Name all routes. Follow existing naming convention: `module.action` (e.g., `forum.create`, `admin.users.edit`).
13. **Models:** Place in `app/Models/`. Define `$fillable` or `$guarded`. Specify `$table` name explicitly (many use legacy table names like `f_topic`, `f_cat`).
14. **Services:** Business logic goes in `app/Services/`, not controllers. Controllers should be thin.
15. **Support classes:** Value objects, formatters, settings bags, and shared version metadata go in `app/Support/`.
16. **Middleware:** Registered in `bootstrap/app.php`. Admin routes use `['auth', 'admin']`.
17. **Admin views:** Follow Duralux design patterns (card-based, `hstack`, `gap-3`).
18. **Blade partials:** Reuse existing partials. Activity cards: `partials/activity/`. Forum: `partials/forum/`.

### Migration Conventions

19. **Migration filenames:** Use date prefix format `YYYY_MM_DD_HHMMSS_description.php`.
20. **Never modify existing migrations** — create new ones for schema changes.
21. **Repair migrations:** For upgrade-safe schema changes, use `Schema::hasTable()` / `Schema::hasColumn()` checks.
22. **Idempotent migrations:** Every `Schema::create()` in a new migration **must** be wrapped in a `Schema::hasTable()` guard so the migration can safely re-run after a partial failure (e.g. when an earlier `Schema::create()` succeeded but a later FK creation failed, leaving the migration record unwritten). See `2026_04_22_151420_create_developer_platform_tables.php` as the canonical example.
23. **Foreign key column types:** Columns participating in a foreign key to `users.id` **must** be declared as `unsignedBigInteger` (not `unsignedInteger` / `integer`), because `users.id` is `bigint unsigned`. MySQL/MariaDB reject FKs when the column type/sign does not exactly match the referenced PK. The same rule applies to any other `bigint` primary key. See `2026_05_29_000000_create_user_blocks_table.php` for the fix that resolved the `errno: 150` installer error.

### Plugin/Theme Development

22. **Plugins** must have `plugin.json` and a `boot.php` entry point.
23. **Themes** must have `theme.json` and follow the view directory structure of `themes/default/views/`.
24. **Hooks:** Use `add_action()` / `add_filter()` from `App\Helpers\Hooks` — never monkey-patch core files.

### Testing

25. **Write feature tests** for new features in `tests/Feature/`.
26. **Use `SeedsSiteSettings` trait** when tests need the `setting` table seeded.
27. **Validate PHP syntax** after edits: `php -l <file>`.

### Security

28. **Sanitize all user input.** Use Laravel validation and Blade `{{ }}` escaping.
29. **Admin routes** must always be in the `admin` prefix group with `AdminMiddleware`.
30. **File uploads:** Validate MIME types, limit sizes, store in `public/upload/`.
31. **CSRF:** Never disable CSRF except for installer routes and ad serving endpoints.
32. **PHP Commands:** Agents must not execute PHP commands directly (e.g., `php artisan migrate`, `php artisan tinker`). These commands often fail or time out in the background and can be destructive if misconfigured.
33. **Task Completion:** After finishing code changes, the agent must provide a summary of recommendations, manual actions required (like running migrations), or general notes, rather than executing terminal commands for deployment or maintenance.
34. **Changelog Documentation Rule:** When updating `Documents/changelogs.md`, **NEVER** mention modifications made to any plugin (inside `plugins/`) or any theme except for the primary `themes/default/` theme. Public changelogs should remain focused on core platform changes only.
35. **Admin Views Extends Rule:** When creating admin Blade views for plugins or core admin pages, ALWAYS use `@extends('admin::layouts.admin')`. Do NOT use `admin::layouts.master` or `layouts.master`.

---

## 18. Common Tasks Quick Reference

### Common Tasks Quick Reference

| Task | How |
|------|-----|
| Add a new widget type | Update `$allowedTypes` in `AdminController@widgetForm` and `storeWidget` validation → add option to `themes/default/views/admin/widgets.blade.php` → add case in `resources/views/components/widget-column.blade.php` → create partial in `themes/default/views/partials/widgets/` |
|------|-----|
| Add a new page | Create controller method → add route in `web.php` → create Blade in `themes/default/views/` → add translation keys to all 9 locales |
| Add admin section | Add routes under `admin` prefix → create admin Blade in `admin_themes/default/views/admin/` → update `AdminAccessService` module list if ACL-gated |
| Add promoted-post pricing or delivery rule | Update `app/Support/StatusPromotionSettings.php` defaults/normalization → adjust `app/Services/StatusPromotionPricingService.php` and `app/Services/StatusPromotionService.php` → cover the change in `tests/Feature/StatusPromotionFeatureTest.php` |
| Extend Custom Ads | Update `app/Support/CustomAdsSettings.php` if settings change → keep controllers thin → implement behavior in `app/Services/CustomAds/` → update member/admin Blade views and all locale files → cover with `tests/Feature/CustomAdsFeatureTest.php` |
| Extend billing system | Update `app/Support/SubscriptionSettings.php` / `SubscriptionGatewaySettings.php` as needed → keep controllers thin → implement logic in `app/Services/Billing/` → add translations in all locales → cover with `tests/Feature/BillingFeatureTest.php` |
| Add billing gateway | Implement `app/Services/Billing/Gateways/BillingGatewayInterface` → register it in `BillingGatewayRegistry` → add admin form fields in `admin_themes/default/views/admin/billing/gateways.blade.php` → update developer docs |
| Update current release version | Update `app/Support/SystemVersion.php` first -> verify installer/updater/version-sync surfaces -> refresh relevant tests and docs (`Documents/changelogs.md`, `Agents.md`) |
| Add translation key | Edit `lang/{locale}/messages.php` in ALL 9 directories |
| Create migration | `php artisan make:migration description` → use `Schema::hasTable()` guards for safety |
| Add new model | `php artisan make:model Name` → specify `$table`, `$fillable` → place in `app/Models/` |
| Modify theme | Edit public theme files in `themes/default/views/` / `themes/default/assets/`; edit admin UI in `admin_themes/default/views/` / `admin_themes/default/assets/` |
| Create plugin | Make folder in `plugins/`, add `plugin.json` + `boot.php`, activate from admin |
| Test changes | `php artisan test --filter=TestName` |
| Check RTL | Switch locale to `ar` or `fa` via `?lang=ar` |

---

## 19. Related Documentation

| Document | Path |
|----------|------|
| Project Overview | `Documents/README.md` |
| Installation Guide | `Documents/INSTALLATION.md` |
| Upgrade Guide | `Documents/UPGRADE.md` |
| System Requirements | `Documents/SYSTEM_REQUIREMENTS.md` |
| API Documentation | `Documents/API_DOCS.md` |
| Theme Guide | `Documents/THEME_GUIDE.md` |
| Plugin Guide | `Documents/PLUGIN_GUIDE.md` |
| Billing Developer Guide | `Documents/PAID_SUBSCRIPTIONS_GUIDE.md` |
| Changelog | `Documents/changelogs.md` |
| Security Policy | `SECURITY.md` |

---

---

## 19A. Security Suite Update (2026-03-27)

- **Controllers:** Added `AdminSecurityController` for `/admin/security`, `/admin/security/ip-bans`, `/admin/security/sessions`, and `/admin/confirm-password`.
- **Models:** Added `SecurityIpBan` (`security_ip_bans`) and `SecurityMemberSession` (`security_member_sessions`). `User` now supports `public_uid` for public shortcut links, and `Message` supports optional encrypted storage for new private messages.
- **Services & Support:** Added `SecuritySettings`, `SecurityPolicyService`, `SecurityThrottleService`, `SecuritySessionService`, `LocalUrlSafetyInspector`, and `UrlSafetyInspectorInterface`.
- **Middleware:** Added `BlockBannedIp`, `TrackMemberSecuritySession`, and `RequireAdminPasswordConfirmation`. Global web middleware now includes IP blocking and member session tracking.
- **Routes & ACL:** Added admin ACL module `security`, Duralux admin navigation for Security, admin password confirmation routes, IP ban routes, and session revoke routes. Public shortcut route `/u/id/{id}` now supports canonical redirects toward `public_uid` when enabled.
- **Schema:** Added migration `2026_03_27_120000_add_security_suite_tables.php` creating `security_ip_bans`, `security_member_sessions`, and `users.public_uid` with upgrade-safe guards.
- **Security Behavior:** Centralized link/domain safety now applies to registration, login throttling, posts, comments, forum topics, private messages, banner/link/smart/visit ads, and link previews. Private messages can be stored as `enc:` payloads using Laravel `Crypt`, `/messages/{id}` now prefers opaque encrypted conversation identifiers while still accepting legacy numeric IDs, and mixed legacy/encrypted threads display a lightweight separator when encrypted replies begin.
- **Public Profile Shortcuts:** Header and sidebar avatar/profile shortcuts now consistently use `route('profile.short', $user->publicRouteIdentifier())`, so enabling public member IDs updates those public-facing links immediately.
- **Testing:** Added `tests/Feature/SecuritySuiteFeatureTest.php` covering ACL for the security module, admin password confirmation middleware behavior, private message encryption, and `public_uid` shortcut routing.

---

## 19B. Update Safety & Testing Isolation (2026-03-27)

- **Commands:** Added `myads:update:preflight` to validate database connectivity, writable paths, pending migrations, and destructive migration patterns before upgrades.
- **Services & Support:** Added `TestingSafetyGuard`, `UpdateSafetyService`, and `UpdatePreflightReport`.
- **Testing Isolation:** Added tracked `.env.testing`, switched automated tests to `database/testing.sqlite`, and hard-failed the test bootstrap if the environment is not isolated from the live database.
- **Updater Safety:** `/admin/updates` now blocks execution unless the operator confirms database and file backups and the preflight report passes.
- **Documentation:** Added `Documents/UPGRADE.md` and strengthened backup warnings in the installation guide.

---

## 19C. Version Metadata Consistency (2026-03-29)

- **Support:** Added `App\Support\SystemVersion` as the canonical release-version helper for runtime metadata.
- **Updater & Installer:** `AdminUpdatesController`, `InstallerController`, installer views, and `DatabaseSeeder` now derive current version strings from `SystemVersion`.
- **Middleware:** `CheckSystemVersion` now syncs the `options` table using the canonical version value and a version-scoped cache key.
- **Testing:** Maintenance/update safety tests were refreshed around the new `4.2.1` baseline and next-release simulation values.

---

## 19D. Social Links & v4.2.2 Release (2026-03-30)

- **Controllers:** Expanded `ProfileController` with `social()`, `updateSocial()`, and `normalizeSocialLink()` for platform-wide social presence management.
- **Features:** Added a new **Social Links** settings page (`/settings/social`) and a dedicated profile widget below the badges section.
- **Integrations:** Added specialized brand colors and icons for 10 platforms, including a high-fidelity integration for the **ADStn** community system.
- **i18n:** Fully localized platform names and social settings strings across all 9 supported locales.
- **Version:** Officially bumped runtime and documentation to **v4.2.2**.

---

## 19E. Version 4.2.3 Update Cycle (Started 2026-04-01)

- **Focus:** Performance optimizations, community-requested UI polish, and corrective bug fixes.
- **Changes:** Refined RTL layout logic, synchronized user slugs in the admin panel, and finalized the v4.2.3 corrective baseline.

---

## 19F. Version 4.2.4 Update Cycle (Started 2026-04-02)

- **Status:** Completed.
- **Initial Changes:** Bumped canonical `SystemVersion::CURRENT` and migrated Marketplace Extensions feeds from the corrective v4.2.3 branch to the v4.2.4 feature cycle.
- **Focus:** Marketplace integration, remote extension catalogs, and automated package manifest parsing.
- **Add:** **External Share API (`/share`)** and **Developer Documentation (`/developer`)** implemented with full localization and post composer pre-filling capability.

---

## 19G. Version 4.2.5 Update Cycle (Started 2026-04-07)

- **Status:** Work in Progress.
- **Initial Changes:** Bumped canonical `SystemVersion::CURRENT` to v4.2.5 and initialized the new release cycle.
- **Focus:** Member session monitoring, security refinements, and maintenance polish.
- **Feature (2026-04-10):** Introduced **Member Session Monitoring** (`/settings/sessions`), allowing members to track and manage their active login sessions with remote revocation. Implemented with "Superdesign" aesthetics and full localization across all 9 languages.
- **Fix (2026-04-07):** Resolved a script race condition on the Store creation page that prevented dynamic category loading when jQuery was deferred; moved the AJAX handler to the global scope with safety retries for consistent theme interaction.
- **Fix (2026-04-07):** Resolved a critical `500 Internal Server Error` on the **Admin Product Edit** page caused by nested parentheses in a Blade `@php` directive; refactored template to use stable `@php ... @endphp` blocks.
- **Refinement (2026-04-07):** Updated the **Discord** social link normalization to accept server invite links (`discord.gg/code` or `discord.com/invite/code`) instead of just user IDs. Added missing TikTok and Discord icons to the profile social widget and synchronized German translations for all 12 platforms.

---

## 19H. Version 4.3.0 Strategic Update Cycle (Started 2026-04-12)

- **Status:** In Progress.
- **Focus:** Strategic platform advancements and major feature foundations.
- **Initial Changes:** Bumped canonical `SystemVersion::CURRENT` to v4.3.0 and migrated documentation to the new version baseline.
- **Feature (2026-04-14):** Added an optional paid subscriptions and billing system with admin control over plans, currencies, prices, supported gateways, and system enable/disable state.
- **Controllers:** Added `BillingController` and `AdminBillingController`.
- **Models:** Added `SubscriptionPlan`, `MemberSubscription`, `BillingOrder`, `BillingTransaction`, and `BillingCurrency`.
- **Services & Support:** Added `BillingGatewayRegistry`, `BillingCurrencyService`, `SubscriptionPlanService`, `SubscriptionLifecycleService`, `SubscriptionEntitlementService`, `SubscriptionSettings`, and `SubscriptionGatewaySettings`.

---

## 19L. Version 4.3.3 Update Cycle (Started 2026-05-10)

- **Status:** In Progress.
- **Focus:** Multimedia integration, Custom Member Ads, SEO structured data, and platform stability.
- **Feature (2026-05-13):** Introduced **Multimedia Community Posts**, enabling direct publishing of Video, Audio, Music, Files, and Clips.
- **UI/UX (2026-05-13):** Implemented the **Tag-Sticker Icon System** for activity cards, with dynamic icon mapping (`play`, `videos`, `streams`, `fa-download`) and theme-aware contrast adjustments.
- **SEO (2026-05-12):** Deployed JSON-LD fixes for Google Search Console compliance, including ProfilePage schema and author URL integration.
- **Stability (2026-05-12):** Resolved critical 503 maintenance mode loops and hardened system version middleware.
- **Gateways:** Implemented hosted-checkout support for `Stripe`, `PayPal`, and `Bank Transfer` through `BillingGatewayInterface`.
- **Schema:** Added migration `2026_04_14_130000_create_billing_subscription_tables.php` and connected it to `V420SchemaService` through the `subscriptions_billing` feature key.
- **Routes & ACL:** Added member billing routes (`/plans`, `/settings/billing`, `/billing/orders/{order}`, returns, webhooks) and admin billing routes under `/admin/billing/*`, plus the `billing` admin ACL module.
- **UI:** Added member billing views under `themes/default/views/billing/` and admin billing views under `admin_themes/default/views/admin/billing/`.
- **Testing:** Added `tests/Feature/BillingFeatureTest.php` covering billing visibility, bank-transfer review flows, subscription extension/queueing, ACL, and incomplete-upgrade fallback.
- **Feature (2026-04-15):** Fully localized the **User Edit** page in the admin panel and added a manual **Subscription Management** section for assigning or cancelling plans directly from the dashboard.
- **Feature (2026-04-15):** Introduced the centralized **Admin Notification System** in the dashboard header, providing permission-aware alerts for billing, reports, and system/extension updates.
- **Feature (2026-04-21):** Rebuilt `/orders` into a professional services marketplace with structured offers, awarded-contract snapshots, dedicated member dashboards, and a new `/admin/orders` moderation workspace.
- **Controllers:** Added `OrderOfferController` and `AdminOrderController`, and refactored `OrderRequestController` around marketplace workflow actions.
- **Models & Services:** Added `OrderOffer`, `OrderContract`, `OrderOfferService`, `OrderContractService`, `OrderWorkflowService`, `OrderCategoryOptions`, and `OrderMarketplaceBackfill`.
- **Schema & UI:** Added migration `2026_04_21_000000_create_order_marketplace_tables.php`, rebuilt the member order views under `themes/default/views/orders/`, and added admin order views under `admin_themes/default/views/admin/orders/`.
- **Community Integration:** Order activity cards, latest-order widgets, feed trend calculations, and badge/reputation tracking now use `order_offers` instead of legacy order-comment storage.
- **Testing:** Added `tests/Feature/OrderMarketplaceWorkflowTest.php` and updated order-related feed and badge tests for the new marketplace domain.
- **Feature (2026-05-18):** Added **Custom Member Ads**, allowing publishers to create embeddable ad placements, advertisers to request or accept private deals, and both sides to track independent impressions/clicks/CTR analytics.
- **Controllers:** Added `CustomAdsController`, `CustomAdsServingController`, and `AdminCustomAdsController`.
- **Models & Services:** Added `CustomAdPlacement`, `CustomAdDeal`, `CustomAdCreative`, `CustomAdEvent`, `CustomAdPayout`, plus `CustomAdServingService`, `CustomAdSettlementService`, `CustomAdAnalyticsService`, and `CustomAdsSettings`.
- **Routes & Admin:** Added member routes under `/ads/custom`, public embed/serve/click routes (`/embed/custom.js`, `/ads/custom/serve`, `/ads/custom/click/{token}`), and admin routes under `/admin/ads/custom` mapped to the `ads` ACL module.
- **Payments:** `pts_daily` deals reserve advertiser PTS and release daily publisher payouts only after impressions; `external` deals record amount/currency/notes without payment processing or payment data storage.
- **Testing:** Added `tests/Feature/CustomAdsFeatureTest.php` for placement ownership, deal requests, PTS reservation, external agreements, serving/click tracking, payouts, refunds, and permissions.
- **Feature (2026-05-19):** Integrated the **Tabby** payment gateway, supporting checkout redirection, region selection (UAE/KSA), phone number validation during checkout, and Timing-Safe webhook verification.
- **UI/UX (2026-05-19):** Enhanced `/admin/billing/gateways` by adding Webhook URL copy/display sections for Stripe and PayPal, matching other gateways.
- **i18n & Tests (2026-05-19):** Fully localized Tabby config inputs, validation errors, and Stripe/PayPal webhook URL instructions. Added tests in `BillingFeatureTest` to verify checkout validation, session creation, redirects, and signature-verified webhook parsing.
- **Fix (2026-05-20):** Resolved an issue where Knowledgebase community feed posts displayed the publisher as "Guest" instead of the correct author. Restructured `StatusActivityService` and `Status` accessors to preserve and dynamically hydrate Eloquent relations.
- **Search (2026-05-20):** Integrated full-text search support for Knowledgebase articles within the community portal search (`/portal?search={text}`), rendering matching results via the activity rendering view.
- **Testing (2026-05-20):** Added new unit and feature tests to `StoreProductKnowledgebaseUiTest.php` verifying relation hydration and portal search index functionality.
- **Feature (2026-05-20):** Integrated **Flouci** payment gateway, supporting checkout redirection, three-decimal currency conversion (millimes) for Tunisian Dinars, server-side callback/webhook verification, and translation keys (EN/AR).
- **UI/UX (2026-05-20):** Added `Beta` badges next to Tabby and Flouci headings on the admin gateways dashboard, alongside geographic and currency restriction alerts (Tabby for KSA/UAE in local currencies, Flouci for Tunisia in TND only). Added Webhook URL copy/display sections for Flouci.
- **Testing (2026-05-20):** Created `FlouciGatewayTest` verifying redirect behavior, return validations, and webhook notifications.

---

## 19I. Version 4.3.0 Strategic Update Cycle (Continued 2026-04-22)

- **Feature:** Overhauled **Admin Product Management** (`/admin/products/{id}/edit`) with a premium collapsible version interface and dynamic AJAX sub-category selection.
- **Developer Platform (v1):** Introduced a complete integration ecosystem for external websites.
- **Implementation:** Added OAuth 2.0 Authorization Code flow, application management dashboard (`/developer/apps`), and admin moderation workspace (`/admin/developers`).
- **Superdesign:** Redesigned all developer-related admin views (`/admin/developers`, `/admin/developers/settings`, `/admin/developers/show`) using the Duralux "superdesign" aesthetic.
- **Localization:** Standardized the `messages.` translation pattern across all Store views and added comprehensive bilingal support (AR/EN) for the Developer Platform.
- **Fix:** Resolved 500 errors on `/portal` and landing page footer by correcting legacy route name references.

---

## 19J. Version 4.3.1 Maintenance Cycle (2026-04-23)

- **Fix:** Resolved "Page Expired" (419) error during **ADStn OAuth token exchange** by excluding `/oauth/token` from CSRF verification in `bootstrap/app.php`. This enables successful server-to-server POST requests for access token retrieval.

---

## 19K. Version 4.3.2 Update Cycle (Continued 2026-05-05)

- **Feature:** Integrated **Paddle** as a fully supported payment gateway, adding `PaddleGateway` to the billing gateway registry alongside Stripe, PayPal, Bank Transfer, and Lemon Squeezy.
- **Implementation:** Added `app/Services/Billing/Gateways/PaddleGateway.php` using Paddle's Transactions API for hosted checkout, return verification, and webhook processing.
- **Webhook:** Paddle webhook signature verification uses HMAC SHA256 with `Paddle-Signature` header parsing (`ts=...;h1=...`) and a 5-minute replay-attack tolerance.
- **Config:** Extended `SubscriptionGatewaySettings::DEFAULTS` and `SECRET_FIELDS` with `paddle` gateway (api_key, price_id, webhook_secret, mode).
- **Admin UI:** Added Paddle configuration section to `/admin/billing/gateways` with API Key, Price ID, Webhook Secret, and Sandbox/Live mode controls.
- **Feature:** Added a new **Refund Policy** legal page at `/refund`, handled by `PageController@refund` with dedicated SEO configuration.
- **View:** Created `themes/default/views/pages/refund.blade.php` with an amber/orange accent design, dark mode support, and 8 content sections.
- **Footer:** Integrated a Refund Policy link in `footer.blade.php` with `fa-solid fa-rotate-left` icon.
- **i18n:** Added Paddle translation keys (EN/AR) and 22 refund policy translation keys across all 9 supported languages.
- **Plugin System:** Enhanced the **Plugin Documentation Hub** with a secure asset serving mechanism. Added `AdminController@pluginAsset` and the `admin.plugins.asset` route to serve internal extension images (png, webp, etc.) from outside the web root.
- **Markdown:** Implemented an automatic URL rewriter in `AdminController@pluginDetails` that converts relative Markdown image paths into platform-safe asset URLs, resolving 404 display issues for extension documentation.
- **Fix (2026-05-10)**: Resolved a critical **500 Internal Server Error** on the **Admin Product Edit** page (`/admin/products/{id}/edit`) by refactoring Blade directives and ensuring consistent variable extraction.
- **Fix (2026-05-10)**: Fixed the dynamic sub-category selector in the **Store Creation** page, ensuring correct AJAX-driven selection for script types and parent scripts.

---

## 19M. Version 4.3.4 Strategic Update Cycle (Started 2026-05-21)

- **Status:** Complete.
- **Focus:** Paid plugin licensing, domain verification API, store product keys, and developer guides.
- **Feature (2026-05-21):** Implemented product licensing scheme (`product_licenses` table) and verification endpoint (`/api/license/verify`).
- **Integration (2026-05-21):** Integrated license keys with `StoreController` download flows. Added license card to store sidebar in `show.blade.php`.
- **Documentation (2026-05-21):** Documented paid plugin conventions in `PLUGIN_GUIDE.md` and updated `changelogs.md`.
- **Bugfix (2026-05-27):** Fixed mobile app private messages **red screen crash**. Updated `Api\MessageController::index` to return `last_message`/`unread_count`/`route_key` matching Flutter expectations. Added `GET /api/messages/updates` and `POST /api/messages/{identifier}/read` routes. Enhanced `MessageConversationService::resolvePartner` with username fallback. Added null safety guards to web `MessageController`.

---

## 19N. Admin Widgets Update (2026-06-28)

- **Feature:** Introduced new widgets `widget_online_members` and `widget_recent_comments` to the widget ecosystem.
- **Admin UI (Superdesign):** Refined `/admin/widgets` with unified action buttons, polished empty states, and standard `admin-form-control` classes matching the Duralux framework.
- **Translations:** Added mandatory multilingual keys (`online_members`, `recent_comments`, `no_users_online_right_now`, `no_comments_found`) to `lang/en/messages.php` and `lang/ar/messages.php` adhering to the system's strict translation priority.

---

## 20. Maintaining This File

> **⚠️ RULE: This `Agents.md` file MUST be kept up to date.**

Whenever you make changes that affect any of the following, **update this file accordingly before finishing the task:**

- Adding, renaming, or removing **controllers, models, services, or middleware**
- Adding or changing **routes or URL patterns**
- Adding new **database tables or migrations**
- Adding new **plugins, themes, or languages**
- Introducing new **translation keys** (Must update at least `lang/en/messages.php` and `lang/ar/messages.php` to maintain the multi-language priority system)
- Changing **authentication, authorization, or admin ACL logic**
- Introducing new **architectural patterns or conventions**
- Adding or modifying **environment variables**
- Changing the **directory structure**
- Adding new **rules or coding conventions**
- Updating the **project version**
- Adding or expanding **Social Links** platform support

If in doubt, update it. An outdated `Agents.md` causes future agents to make wrong assumptions and waste time. Keeping it accurate is as important as keeping the code itself correct.

> **⚠️ CRITICAL ARCHITECTURAL & DOCUMENTATION RULE FOR `Documents/changelogs.md` & `Agents.md`:**
> Both `Documents/changelogs.md` and `Agents.md` are strictly reserved for the **Core Script** only (the default frontend theme `themes/default`, default admin theme `admin_themes/default`, core Laravel controllers, models, services, database migrations, and core architecture).
> - **NEVER** document or mention any additional/external themes in `Documents/changelogs.md` or `Agents.md` — ONLY the default theme (`themes/default`) is recognized and documented.
> - **NEVER** document or mention any specific standalone or add-on plugins in `Documents/changelogs.md` or `Agents.md` — document only the core plugin architecture and extension hub mechanisms.
> - **NEVER** write any Arabic characters in `Documents/changelogs.md` (must be 100% English).

- **Support (2026-06-28):** Added `BannerServingSettings`, `LinkServingSettings`, and `VisitExchangeSettings` to `app/Support/` to handle dynamic concurrency and fallback configs.
- **Feature (2026-06-29):** Expanded Store Categories adding Graphics, Audio, Video, eBooks, Software, and Courses with dynamic subcategories via `StoreCategoryCatalog`.
- **Feature (2026-07-01):** Aligned Premium Themes upgrade logic in `ThemeManager` with Plugins to securely pass `license_key` for marketplace validation.
- **Security (2026-07-02):** Executed comprehensive security audit fixes including AdminController upload validation, StatusPostService MIME checks, CSP headers, and HTTP rate limiting.
- **Bug Fix (2026-07-03):** Fixed KB categories table corruption (Error 1813), and CSP blocking Markdown rendering in Knowledgebase.
- **Feature (2026-07-06):** Added **Free SEO Checker** (`/directory/seo-checker`) tool with role-based access gating and a premium "Superdesign" UI, seamlessly integrated into the directory and home dashboards.
- **GitHub Standards & CI (2026-07-22):** Cleaned up `FUNDING.yml`, added structured Issue templates (`bug_report.yml`, `feature_request.yml`, `config.yml`), PR template (`PULL_REQUEST_TEMPLATE.md`), automated GitHub Actions testing pipeline (`.github/workflows/tests.yml`), `CONTRIBUTING.md`, and `CODE_OF_CONDUCT.md`.
- **v4.5.0 Groundwork (2026-07-25):** Initialized release cycle for MYADS v4.5.0, bumped canonical `SystemVersion::CURRENT` to v4.5.0, updated system documentation, and configured dynamic admin panel version badges.
- **Reaction System Optimization (2026-07-26):** Created composite performance indexes (`like`, `options`, `notif`), optimized `GamificationService` badge queries (reduced query count by >95%), added centralized `ReactionService`, enabled Optimistic UI updates on mobile (`v1.5.0+10`), and added web request debouncing.
- **Store Script Subcategories (2026-07-26):** Seeded default `scriptcat` options (CMS, Blog, Forum, Ecommerce, Social_Network, Marketplace, LMS, CRM, Helpdesk, Booking, Directory, Portfolio, Wiki, API, Landing_Page, Newsletter, Survey, Project_Management, File_Management, Others) via migration `2026_07_26_235900_seed_script_subcategories.php`, fixed the empty subcategory selector on `/store/create` for the `script` main category, and added a dedicated admin management page at `/admin/store/script-categories` with full CRUD, sidebar link, and EN/AR translations.
- **v4.5.1 Groundwork (2026-08-01):** Initialized release cycle for MYADS v4.5.1, bumped canonical `SystemVersion::CURRENT` to v4.5.1, and fixed SCEditor initialization failures across admin/forum content editors.
- **Bug Fix (2026-08-01):** Fixed a 500 error when saving settings on `/admin/database-cleanup`, caused by `AdminController::databaseCleanupAction()` and `DatabaseMaintenanceService` writing/reading non-existent `o_name`/`o_value` columns on the `options` table. Corrected both to use the table's real `name`/`o_valuer` columns scoped with `o_type = 'system_setting'`, so auto-cleanup retention settings now persist and are actually honored.
- **Bug Fix (2026-08-01):** Fixed misleading "Clean Logs" feedback on `/admin/database-cleanup` — the action always showed a generic success message even when no log files needed cleanup (within retention/size limits), making it look like nothing happened. `AdminController::databaseCleanupAction()` now measures `storage/logs` size before/after running `myads:log-cleanup` and reports the actual space freed, or explains the active retention limits when there is nothing to clean. Added translation keys `logs_cleaned_freed` and `logs_cleaned_none` to `ar`, `en`, `ja`, `ru`, `sr`, `zh_CN`, `zh_TW`.
- **v4.5.2 Groundwork (2026-08-06):** Initialized release cycle for MYADS v4.5.2, bumped canonical `SystemVersion::CURRENT` to v4.5.2, updated system documentation (`AGENTS.md`, `API_DOCS.md`, `README.md`), configured dynamic admin panel version badges and About page timeline, and integrated modular Rich Text Editor plugin architecture.
- **v4.5.3 Groundwork & Dynamic Plugin Architecture (2026-08-22):** Initialized release cycle for MYADS v4.5.3, bumped canonical `SystemVersion::CURRENT` to v4.5.3, updated system documentation, and completely refactored `PluginServiceProvider` to eliminate all hardcoded plugin names with zero-configuration dynamic auto-discovery in testing and dynamic `plugin.json` slug-to-directory resolution in production.
- **v4.5.3 Security Hardening & Platform Audit (2026-08-23):** Executed a comprehensive security audit and vulnerability remediation suite for MYADS v4.5.3. Remediated Stored SVG XSS in `StatusController::editorUploadImage`, patched OAuth authorization Open Redirect in `OAuthController::authorizeResponse`, enforced default session encryption (`SESSION_ENCRYPT=true`) and secure HTTPS-only cookies (`SESSION_SECURE_COOKIE=true`), converted legacy MD5 and client secret comparisons to constant-time `hash_equals()` with failed login telemetry, secured installer bypasses with cryptographic tokens in `InstallerGuard.php`, added SHA-256 integrity signature verification (`update.php.sha256`) before executing custom update scripts, implemented centralized `http_secure()` helper enforcing strict SSL certificate validation in production, added multilingual username regex whitelisting, masked database connection errors during installation, and fully synchronized Developer API v1 model queries with the active database schema.
- **v4.5.3 Proposals & Core Engine Enhancements (2026-08-26):** Completed all major v4.5.3 roadmap proposals:
  - **Proposal RT-04 (Real-Time Events Engine — SSE Live Stream):** High-performance Server-Sent Events (SSE) live streaming engine (`/live/stream`, `/api/live/stream`) with `LiveStreamController` and `LiveEventStreamService` for real-time notification/message badges, feed updates, admin alerts (`id=1`), and proactive session-lock release.
  - **Proposal ADS-05 (Anti-Fraud Shield & Ad Quality Engine v2):** Enterprise-grade ad anti-fraud shield with IAB Viewability Standard (>= 50% visibility >= 1s), real-time human behavior fingerprinting (mouse trajectory, touch duration, WebGL/bot tests), async view beacons (`/ads/custom/view/{token?}`), and advertiser point protection with granular reason tagging (`RAPID_CLICK`, `HIDDEN_TAB`, `BOT_FINGERPRINT`, `DWELL_TOO_SHORT`, `UNVIEWABLE`) on `custom_ad_events`.
  - **Proposal DB-08 (Smart Micro-Caching & High-Traffic Query Optimization):** High-throughput database query optimization reducing load by >80% with compound B-Tree indexes across `status`, `smart_ads`, `banner`, `link`, and `custom_ad_events`, and smart 20s TTL in-memory micro-caching for candidate ad pools.
  - **Proposal THEME-07 (Live Theme Customizer & Dynamic CSS Variables Engine):** Interactive visual customizer (`/admin/themes/customizer`) with responsive split-screen preview (Desktop, Tablet, Mobile), brand colors, Google & Arabic fonts (Inter, Cairo, Tajawal, Roboto, Outfit, System), border radius, glassmorphism, and compiled CSS variables file generation.
- **v4.5.3 Official Public Release (2026-08-26):** Updated `/admin/about` page with v4.5.3 What's New highlights and complete changelog timeline, updated all 14 locale translation packs (`lang/*/about.php`), verified PHPUnit automated test suites, and prepared all assets for public release.
- **v4.5.4 Official Release — Developer Platform Lifecycle, Database Reliability & Maintenance (2026-08-27):**
  - **Developer Platform Application Deletion & Cascade Lifecycle:** Implemented secure self-service application deletion for developers (`/developer/apps`, `/developer/apps/{id}`) and administrative moderation deletion (`/admin/developers`, `/admin/developers/{id}`) with ownership validation, Danger Zone workspaces, confirmation dialogs, and automated database cascading revocation (`ON DELETE CASCADE`) across access tokens, refresh tokens, authorizations, and authorization codes.
  - **High-Traffic Compound Indexes Resilience & MyISAM Key Limit Patch:** Fixed MySQL/MariaDB 1000-byte key length limit error (`SQLSTATE[42000]: 1071`) in migration `2026_08_26_010000_add_high_traffic_compound_indexes.php` with proactive `InnoDB ROW_FORMAT=DYNAMIC` table conversion, column value sanitization, and isolated try/catch handlers for resilient, zero-downtime execution.
  - **What's New / About Page & Multilingual Parity:** Updated `/admin/about` page with v4.5.4 What's New highlights, stable changelog timeline entry, synchronized all 14 locale translation packs (`lang/*/about.php`), and verified PHPUnit test suites (100% pass rate).
- **v4.5.5 Official Public Release — OAuth 2.0 RFC 6749 Section 4.1.2 Compliance, Developer Platform Resilience, Reverse Proxy Compatibility, Universal Schema Resilience & Real-Time Sync (2026-09-04):**
  - **RFC 6749 Section 4.1.2 Redirect Query Concatenation (`OAuthController::buildRedirectUri`):** Dynamically appends parameters using `&` (e.g. `&code=` or `&error=`) when third-party `redirect_uri` contains existing query strings (such as WordPress plugin callback `admin.php?page=adstn-auto-poster&action=adstn_oauth_callback`), resolving URL corruption caused by double question marks (`callback?code=...`).
  - **Universal Database Schema Resilience & Self-Healing (`DeveloperOAuthService`, Models & Migration `2026_09_03_170000`):** Created migration `2026_09_03_170000_ensure_developer_platform_columns.php` and runtime self-healing validation. Disabled Eloquent automatic timestamps (`public $timestamps = false`) on `DeveloperAuthorizationCode`, `DeveloperAccessToken`, `DeveloperRefreshToken`, and `DeveloperAuthorization` so Eloquent never forces non-existent `updated_at` or `created_at` columns. Implemented universal dynamic column inspection (`getTableColumns()`) and strict intersection filtering (`array_intersect_key()`) in `DeveloperOAuthService`, alongside automatic regex-based bad-column stripping on QueryException.
  - **Dynamic Fallback Expiration Calculation:** Added graceful timestamp fallbacks in `DeveloperAuthorizationCode::isExpired()` (`created_at + 10 minutes`), `DeveloperAccessToken::isExpired()` (`created_at + 30 days`), and `DeveloperRefreshToken::isExpired()` (`created_at + 90 days`) ensuring compatibility with legacy database schemas.
  - **Zero Database Information Leakage on OAuth Errors:** Wrapped all authorization endpoints in sanitized exception handlers rendering themed 500 error views (`theme::errors.500`) without exposing database hosts, user credentials, or SQL queries, writing full diagnostic traces exclusively to `storage/logs/laravel.log`.
  - **HTTP Basic Authentication Support (`RFC 6749 Section 2.3.1`):** Added support for client credentials delivered via HTTP Basic Authentication header (`Authorization: Basic ...`) on the `/oauth/token` endpoint, seamlessly extracting `client_id` and `client_secret` if not present in the POST request body.
  - **WAF / ModSecurity Sensitive Scope Normalization (`DeveloperScopeCatalog`):** Normalized scope aliases (`profile.read`, `user_profile.read`, `user_profile_read`, `user-profile-read`) to `user.profile.read` to prevent OWASP CRS Rule 930120 False Positives (`~/.profile`).
  - **Draft Application Development Testing Mode (`DeveloperApp::isUsableBy`):** Permitted application developers to authorize and test their own applications while in `draft` status without administrative approval.
  - **View Exception Safety & Resilient Date Formatting:** Safeguarded `@includeIf('theme::partials._customizer_head')` across layouts and views to eliminate `ViewNotFoundException` during view cache reloads, and secured `optional($auth->created_at)->format(...)` in the authorized applications view to maintain compatibility with legacy or timestamp-less database records.
  - **Cloudflare & Reverse Proxy HTTPS Protocol Trust:** Configured `$middleware->trustProxies(at: '*')` in `bootstrap/app.php` to properly trust `X-Forwarded-Proto: https` from Cloudflare reverse proxies, preventing 301 HTTP-to-HTTPS redirect degradation that converts `POST` requests to `GET` and strips request payloads.
  - **Developer Platform Route Disambiguation:** Enforced numeric route constraints `->whereNumber('app')` across all application endpoints (`/developer/apps/{app}`) in `routes/web.php` and restricted update methods specifically to `PUT`, eliminating route matching collisions with `POST /developer/apps`.
  - **Clean JSON Payload Architecture for Developer Forms:** Modernized application creation (`create.blade.php`) and management (`show.blade.php`, `scripts.blade.php`) forms to submit structured JSON payloads (`Content-Type: application/json`) with dynamic CSRF token extraction, matching the robust AJAX pattern across `master.blade.php`.
  - **Real-Time SSE Badge State & Message Synchronization:** Corrected unread message badge count logic in `LiveEventStreamService` to count `state != 0` (unread) rather than `state = 0` (read), eliminating false `+99` badge counts, and synchronized message state across `DeveloperApiController` (`state = 3`).
  - **Live Theme Customizer Site-Wide Persistence:** Enhanced CSS cascading precedence, dynamic header partial injection, multi-page iframe switcher preview, and compiled CSS variables across all frontend and auth layouts.
  - **Superdesign Code & Mermaid Diagram Engine:** Integrated interactive Mermaid diagrams and macOS-style dark code windows across Knowledgebase (`/kb/*`), Store (`/store/*`), and Forums (`/forum/*`).
  - **Security Hardening (league/commonmark v2.10.0):** Patched XSS filter bypass in `league/commonmark` (Dependabot #70), upgraded `nette/schema` to `v1.3.6`.
- **v4.5.6 Official Release — Developer Platform API Authorization Resilience, Multi-Environment Token Extraction & Fault-Tolerant Publishing (2026-09-05):**
  - **Universal Token Extraction Pipeline (`DeveloperApiController::validateToken`):** Multi-tier Bearer token extraction resolving 401 Unauthorized errors across reverse proxy, FastCGI, FPM, cPanel, and Apache environments. Cascades across `$request->bearerToken()`, `Authorization` / `authorization` headers, `HTTP_AUTHORIZATION`, `REDIRECT_HTTP_AUTHORIZATION`, `REDIRECT_REDIRECT_HTTP_AUTHORIZATION`, `apache_request_headers()`, case-insensitive regex matching (`Bearer\s+(\S+)`), and URL query/POST payload fallback (`access_token`).
  - **Dynamic Catalog Scope Granting & Auto-Syncing (`OAuthController`):** Resolved 403 "Insufficient scope" errors by eliminating pre-registration scope stripping during authorization. Grants all valid catalog scopes requested by third-party integrations (e.g. `user.content.write` from WordPress plugins) and consented to by the user, automatically synchronizing newly approved scopes back to `developer_apps`.
  - **Expanded Scope Alias Normalization (`DeveloperScopeCatalog` & `DeveloperApiController`):** Added extensive alias mappings for content publishing (`content.write`, `posts.write`, `publish_posts`, `posts.create`, `content.create`, `user.content.create`), profile reading, identity, reactions, messages, and follows, normalized transparently during both authorization and token validation.
  - **Multi-Format Token Scope Deserialization (`DeveloperAccessToken`):** Added Eloquent `getScopesAttribute` and `setScopesAttribute` accessors handling JSON arrays, comma-delimited strings, and space-delimited strings transparently to eliminate scope comparison discrepancies.
  - **Developer API Controller Exception Safety & Syntax Patch:** Fixed syntax error on `ownerContent` (missing `catch` block on `try`), wrapped all Developer API v1 actions in `try-catch (\Throwable $e)` with debug telemetry to `storage/logs/laravel.log`, and ensured standardized JSON error envelopes.
  - **Forum-Topic-First Status Publishing Architecture:** Handled schema constraint in `/api/developer/v1/me/content` by automatically creating a corresponding `ForumTopic` record before creating a `Status` record, ensuring clean and consistent database integrity.
  - **Automated Test Suite:** Built automated test suite `tests/Feature/DeveloperApiTest.php` and validated all 25 developer platform feature tests across `OAuthFlowTest.php` and `DeveloperApiTest.php` (100 assertions, 100% pass rate).
  - **Version Bump:** Bumped canonical `SystemVersion::CURRENT` and `ads_version()` to `4.5.6`.
- **v4.5.6 Feature Release — Extension Hub Zero-Reload AJAX Management, Plugin Automated Migrations & Live Client-Side Filtering (2026-09-08):**
  - **Automated Migration Execution on Plugin Activation & Upgrades:** Resolved the architectural requirement for administrators to manually navigate to `/admin/maintenance` after activating a plugin containing database migrations. Integrated automatic execution of pending plugin migrations via `Artisan::call('migrate', ['--path' => "plugins/{$dirName}/database/migrations", '--force' => true])` during `PluginManager::activate()` and `PluginManager::upgrade()`.
  - **Zero-Reload AJAX Extension Management (Plugins & Themes):** Enhanced `AdminController::activatePlugin`, `deactivatePlugin`, and `activateTheme` to detect AJAX requests (`$request->expectsJson() || $request->ajax()`) and return structured JSON envelopes. Upgraded `plugins.blade.php` and `themes/index.blade.php` with seamless client-side form interception, button loading spinners, instant badge swapping (`active` vs `inactive`), toggle form attribute updates, delete modal permission updates, and glassmorphic floating toast alerts.
  - **Instant Client-Side Category Filtering & Quick Search:** Implemented zero-reload interactive filter chips for All, Active, Inactive, and Available Updates with live synchronized counters, real-time keyword search, and contextual empty state cards across `/admin/plugins` and `/admin/themes`.
  - **Comprehensive Automated Test Coverage:** Developed `tests/Feature/Plugins/PluginMigrationActivationTest.php` and `tests/Feature/Themes/ThemeAjaxActivationTest.php` validating automated migration execution, idempotency, view rendering with filter markup, and JSON responses for AJAX activate/deactivate across plugins and themes (9 tests, 55 assertions, 100% pass rate).
- **Store Product Pages Topic-First Architecture & SEO Optimization (2026-09-09):** Reconfigured the product detail view (`/store/{name}`) in the default theme to make the Topic tab default active and eliminated the redundant Details tab. Rendered markdown server-side (`Str::markdown`) with `itemprop="description"` and `data-rendered="true"`, ensuring immediate indexing without layout shift. Embedded native Schema.org `Product`, `Offer`, and `BreadcrumbList` JSON-LD via `SeoManager.php`, enforced single `<h1>` hierarchy (`section-title`), added semantic HTML5 tags (`<article>`, `<header>`, `<aside>`), and optimized hero image loading (`loading="eager" decoding="async"`). Added automated test coverage in `StoreProductKnowledgebaseUiTest.php` and `SeoSystemTest.php` (100% pass rate).
- **Admin Updates Engine Hardening, Pre-Update Snapshot Backups & Superdesign Dashboard Overhaul (2026-09-12):** Hardened the `/admin/updates` backend engine and completely redesigned its user interface following `.superdesign` (`body.admin-premium-shell`). Enhanced `UpdateSafetyService` with automated disk space capacity checks (>= 50 MB) and PHP runtime version checks. Upgraded `ReleaseUpdateService` with pre-update snapshot file backups into `storage/app/myads_updates/snapshots/`, package SHA-256 checksum verification, explicit `opcache_reset()` bytecode invalidation, and multi-tier cache purging. Overhauled `updates.blade.php` with a modern hero header, live KPI metrics strip, 2-column layout, interactive live 7-stage progress stepper (`#update-progress-panel`), DOMPurify-sanitized Markdown release notes, security checklist card, backup acknowledgment modal, and added primary localization keys across Arabic and English. Validated 100% pass rate across all 11 feature tests in `UpdateSafetyFeatureTest.php`.
- **Asynchronous Queue Engine, Dedicated Priority Channels & System Monitor Diagnostics (2026-09-13):** Architected asynchronous task dispatching across 4 dedicated priority channels (`high`, `default`, `media`, `maintenance`) via `config/queue.php`. Standardized async transactional email dispatching via `SendTransactionalEmailJob` with exponential backoff (`[10, 30, 60]`), updated `SystemNotificationMail` to implement `ShouldQueue`, refactored `NotificationService::send()` to queue community notifications asynchronously (eliminating legacy `app()->terminating` HTTP-only workaround), and converted 2FA code email dispatching to channel `high` with graceful fallback. Designed an interactive `@.superdesign` Queue Engine card on `/admin/system-monitor` featuring driver badge, live channel counters, worker daemon command snippet, and 1-click administrative actions to retry or flush failed jobs with 100% test coverage in `AsyncQueueSystemTest.php` (8 passed, 34 assertions).
- **Platform-Wide Performance Overhaul, TTFB Optimization & N+1 Query Elimination (2026-09-13):** Solved the critical page load latency issue reported across the platform. Implemented static in-memory memoization in `theme_asset()`, `admin_asset()`, and `ads_site()` in `app/helpers.php` and `ThemeServiceProvider.php`, eliminating 320+ redundant database queries (`information_schema.tables` and `SELECT * FROM setting LIMIT 1`) per page load. Overhauled community feed activity decoration in `StatusActivityService::decorateMany()` with bulk preloading of reactions, grouped emoji counters, comments count, repost counts, authenticated user interaction data, and site admin statuses, slashing queries on `/portal` from 566 down to 68 (-88%) and reducing response time from 9,234ms down to ~256-368ms (a 25x speedup). Implemented caching across bootstrap services (`AppServiceProvider` language scanner cache, `PluginServiceProvider` active plugins cache with automatic cache busting on toggle in `PluginManager`, `MailConfigServiceProvider` config cache, and 5-minute cache on `BlockBannedIp` checks). Removed frontend render-blocking bottlenecks in `master.blade.php` (eliminated 1.5s FOUC body opacity freeze, replaced bloated 7-font Google Fonts URL with lean Inter & Outfit fonts, added `defer` to `plyr.js`), fixed fatal 500 error on `/video`, and added `mod_deflate` GZIP compression and `mod_expires` 1-year browser caching rules to `.htaccess` and `public/.htaccess`. Benchmarks confirmed `/` responding in 18-41ms, `/forum` in 38-41ms, `/video` in 92-101ms, and `/directory` in 156-175ms with 44 MB peak memory usage.
- **Admin Dashboard Instantaneous Launch & Sequential AJAX Data Loading Pipeline (2026-09-18):** Overhauled `/admin` (`AdminController::index`) to resolve heavy load latencies. Decoupled the initial page rendering from 30+ synchronous, blocking database aggregations and an external GitHub release check, slashing initial TTFB/shell load time to <30ms. Implemented 6 dedicated, protected AJAX endpoints (`ajaxDashboardKpis`, `ajaxDashboardReactions`, `ajaxDashboardActivity`, `ajaxDashboardAdCharts`, `ajaxDashboardCommunityCharts`, and `ajaxDashboardVersionCheck`) and Blade partials (`admin_themes/default/views/admin/partials/dashboard_kpis.blade.php`, `dashboard_reactions.blade.php`, `dashboard_activity.blade.php`). Built an asynchronous sequential client-side execution pipeline (`loadDashboardSequentially()`) with `.sd-skeleton` shimmer placeholders in light and dark mode (`app-skin-dark`), achieving a smooth, progressive zero-layout-shift UI without changing any existing visual styling or functionality. Covered by automated PHPUnit test suite (`tests/Feature/AdminDashboardAjaxTest.php`, 8 tests, 26 assertions, 100% pass rate).
- **Official GitHub Sponsors Program Integration (/admin & /admin/about) (2026-09-19):** Following the official approval of MrGhozzi's GitHub Sponsors profile (`https://github.com/sponsors/mrghozzi`), overhauled the sponsorship and community support modules across the administrative console. On `/admin` (`index.blade.php`), introduced a prominent, verified GitHub Sponsors CTA with official pink/magenta gradient branding (`#ea4aaa`), verified badge, community sponsor chip, and organized secondary platforms (Patreon, Ko-fi, Ba9chich). On `/admin/about` (`about/index.blade.php`), integrated a dedicated GitHub Sponsors hero action button, an open-source Spotlight banner with verification badge and tier descriptions, and verified footer links. Added comprehensive multilingual localization across all 14 supported languages in `lang/*/about.php` and `lang/*/messages.php`, with 100% automated test coverage in `AdminAboutPageTest.php` and `AdminDashboardAjaxTest.php`.
- **Administrative Billing Superdesign & Core English Standardization (2026-09-23):** Overhauled all 8 administrative billing views (`/admin/billing/*`) with the `.superdesign` design system, glassmorphic metric cards, responsive tables, receipt modal with zoom and original download, and AJAX workflows for reviews and payment simulations. Standardized English as the primary source code language across all core Blade templates and PHP codebase files, eliminating over 330 hardcoded Arabic null-coalescing fallbacks (`?? '...'`), and synchronized all translation keys between `lang/en/messages.php` and `lang/ar/messages.php` with 0 Arabic characters in source files.
- **Administrative Member Management Suite Superdesign & Zero-Reload AJAX Overhaul (2026-09-23):** Completely modernized the administrative user management dashboard (`/admin/users`) and member edit console (`/admin/users/{id}/edit`) using the `.superdesign` design language (`admin-premium-shell` tokens, Duralux theme) and Vanilla JS AJAX architecture. Upgraded `AdminController.php` with global KPI metrics (Total, Online, Verified, Admins, Total Points), dynamic 10-column sorting, debounced multi-field search (username, email, ID, public UID), role/status/verification filters, and dual JSON/HTML responses. Created reusable `partials/users_table.blade.php` with optimistic single-click verification toggle and mobile cardify layout. Added 7 interactive administrative modals: Add User with secure random password generator, Quick Balances & Credits adjustment (+/- increments and absolute values across 5 wallet types), Quick Password Reset with clipboard copy tool, Quick View Member Dossier with 2FA emergency reset (`resetUserTwoFactor`), Direct In-App Notification dispatch (`notifyUser`), and safeguarded Single and Bulk Deletion preventing removal of Super-Admin (`id = 1`) or self. Redesigned `/admin/users/{id}/edit` with Prev/Next user navigation shortcuts, 5-balance wallet strip, and an ergonomic 6-tab interface with AJAX form submissions. Synchronized all missing translation keys across `lang/en/messages.php` and `lang/ar/messages.php` with full RTL and dark mode support.
- **User Dashboard (/home) Superdesign Modernization & Zero-Reload AJAX Overhaul (2026-09-24):** Redesigned the primary authenticated user dashboard (`/home`, `themes/default/views/home.blade.php`) adhering to `.superdesign` design tokens (`--sd-*`) and responsive UX architecture. Created an integrated Hero Command Header displaying user greetings, membership tier, glowing PTS balance badge, and immediate quick-actions; a 4-pill Quick Inventory Strip monitoring live balances for Banner Ads (`$user->nvu`), Text Ads (`$user->nlink`), Visits Exchange (`$user->vu`), and Smart Ads credits (`$user->nsmart`); 4 elevated KPI Performance Cards linked directly to ad management suites (`/b_list`, `/l_list`, `/v_list`, `/ads/smart`); streamlined SaaS Promotional Service Launchpads (Smart Ads Studio, YouTube Views Exchange, Custom Ads Marketplace, and instant 1-click SEO Checker audit tool); and a dedicated Referral Accelerator Hub with instant 1-click clipboard referral link copy. Engineered a zero-reload AJAX operations engine across `HomeController.php` (`convertPoints`, `transferPts`, `generateVoucher`, `claimVoucher`) returning structured JSON envelopes with complete 5-wallet balance payloads (`pts`, `nlink`, `nvu`, `vu`, `nsmart`) and explicit model refreshing (`$lockedUser->refresh()`), client-side live conversion calculation (`pts * ratio`) with quick preset increments (`+10`, `+50`, `+100`, `All`), peer-to-peer PTS transfer with atomic locking, tabbed voucher generation with instant code copy and in-place voucher redemption. Eliminated redundant server-rendered page roundtrips to optimize server resources and page speed. Standardized 100% core English source code, eradicated legacy obscure translation keys (`cnc0p`, `tnopmtrnon`, `phbdp`, `phbdb`, `phbdv`), synchronized 40+ multilingual translation keys across `lang/en/messages.php` and `lang/ar/messages.php` (including `Clicks`, `clicks`, `credits`), and verified 100% test pass rate in dedicated automated test suite `tests/Feature/HomeDashboardModernizationTest.php` (7 passed, 36 assertions) with zero regressions across `PointHistoryTest` and `ReferralSystemTest`.
- **v4.6.0 Official Release — Modern Visual Design System, Mobile Navigation Hub, Advanced File & Plugin Security Hardening, Guest Micro-Caching, Dual Banner Image Upload, Community Portal & Feed Algorithm Superdesign Suite, SEO Head Sanitizer & Sensitive Paths Defense-in-Depth (2026-09-25 / 2026-09-26):**
  - **Admin SEO Head Snippets & Google AdSense Integration (`app/Support/SeoHeadSanitizer.php`):** Upgraded `SeoHeadSanitizer` (`/admin/seo/head`) to fully support Google AdSense script integration (`<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js..." crossorigin="anonymous"></script>`), external scripts with `data-*` attributes (`data-ad-client`), inline scripts, `<style>`, `<noscript>`, and HTML comments, preventing script stripping while preserving strict protection against malicious pseudoprotocols (`javascript:`). Updated locale guidance in Arabic, English, and French, with complete test coverage (`SeoHeadSanitizerTest`, `SeoSystemTest`).
  - **Sensitive Paths & Environment Defense-in-Depth Shield (`index.php`, `app/Http/Middleware/BlockSensitivePaths.php`, `.htaccess`, `nginx-security.conf`):** Implemented an ultra-early URI guard in root `index.php` executing prior to Composer autoload and framework booting to reject `/env`, `/.env`, `/composer.json`, `/composer.lock`, `/artisan`, and sensitive paths with HTTP 403 Access Denied. Registered a prepended global middleware `BlockSensitivePaths` in `bootstrap/app.php` providing defense-in-depth against URL-encoded attacks, dotfiles, and internal directories (`storage/`, `bootstrap/`, `config/`, `database/`, `app/`, `vendor/`), accompanied by Apache `.htaccess` rules and Nginx/Cloudflare WAF configuration recipes.
  - **Community Portal & Feed Algorithm Superdesign Suite (`/portal` & `/admin/community/feed/settings`):** Fully overhauled `/portal` with `.superdesign` design tokens, bidirectional LTR/RTL support, adaptive dark mode, zero-reload AJAX tabbed feed navigation (`All`, `Following`, `Groups`, `Media`) with infinite scroll, and debounced live search (`search_results.blade.php`). Created dynamic administrative algorithmic scoring controls with 1-click presets (`Balanced`, `Viral Discovery`, `Breaking News`, `Eco/Low Load`) and a real-time interactive CSS weight distribution simulator in `AdminCommunityFeedController.php`.
  - **Dual Banner Image Upload & URL Resolution:** Integrated `BannerImageUploadService.php` supporting both local file uploads (`upload/banners/`) and external URLs with instant client-side preview across frontend promotion (`promote.blade.php`), banner creation/editing (`banners/create.blade.php`, `banners/edit.blade.php`), and admin creative studio (`banner_edit.blade.php`).
  - **Platform Security & Isolation:** Implemented binary magic bytes validation and native SVG stored-XSS sanitizer (`FileUploadSecurityService`), plugin ZIP directory traversal guard, private message encryption key invariant protection (`APP_KEY` overwrite shield in `bootstrap/app.php`), symmetric conversation route keys, and isolated plugin safe boot engine (`PluginServiceProvider.php`) preventing third-party extension crashes.
  - **High Performance & Micro-Caching:** Guest micro-caching (`GuestPageCacheMiddleware`) with conditional HTTP 304 ETag optimization, instantaneous admin dashboard launch (<30ms) with sequential AJAX data streaming, automated WebP conversion engine, and Google Sitelinks Search Schema.org integration.
  - **Full Automated Test Suite:** Verified 100% pass rate across feature and unit test suites (`SeoHeadSanitizerTest`, `PortalAjaxRedesignTest`, `BannerImageUploadAndUrlTest`, `AdminAdsAjaxTest`, `AdminUsersAjaxTest`, `SecuritySuiteFeatureTest`, `MessagesRealtimeFeatureTest`, `V460SecurityHardeningTest`, `V460PerformanceAndSeoTest`).
- **v4.6.1 Release — Knowledge Base (/kb/*) Modernization, Zero-Reload AJAX Search, Administrative Moderation Engine & Schema Fault-Tolerance (2026-10-02):**
  - **Knowledge Base Global Portal (`/kb`):** Implemented a centralized, searchable documentation portal (`knowledgebase_portal.blade.php`, `StoreController@knowledgebasePortal`) aggregating all published articles, product documentation, global documentation KPIs (articles, products, contributors), category chips, and recently updated topics. Built using `.superdesign` design tokens with full responsive mobile and desktop layouts.
  - **Zero-Reload Fast AJAX Search (`/kb/{name}/search`):** Added a dedicated live search endpoint (`StoreController@knowledgebaseSearch`) returning matching articles, excerpts, direct URLs, and category tags in JSON. Enhanced client-side input with debounced querying, dynamic result dropdowns, and instant in-page topic card filtering without full page reloads.
  - **Reader Feedback System (`/kb/{name}/feedback`):** Introduced helpful / unhelpful article voting (`StoreController@knowledgebaseFeedback`) persisted completely without migrations using existing `options` records (`o_type = 'kb_feedback'`, `o_mode = article_id`, `name = voter_identifier`), with optimistic UI counters and single-click state transitions.
  - **Content Security & FOUC Elimination:** Encapsulated raw Markdown content inside `<template class="kb-source-markdown">` tags, preventing browser-level premature HTML injection and eliminating flash of unstyled content. Added client-side sanitization via `DOMPurify` and `marked.js` with server-side regex sanitization in `StoreController` removing malicious tags and event handlers while preserving code windows and Mermaid diagrams.
  - **Sticky Table of Contents (TOC) & Reading Ergonomics:** Added estimated reading time display (`X min read`), sticky auto-scrolling Table of Contents (`#kb-toc-container`) with IntersectionObserver / scrollspy tracking, and sibling article navigation cards (Previous / Next topic shortcuts).
  - **Markdown Authoring Modes & Visual Line Diff Viewer:** Enhanced article editing with tabbed authoring modes (Write, Split View, and Live Preview), plus StackEdit modal integration. Created a visual line-by-line diff viewer comparing pending contributor revisions with published articles (green additions with `+`, red deletions with `-`).
  - **Clean RESTful Routing & Non-Destructive Moderation:** Added clean RESTful URL aliases (`/kb/{name}/{article}`, `/kb/{name}/{article}/edit`, `/kb/{name}/{article}/pending`, `/kb/{name}/{article}/history`) with 100% backward compatibility for legacy colon routes (`/kb/{name}:{article}`, `/edk/`, `/pgk/`, `/hkd/`). Replaced destructive deletion of rejected revisions with non-destructive state marking (`o_order = 3`) for complete audit trails.
  - **Administrative Knowledge Base Management (`/admin/knowledgebase`):** Modernized the administrative moderation interface with `.superdesign` cards, high-level KPIs, 3-tab layout (All Articles, Pending Community Revisions, Documentation Structure), debounced live AJAX filtering, and dedicated moderation endpoints: Article Preview (`/admin/knowledgebase/article-preview/{id}`), Article Diff (`/admin/knowledgebase/diff/{id}`), One-Click Approve (`/admin/knowledgebase/approve-pending/{id}`), and One-Click Reject (`/admin/knowledgebase/reject-pending/{id}`).
  - **Taxonomy Categories Moderation (`/admin/kb/categories`):** Overhauled taxonomy category management with client-side live filtering, modern responsive card layouts, and zero-reload AJAX create, update, and delete actions with floating toast alerts.
  - **Multi-Language Localization:** Synchronized 50+ localized translation keys across `lang/en/messages.php` and `lang/ar/messages.php` covering all portal elements, feedback prompts, diff headers, and moderation actions with zero hardcoded strings.
  - **Automated Test Coverage:** Developed comprehensive feature test suite `tests/Feature/KnowledgebaseModernizationTest.php` validating portal, AJAX search, voting persistence, clean routing, and administrative moderation actions, achieving 100% pass rate across all 28 KB tests (173 assertions).
- **Standalone Photo/Image Post Overhaul & Hexagonal Avatar Styling (`s_type=4`, 2026-10-03):**
  - **Contemporary Social Media Aesthetics:** Redesigned the dedicated photo/image post view (`themes/default/views/forum/image.blade.php`) using `.superdesign` design tokens with a high-contrast responsive glassmorphic surface (`.photo-viewer-card`, multi-layer backdrop-filter, frosted borders).
  - **Signature Hexagonal Avatar Silhouette:** Implemented responsive CSS polygon clip-path (`polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%)`) on the post author avatar, perfectly matching the platform's default branding.
  - **Zero-Reload AJAX Interactions:** Built client-side AJAX interactions for post reactions/likes with animated counter updates, bookmark toggling, comment submissions with real-time DOM appending, and 1-click clipboard sharing with toast feedback.
  - **SEO & Performance Optimization:** Structured with semantic HTML5 (`<article>`, `<header>`, `<main>`, `<aside>`), single `<h1>` hierarchy, OpenGraph and Twitter card meta integration, responsive image zoom/lightbox, and eager image decoding.
  - **Localization & Exception Immunity:** Resolved HTTP 500 crashes on standalone photo routes by safely guarding author relationships and synchronized all action/interface strings across `lang/en/messages.php` and `lang/ar/messages.php`.
- **Administrative Global Notification Resilience & MySQL 1932/1813 Remediation (2026-10-03):**
  - **MySQL InnoDB Tablespace Desync Remediation:** Resolved global HTTP 500 error blocking all administrative routes (`/admin`, `/admin/plugins`, `/admin/users`, `/admin/settings`, `/admin/profile-verification/requests`) caused by MySQL error 1932 (`Table doesn't exist in engine`) and orphaned `.ibd` tablespace collision (error 1813). Cleaned orphaned tablespace files and re-ran migration `2026_09_29_000000_create_profile_verification_requests_table.php` via `artisan migrate --force`.
  - **Defensive Notification Service Fault-Tolerance:** Hardened `AdminNotificationService.php` by wrapping `ProfileVerificationRequest::count()` and notification checks in isolated `try ... catch (\Throwable $e)` blocks. Guaranteed that database engine or table anomalies will never cascade through `AdminNotificationComposer` to take down the administrative panel layout.
  - **Route & View Verification:** Verified 100% HTTP 200 OK responses across all administrative endpoints after clearing application and view caches.
- **v4.6.2 Official Release — Store Marketplace Customer Reviews & Media Previews Suite, Arabic & Unicode Slugs Architecture, Administrative Store Supervision & Reviews Moderation Engine, Service Orders Marketplace Peer-to-Peer Overhaul, Platform Disclaimer Architecture, Administrative Maintenance Resilience Suite, Professional Social Moderation Suite, Automated Content Quarantine Engine, Member Warnings & Strikes Tracking, Audit Moderation Logging, Real-Time Reporter Feedback Loops, True Threaded Comments (Nested Replies) Engine, Companion Flutter App (myads_app v1.8.0+22) Full API Parity Suite, Store Marketplace Overhaul & Customer Library Suite, Administrative Store Moderation Engine & Sales Intelligence Dashboard, Gamification Quests Architecture & Active Scope Engine, Bidirectional Settings Interoperability Suite, and Dart 3.13 Codebase Modernization Release (2026-10-10):**
  - **Professional Social Moderation Suite (`/admin/reports`, `ModerationService.php`):** Unified report reasons across the platform into 7 standardized violation categories (Spam, Harassment, Inappropriate, Copyright, Misinformation, Scam, Other). Upgraded `/admin/reports` with 5 real-time KPI metric cards (Total Reports, Pending Review, Quarantined Content, Resolved Cases, Active User Strikes), dynamic category and status filtering, and an executive Moderation Action Modal with 5 distinct workflows: Dismiss/Unfounded with feedback notice, Hide Content temporarily, Delete Content with customizable PTS deduction penalty, Official User Warning/Strike with automated strike counter increment in `user_warnings`, and User Ban & IP Blacklisting in `banned_ips`.
  - **Automated Content Quarantine Engine:** Automatically quarantines and hides flagged content receiving $\ge 3$ active community reports prior to human moderator review.
  - **Immutable Moderation Audit Trail & Warnings Tracking:** Created `moderation_logs` table recording moderator identity, target entity, action taken, and notes; created `user_warnings` table tracking official strikes, strike counts, points deductions, and admin notices per user.
  - **Bidirectional Feedback Notifications:** Automatically notifies reporters upon report resolution to build community trust and dispatches official warnings/penalties to rule-breaking members.
  - **True Threaded Comments (Nested Replies) Engine (`CommentController.php`, `ForumComment.php`):** Upgraded comments architecture to support multi-level nested replies through `parent_id` foreign key on `forum_comments` table with eager-loaded `replies.user`. Rendered indented visual reply trees in default and sample themes (`post-comment-replies`), contextual "Replying to @user" indicator with 1-click cancel button, automated parent-author reply notifications, and dictionary-driven profanity filter (`moderation_banned_words`).
  - **Store Marketplace Ratings & Reviews Architecture (`ProductReview.php`, `StoreController@review`):** 5-star rating and customer review engine supporting scores 1 to 5, review titles, in-depth text, and single review per member per product. Integrated automated verification against `product_licenses` table conferring the Verified Buyer badge (`is_verified_buyer = true`). Added customer "My Purchases" buyer library (`/store/my-purchases`) with instant license key copy and authenticated downloads.
  - **Product Media Gallery & Live Previews (`ProductMedia.php`):** Product media galleries with multiple screenshots modal lightbox viewer, live demo URL testing, and video preview embeds. Added full support for Arabic characters, spaces, and Unicode slugs in store product titles and URLs.
  - **Administrative Store Moderation & Sales Intelligence:** Modernized administrative store supervision (`/admin/products`), dedicated store reviews moderation dashboard (`/admin/store/reviews`), and store sales & licenses intelligence dashboard (`/admin/store/sales`).
  - **Service Orders Marketplace Peer-to-Peer Overhaul (`/orders`, `/admin/orders`):** Built peer-to-peer non-escrow disclaimer architecture, contract revision workflows (`requestRevision`), project attachments and deliverable uploads with protected downloads up to 25MB, 5-step milestone steppers with deadline tracking, and modernized administrative supervision (`/admin/orders`) with KPI cards, dynamic filters, and Excel-compatible UTF-8 BOM CSV exports.
  - **Administrative Maintenance Resilience Suite (`/admin/maintenance`):** Hardened maintenance suite with active engine query validation (`isTableQueryable()`), diagnostic exception isolation, and zero-data-loss marketplace schema restoration.
  - **Mobile Companion App (`myads_app` v1.8.0+22) Full Parity:** In-app report violation dialogs with 7 categories, threaded nested comments rendering and inline reply composer, bidirectional settings interoperability, dual-schema quests API, and 100% test pass rate across all automated suites.
- **v4.6.3 Official Release — Clips 2.0 Short Video REST & Reels Engine, Directory 2.0 Community Upvoting & SVG Embed Badges Platform, Referral & Affiliate Growth Engine with 30-Day Cookie Tracking, Two-Sided Welcome Points Architecture, and Video Hub Cinema Player Engine (2026-10-19):**
  - **Short Video Clips 2.0 & Mobile REST API Suite (`routes/api.php`, `ClipsController.php`, `StatusResource.php`, `ClipsApiTest.php`):** Rebuilt vertical video clips engine with multi-mode discovery tabs (`latest`, engagement-ranked `trending`, and creator `following`). Added deep-link prioritization via dedicated route `GET /clips/{status}` and API endpoint `GET /api/clips/{status}`. Engineered automated continuous playback view tracking (`POST /api/clips/view` at $\ge 2.5\text{s}$) with session and cache-based anti-inflation protection. Exposed calculated `views_count` on `StatusResource` across shorts and video feeds. Verified 100% test pass rate across `ClipsTest` and `ClipsApiTest`.
  - **Referral & Affiliate Growth Engine (`CaptureReferral.php`, `bootstrap/app.php`, `AuthController.php`, `GamificationService.php`):** Implemented global `CaptureReferral` middleware in web pipeline capturing `?ref=` parameters across any URL with 30-day encrypted cookie and session persistence. Added multi-format referrer resolution (username, Public UID, numeric ID) with strict self-referral and duplicate prevention. Engineered two-sided registration incentive awarding +10 PTS to the new referee and +10 PTS to the referrer. Created 4 tiered referral milestone badges (`referral_scout`, `referral_specialist`, `referral_master`, `referral_legend`) with automated progress increments and reward points.
  - **Web Directory 2.0 & Community Upvoting Platform (`DirectoryController.php`, `DirectoryPresenter.php`, `DirectoryUpvote.php`):** Rebuilt directory architecture with atomic community upvoting (`POST /directory/{id}/upvote`), dynamic SVG shields badges (`GET /directory/{id}/badge`) for external site embeds, automated domain claim verification (`POST /directory/{id}/claim`) checking `<meta name="myads-verification">`, faceted business model filters (`free`, `freemium`, `paid`, `open_source`), and Schema.org JSON-LD structured data.
- **v4.6.4 Groundwork Initialization (2026-10-22):** Initialized release cycle for MYADS v4.6.4. Bumped canonical version constant (`SystemVersion::CURRENT`), synchronized theme manifests (`theme.json`), system documentation (`README.md`, `README_AR.md`, `Agents.md`, `SECURITY.md`, `API_DOCS.md`, `API_DOCS_AR.md`, `MOBILE_APP_GUIDE.md`), companion app references (`myads_app/README.md`), fallback strings, patched `follow-redirects` (PR #141 to `1.16.1`) and `vite` (to `8.3.5` resolving 5 Dependabot security advisories #92-#96 with clean audit), and modernized the Sitemap XSL stylesheet (`sitemap.xsl`) with automated version synchronization and test coverage.
- **v4.7.0 Official Release — Zero-Trust Security Hardening, AI Support Deflection Engine, Webhook Replay Attack Protection v2, Strict Nonce-Based CSP, Cloudflare Turnstile Bot Defense, Limitless & Secure Plugin Architecture Overhaul, Directory Categories & Taxonomy Engine, Interactive Community Polls & Dual DocumentRoot Architecture Release (2026-11-10):**
  - **Limitless & Secure Plugin Architecture Overhaul (`PluginServiceProvider`, `Hooks`, `PluginManager`, `PLUGIN_GUIDE.md`):** Complete modernization and opening of the platform's extension subsystem:
    - **Global Hooks & Filters Engine (`Hooks.php`, `helpers.php`):** First-class global helper functions (`add_action`, `do_action`, `add_filter`, `apply_filters`, `has_action`, `has_filter`, `remove_action`, `remove_filter`) and custom Blade directives (`@action`, `@filter`) universally available across the Laravel application lifecycle.
    - **Zero-Configuration PSR-4 Autoloading:** Automatically maps `MyAds\Plugins\<StudlySlug>\` and `Plugins\<StudlySlug>\` to `plugins/<slug>/src/` (or custom mappings in `plugin.json`), eliminating boilerplate autoloaders. Also auto-requires plugin `helpers.php` globally.
    - **Dynamic View Overrides Architecture:** Allows plugins to override any template across the platform without altering core files (`views/overrides/theme/`, `views/overrides/admin/`, `views/overrides/`) with instant, zero-risk fallback when deactivated.
    - **Pre-Activation PHP Syntax Validation & Safe Mode:** Static PHP code parsing via `token_get_all(TOKEN_PARSE)` in `PluginManager::validatePluginSyntax()` preventing White Screen of Death (WSOD) compile errors before activation, combined with runtime Safe-Mode crash quarantine.
    - **Strategic Lifecycle Hooks:** Automatic hook triggers on `Status::booted()` (`post_created`, `post_updated`, `post_deleted`, `status_created`), `User::booted()` (`user_registered`, `after_user_register`, `user_updated`, `user_deleted`), Laravel Auth login/logout events (`user_logged_in`, `user_logged_out`), feed cards (`post_card_header`, `post_card_footer`, `post_card_actions`, `post_card_options`), profile hub (`user_profile_header`, `user_profile_navigation_tabs`, `user_profile_content`), and navigation bars (`theme_sidebar_nav_start/end`, `theme_sidebar_menu_start/end`, `admin_head`).
    - **100% Automated Test Coverage:** Validated by `LimitlessPluginSystemTest.php` (4 tests, 17 assertions, 100% pass rate).
  - **Advanced, Secure & Hierarchical Theme Architecture Overhaul (`ThemeServiceProvider`, `ThemeManager`, `theme:create`, `Documents/THEME_GUIDE.md`):** Complete modernization and opening of the platform's theme subsystem:
    - **Hierarchical Parent/Child Theme Inheritance:** Declarative `"parent": "default"` inheritance in `theme.json`, freeing child themes from duplicating 100+ core Blade templates. Multi-tier view resolution in `ThemeServiceProvider`: Priority 1 = Active Child Theme (`themes/{child}/views`), Priority 2 = Parent Theme (`themes/{parent}/views`), Priority 3 = Core Fallback (`themes/default/views`), with plugin view overrides preserving top priority. Multi-tier asset resolution in `theme_asset()` resolving child $\rightarrow$ parent $\rightarrow$ default assets, and automated safe-mode fallback to `default` if the configured active theme directory is corrupted or missing.
    - **Enterprise-Grade Theme Security & Archive Hardening:** `FileUploadSecurityService::validateThemeArchive()` enforcing strict directory traversal defense (`..`), blacklisting forbidden executable file extensions (`.exe`, `.sh`, `.bat`, `.cmd`, `.pif`, `.scr`, `.msi`, `.dll`), and verifying root `theme.json` structure. Pre-activation static PHP syntax parsing in `ThemeManager::validateThemeSyntax()` utilizing `token_get_all(TOKEN_PARSE)` across all theme scripts, preventing White Screen of Death (WSOD) crashes. Multi-layered deletion safeguards prohibiting deletion of `default`, active themes, and parent themes upon which child themes depend.
    - **Instant CLI & Web UI Scaffolding:** New Artisan command `php artisan theme:create <slug> [--name=] [--parent=default] [--author=] [--description=]` scaffolding complete theme directory, `theme.json`, starter CSS/JS assets, and sample partial overrides. Interactive Admin Web UI modal `#createThemeModal` allowing administrators to scaffold starter child themes with a single click directly from `/admin/themes`.
    - **Administrative Hub Modernization & Live Responsive Preview:** Added "Upload Theme" modal (`#uploadThemeModal`) with ZIP file selection, CSRF protection, and real-time validation via `POST /admin/themes/upload`. Built Live Theme Responsive Preview mode (`#themePreviewModal`) featuring interactive device viewport toggles (Desktop 100%, Tablet 768px, Mobile 375px), live page switcher dropdown (Landing `/`, Portal `/portal`, Forum `/forum`, Video `/video`, Store `/store`, Directory `/directory`), 1-click reload button, and external tab preview without activating the theme. Implemented `ThemePreviewMiddleware` and dynamic preview resolution in `ThemeServiceProvider::applyTheme()` supporting query params and 120-minute preview cookies without guest micro-cache collisions (`GuestPageCacheMiddleware`), and updated `GET /` to render the preview theme's welcome view for authenticated administrators instead of redirecting. Displayed parent/child inheritance badges (`Inherits from: {parent}`) and template counter tokens on theme cards. Connected theme deletion to `#extensionDeleteModal` via `POST /admin/themes/delete`.
    - **100% Automated Test Coverage:** Validated by `AdvancedThemeSystemTest.php` (9 tests, 54 assertions, 100% pass rate).
  - **Zero-Trust Security & Phase 1 Evolution:** Dual DocumentRoot path resolution across `public/index.php` and root `index.php`, Webhook Replay Attack Protection v2 (`X-MYADS-Timestamp`, `X-MYADS-Signature: t={ts},v1={hash}`, constant-time `verifySignature`), strict Nonce-based Content-Security-Policy with `csp_nonce()`, bilingual AI Support Deflection Engine (`SupportDeflectionService`), and Cloudflare Turnstile CAPTCHA-free human verification with 100% test pass rate in `V470RoadmapHardeningTest.php`.
  - **Directory Categories & Taxonomy Engine (`/admin/directory/categories`):** Unicode SEO slugs, nestable drag-and-drop tree hierarchy, atomic status toggling, safe re-assignment category deletion, and responsive `@.superdesign` interface.
  - **Interactive Community Polls Post Type (`/portal`, `TYPE_POLL = 15`):** Feed-level interactive polls with multi-option voting, real-time recalculation, expiration limits, and retention-focused portal posting flow.
  - **Enterprise Mobile Push Notification Engine & Notifications Overhaul (`FcmPushService`, `NotificationService`, `Api\NotificationController`, `/admin/settings/mobile`):**
    - Built dual FCM push engine supporting FCM HTTP v1 (OAuth2 JWT signing via `firebase/php-jwt`) and Legacy Server Key fallback.
    - Overhauled `/admin/settings/mobile` with protocol selection, service account JSON upload, device token metrics, and live test push dispatch.
    - Migrated `notifications` schema with `sender_id` and `user_notification_settings` with 6 mobile push toggles (`push_on_comment`, `push_on_reaction`, `push_on_mention`, `push_on_follow`, `push_on_message`, `push_on_system`).
    - Enriched Mobile Notifications API with category filtering (`filter=all|mentions|reactions|comments|system`), rich sender metadata, `target_route`, `time_ago`, categorized unread breakdown, and `DELETE /api/notifications/{id}`.
    - Achieved full companion Flutter app parity (`myads_app` v1.8.8+30) with Riverpod `Notifier`, category chips, swipe-to-dismiss, in-app foreground banner, cold start deep linking, and mobile push toggles.
    - Covered by automated test suites (`MobileNotificationApiTest` and `AdminMobileSettingsTest`).

- **v4.7.1 Official Release — Emergency Platform Security Hardening, Multi-Layered Web Shell & Arbitrary File Upload Defense, Deep Binary Inspection & Polyglot Neutralization, Self-Healing Directory Shields & Directory Traversal Prevention Release (2026-11-16):**
  - **Deep Binary Inspection & Polyglot Neutralization (`FileUploadSecurityService`):**
    - Enhanced `FileUploadSecurityService` with `validateImageUpload()`, `validateMediaUpload()`, and `containsExecutableCode()`.
    - Multi-stage deep inspection scanning uploaded media for embedded server-side executable PHP code signatures (`<?php`, `<?=`, `<? `, UTF-16 encoded `<\x00?\x00p\x00h\x00p`, `<script language="php">`, `__halt_compiler()`, ASP tags `<%`), neutralizing polyglot attacks where PHP payloads are appended to valid image binary headers (`GIF89a`, `\xFF\xD8\xFF`).
    - Enforced cryptographic random filename generation (`[prefix]_[timestamp]_[random16].[safe_ext]`) and server-side MIME deduction via `guessExtension()` against strict extension whitelists (`['jpg', 'jpeg', 'png', 'gif', 'webp']`), completely discarding untrusted user-supplied filenames and extensions (`getClientOriginalExtension()`).
    - Immediate blocking of dangerous extensions (`php`, `phtml`, `phar`, `sh`, `exe`, `bat`, `cgi`, etc.) and double-extension obfuscation techniques (`exploit.php.jpg`).
  - **Universal File Upload Handlers Hardening:**
    - Hardened status images (`/status/upload-image`), rich text editor (`/editor/upload-image`), forum topic media & video thumbnails (`ForumController`), forum attachments (`storeTopicAttachments`), group topic images (`GroupController`), store screenshots (`StoreController`), and feed storage helpers (`StatusPostService`).
  - **Defense-in-Depth Multi-Layered Directory Shields & Self-Healing Engine:**
    - Fortified `upload/.htaccess`, `public/upload/.htaccess`, `storage/.htaccess`, `storage/logs/.htaccess`, and `storage/framework/.htaccess` (tracked in Git via updated `.gitignore`), disabling directory indexing (`Options -Indexes -ExecCGI`), removing script handlers (`RemoveHandler .php .phtml ...`), and turning off PHP engines (`php_flag engine off`).
    - Self-healing runtime hooks in `index.php`, `public/index.php`, and `AppServiceProvider` automatically regenerate missing `.htaccess` files upon any request.
    - Extended pre-boot pattern shields in `index.php`, `public/index.php`, and `BlockSensitivePaths` middleware, immediately aborting with HTTP 403 Access Denied for any direct requests attempting to reach `/storage/logs/*`, `/storage/framework/*`, or any `.php` files inside `/upload/*` before the Laravel router or framework boots.
  - **100% Automated Test Coverage:** Validated by `V471SecurityHardeningTest.php` (9 tests, 31 assertions, 100% pass rate).

- **v4.7.2 Official Release — Core Path-Containment, Anti-Deletion, Anti-Disclosure, Language Traversal & Complete Upload Parity Security Release (2026-11-25):**
  - Centralized canonical path containment (`resolveSafeExistingFile`, `safeDeleteFile`, `resolveSafeChildDirectory`, `isPathWithinDirectories`, `validateExistingUploadImage`) and ZIP archive verification (`validateZipUpload`) in `FileUploadSecurityService`.
  - Fixed arbitrary file deletion in `StatusPostService::storeGalleryAssets()`, `StatusController::storeGalleryAssets()`, and `ForumController::deleteTopicAttachments()`.
  - Fixed arbitrary local file disclosure in `StoreController::deliverShort()` / `MarketplaceExtensionFeedController::download()`, validated `linkzip` inputs, and fortified `StoreController::uploadZip()`.
  - Eliminated admin `lang/{code}` path-traversal deletion (`base_path("lang/..")`) in `AdminController::deleteLanguage()` and language term handlers.
  - Hardened remaining upload handlers (`BannerImageUploadService` removing SVG, `ProfileController`, `CommentController`, `GroupMembershipService`, `AdminController::storeNews`, `MessageController`, `OrderRequestController`, `AdminMediaController`), added `.phtml`/script blocking across `BlockSensitivePaths`, `index.php`, `public/index.php`, and `nginx-security.conf`, and prevented automatic `storage/installed` removal when `.env` is missing on already-installed sites (`InstallerGuard` fail-closed).

- **v4.7.3 In Progress — Extensible Billing Gateway Plugin Architecture & Dependency Security Updates (2026-12-31):**
  - Added dynamic billing gateway registration and admin hooks across `SubscriptionGatewaySettings`, `BillingGatewayRegistry`, `AdminBillingController`, `BillingOrder`, `BillingTransaction`, and `admin_themes/default/views/admin/billing/gateways.blade.php`.
  - Merged `laravel/framework` update (PR #151) and bumped `vite` to `^8.4.5` (Dependabot alert #119).
  - Applied PR #152 bumping `axios` from `1.20.0` to `1.22.0` in `package.json` and `package-lock.json`, resolving Dependabot alerts #120 (`GHSA-6746-99mh-37fc`, High) and #121 (`GHSA-26pv-57r2-4g6r`, Moderate) with `npm audit` reporting `0 vulnerabilities` and `npm run build` passing.

---

*Last updated: 2026-12-31 — MYADS v4.7.3*



