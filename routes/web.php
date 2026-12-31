<?php

use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\DirectoryController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\AdsController;
use App\Http\Controllers\AdsServingController;
use App\Http\Controllers\CustomAdsController;
use App\Http\Controllers\CustomAdsServingController;
use App\Http\Controllers\SmartAdsController;
use App\Http\Controllers\VisitController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminGroupController;
use App\Http\Controllers\AdminSeoController;
use App\Http\Controllers\AdminPageController;
use App\Http\Controllers\AdminBillingController;
use App\Http\Controllers\ReactionController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\MentionController;
use App\Http\Controllers\AdminAdminsController;
use App\Http\Controllers\AdminCommunityFeedController;
use App\Http\Controllers\AdminSecurityController;
use App\Http\Controllers\AdminStatusPromotionController;
use App\Http\Controllers\AdminCustomAdsController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\SeoPublicController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\OrderRequestController;
use App\Http\Controllers\OrderOfferController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminCommentController;
use App\Http\Controllers\AdminReactionController;
use App\Http\Controllers\StatusPromotionController;
use App\Http\Controllers\AdminMailSettingsController;
use App\Http\Controllers\SavedStatusController;
use App\Http\Controllers\Auth\TwoFactorController;
use App\Http\Middleware\AdminMiddleware;

Route::post('/reaction/toggle', [ReactionController::class, 'toggle'])->name('reaction.toggle')->middleware('auth');
Route::post('/status/save-toggle', [SavedStatusController::class, 'toggle'])->name('status.save_toggle')->middleware('auth');
Route::get('/saved', [SavedStatusController::class, 'index'])->name('bookmarks.index')->middleware('auth');
Route::post('/comment/load', [CommentController::class, 'load'])->name('comment.load');
Route::post('/comment/store', [CommentController::class, 'store'])->name('comment.store')->middleware('auth');
Route::post('/comment/delete', [CommentController::class, 'destroy'])->name('comment.delete')->middleware('auth');

// SECURITY: Rate-limit file uploads and posting to prevent DoS and disk-filling attacks
Route::middleware(['auth', 'throttle:20,1'])->group(function () {
    Route::post('/status/create', [App\Http\Controllers\StatusController::class, 'create'])->name('status.create');
    Route::post('/status/upload-image', [App\Http\Controllers\StatusController::class, 'uploadImage'])->name('status.upload_image');
    Route::post('/status/link-preview', [App\Http\Controllers\StatusController::class, 'linkPreview'])->name('status.link_preview');
    Route::post('/status/gallery/add-images/{topicId}', [App\Http\Controllers\StatusController::class, 'addGalleryImages'])->name('status.gallery.add_images');
    Route::post('/editor/upload-image', [App\Http\Controllers\StatusController::class, 'editorUploadImage'])->name('editor.upload_image');
});

Route::get('/statuses/{status}/edit', [App\Http\Controllers\StatusController::class, 'edit'])->name('status.edit')->middleware('auth');
Route::post('/statuses/{status}/update', [App\Http\Controllers\StatusController::class, 'update'])->name('status.update')->middleware('auth');
Route::delete('/statuses/{status}', [App\Http\Controllers\StatusController::class, 'destroy'])->name('status.destroy')->middleware('auth');
Route::post('/statuses/{status}/pin', [App\Http\Controllers\StatusController::class, 'togglePin'])->name('status.pin')->middleware('auth');
Route::post('/polls/{poll}/vote', [App\Http\Controllers\PollController::class, 'vote'])->name('polls.vote')->middleware('auth');
Route::post('/status/gallery/delete-image/{attachmentId}', [App\Http\Controllers\StatusController::class, 'deleteGalleryImage'])->name('status.gallery.delete_image')->middleware('auth');
Route::post('/status/gallery/clear/{topicId}', [App\Http\Controllers\StatusController::class, 'clearGallery'])->name('status.gallery.clear')->middleware('auth');
Route::post('/status/gallery/reorder/{topicId}', [App\Http\Controllers\StatusController::class, 'reorderGalleryImages'])->name('status.gallery.reorder')->middleware('auth');

// SECURITY: Rate-limit live search to prevent DoS
Route::get('/search/live', [App\Http\Controllers\SearchLiveController::class, 'search'])->name('search.live')->middleware('throttle:40,1');
Route::get('/mentions/users', [MentionController::class, 'users'])->name('mentions.users')->middleware('auth');
Route::get('/tags/suggest', [TagController::class, 'suggest'])->name('tags.suggest');
Route::get('/robots.txt', [SeoPublicController::class, 'robots'])->name('robots.txt');

// Auth Routes
Route::get('/captcha', [App\Http\Controllers\CaptchaController::class, 'generate'])->name('captcha.generate');
Route::middleware('guest')->group(function () {
    Route::get('/login/{provider}', [App\Http\Controllers\SocialAuthController::class, 'redirect'])->name('social.redirect');
    Route::get('/login/{provider}/callback', [App\Http\Controllers\SocialAuthController::class, 'callback'])->name('social.callback');
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware('throttle:5,1');
    Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post')->middleware('throttle:3,1');

    // Password Reset Routes
    Route::get('password/reset', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('password/email', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email')->middleware('throttle:3,1');
    Route::get('password/reset/{token}', [App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('password/reset', [App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])->name('password.update')->middleware('throttle:5,1');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 2FA Routes
Route::get('/two-factor-challenge', [TwoFactorController::class, 'showChallenge'])->name('two-factor.challenge');
Route::post('/two-factor-challenge', [TwoFactorController::class, 'verify']);
Route::post('/two-factor-challenge/resend', [TwoFactorController::class, 'resend'])->name('two-factor.resend');

// 2FA Management
Route::post('/settings/2fa/enable', [ProfileController::class, 'enableTwoFactor'])->name('profile.2fa.enable')->middleware('auth');
Route::post('/settings/2fa/disable', [ProfileController::class, 'disableTwoFactor'])->name('profile.2fa.disable')->middleware('auth');

// Dynamic Pages
Route::get('/page/{slug}', [App\Http\Controllers\PageController::class, 'show'])->name('page.show');

// Legal Pages
Route::get('/privacy', [App\Http\Controllers\PageController::class, 'privacy'])->name('privacy');
Route::get('/terms', [App\Http\Controllers\PageController::class, 'terms'])->name('terms');
Route::get('/refund', [App\Http\Controllers\PageController::class, 'refund'])->name('refund');

// Help & Documentation Center
Route::prefix('help')->name('help.')->group(function () {
    Route::get('/', [App\Http\Controllers\HelpController::class, 'index'])->name('index');
    Route::get('/search', [App\Http\Controllers\HelpController::class, 'search'])->name('search');
    Route::post('/vote', [App\Http\Controllers\HelpController::class, 'vote'])->name('vote')->middleware('throttle:60,1');
    Route::get('/{category}', [App\Http\Controllers\HelpController::class, 'category'])->name('category');
    Route::get('/{category}/{article}', [App\Http\Controllers\HelpController::class, 'article'])->name('article');
});

// Support Forum (/support)
Route::prefix('support')->name('support.')->group(function () {
    Route::get('/', [App\Http\Controllers\SupportForumController::class, 'index'])->name('index');
    Route::get('/category/{slug}', [App\Http\Controllers\SupportForumController::class, 'category'])->name('category');
    Route::get('/ask', [App\Http\Controllers\SupportForumController::class, 'create'])->name('create')->middleware('auth');
    Route::post('/ask', [App\Http\Controllers\SupportForumController::class, 'store'])->name('store')->middleware('auth');
    Route::get('/topic/{id}/{slug?}', [App\Http\Controllers\SupportForumController::class, 'show'])->name('topic');
    Route::post('/topic/{id}/reply', [App\Http\Controllers\SupportForumController::class, 'reply'])->name('reply')->middleware('auth');
    Route::post('/topic/{topicId}/reply/{replyId}/solution', [App\Http\Controllers\SupportForumController::class, 'markSolution'])->name('mark_solution')->middleware('auth');
    Route::post('/deflect', [App\Http\Controllers\SupportForumController::class, 'deflect'])->name('deflect');
});

// Support Tickets (/tickets)
Route::prefix('tickets')->name('tickets.')->middleware('auth')->group(function () {
    Route::get('/', [App\Http\Controllers\SupportTicketController::class, 'index'])->name('index');
    Route::get('/create', [App\Http\Controllers\SupportTicketController::class, 'create'])->name('create');
    Route::post('/', [App\Http\Controllers\SupportTicketController::class, 'store'])->name('store');
    Route::post('/deflect', [App\Http\Controllers\SupportTicketController::class, 'deflect'])->name('deflect');
    Route::get('/{ticketNumber}', [App\Http\Controllers\SupportTicketController::class, 'show'])->name('show');
    Route::post('/{ticketNumber}/reply', [App\Http\Controllers\SupportTicketController::class, 'reply'])->name('reply');
    Route::post('/{ticketNumber}/close', [App\Http\Controllers\SupportTicketController::class, 'close'])->name('close');
});

Route::get('/', function () {
    // Redirect to installer if DB tables are missing (e.g. fresh install with stale installed marker)
    try {
        if (!\Illuminate\Support\Facades\Schema::hasTable('users')) {
            return redirect('/install');
        }
    } catch (\Exception $e) {
        return redirect('/install');
    }

    $isPreviewing = request()->has('preview_theme') || request()->has('theme_preview') || request()->has('preview') || request()->cookie('preview_theme');

    if (auth()->check() && !$isPreviewing) {
        return redirect()->route('portal.index');
    }

    app(\App\Services\SeoManager::class)->setContext([
        'scope_key' => 'home',
        'resource_title' => __('messages.seo_home_title'),
        'description' => __('messages.seo_home_description'),
        'breadcrumbs' => [
            ['name' => __('messages.home'), 'url' => url('/')],
        ],
    ]);

    return view('theme::welcome');
})->name('index');

Route::get('/home', [HomeController::class, 'index'])->name('dashboard')->middleware('auth');
Route::post('/home', [HomeController::class, 'convertPoints'])->name('dashboard.convert')->middleware('auth');
Route::post('/home/pts/transfer', [HomeController::class, 'transferPts'])->name('dashboard.pts.transfer')->middleware('auth');
Route::post('/home/pts/voucher/generate', [HomeController::class, 'generateVoucher'])->name('dashboard.pts.voucher.generate')->middleware('auth');
Route::post('/home/pts/voucher/claim', [HomeController::class, 'claimVoucher'])->name('dashboard.pts.voucher.claim')->middleware('auth');
Route::get('/quests', [App\Http\Controllers\QuestController::class, 'index'])->name('quests.index')->middleware('auth');
Route::get('/plans', [BillingController::class, 'plans'])->name('billing.plans');

// Portal Routes
Route::get('/portal', [PortalController::class, 'index'])->name('portal.index');
Route::get('/share', [PortalController::class, 'share'])->name('portal.share')->middleware(['auth', 'throttle:15,1']);

// Video Hub Routes
Route::get('/video', [App\Http\Controllers\VideoHubController::class, 'index'])->name('video.index');
Route::get('/video/watch/{id}', [App\Http\Controllers\VideoHubController::class, 'watch'])->name('video.watch');
Route::get('/video/{id}', [App\Http\Controllers\VideoHubController::class, 'watch'])->whereNumber('id');
Route::get('/video/{filter}', [App\Http\Controllers\VideoHubController::class, 'index'])->name('video.filter');

// Clips Routes
Route::get('/clips', [App\Http\Controllers\ClipsController::class, 'index'])->name('clips.index');
Route::get('/clips/saved', [App\Http\Controllers\ClipsController::class, 'saved'])->name('clips.saved')->middleware('auth');
Route::post('/clips/save/toggle', [App\Http\Controllers\ClipsController::class, 'toggleSave'])->name('clips.save.toggle')->middleware('auth');
Route::post('/clips/view', [App\Http\Controllers\ClipsController::class, 'recordView'])->name('clips.view');
Route::get('/clips/{status}', [App\Http\Controllers\ClipsController::class, 'show'])->name('clips.show')->whereNumber('status');

// Developer Platform
Route::prefix('developer')->group(function () {
    Route::get('/', [App\Http\Controllers\DeveloperPlatformController::class, 'index'])->name('developer.index');
    Route::get('/guides', [App\Http\Controllers\DeveloperPlatformController::class, 'guides'])->name('developer.guides');
    Route::get('/playground', [App\Http\Controllers\DeveloperPlatformController::class, 'playground'])->name('developer.playground');
    Route::get('/openapi.json', [App\Http\Controllers\DeveloperPlatformController::class, 'openapi'])->name('developer.openapi');

    // Public App Directory
    Route::get('/directory', [App\Http\Controllers\DeveloperDirectoryController::class, 'index'])->name('developer.directory.index');
    Route::get('/directory/{app}', [App\Http\Controllers\DeveloperDirectoryController::class, 'show'])->name('developer.directory.show')->whereNumber('app');

    // Personal Access Tokens (PAT)
    Route::get('/tokens', [App\Http\Controllers\DeveloperTokenController::class, 'index'])->name('developer.tokens.index');
    Route::post('/tokens', [App\Http\Controllers\DeveloperTokenController::class, 'store'])->name('developer.tokens.store');
    Route::delete('/tokens/{token}', [App\Http\Controllers\DeveloperTokenController::class, 'destroy'])->name('developer.tokens.destroy')->whereNumber('token');

    // App Management
    Route::get('/apps', [App\Http\Controllers\DeveloperPlatformController::class, 'apps'])->name('developer.apps.index');
    Route::get('/apps/create', [App\Http\Controllers\DeveloperPlatformController::class, 'create'])->name('developer.apps.create');
    Route::post('/apps', [App\Http\Controllers\DeveloperPlatformController::class, 'store'])->name('developer.apps.store');
    Route::get('/apps/{app}', [App\Http\Controllers\DeveloperPlatformController::class, 'show'])->name('developer.apps.show')->whereNumber('app');
    Route::put('/apps/{app}', [App\Http\Controllers\DeveloperPlatformController::class, 'update'])->name('developer.apps.update')->whereNumber('app');
    Route::post('/apps/{app}/rotate-secret', [App\Http\Controllers\DeveloperPlatformController::class, 'rotateSecret'])->name('developer.apps.rotate_secret')->whereNumber('app');
    Route::post('/apps/{app}/submit', [App\Http\Controllers\DeveloperPlatformController::class, 'submit'])->name('developer.apps.submit')->whereNumber('app');
    Route::delete('/apps/{app}', [App\Http\Controllers\DeveloperPlatformController::class, 'destroy'])->name('developer.apps.destroy')->whereNumber('app');

    // App Telemetry Analytics & Live Logs
    Route::get('/apps/{app}/analytics', [App\Http\Controllers\DeveloperPlatformController::class, 'analytics'])->name('developer.apps.analytics')->whereNumber('app');
    Route::get('/apps/{app}/logs', [App\Http\Controllers\DeveloperPlatformController::class, 'logs'])->name('developer.apps.logs')->whereNumber('app');

    // App Webhooks
    Route::get('/apps/{app}/webhooks', [App\Http\Controllers\DeveloperWebhookController::class, 'index'])->name('developer.apps.webhooks.index')->whereNumber('app');
    Route::post('/apps/{app}/webhooks', [App\Http\Controllers\DeveloperWebhookController::class, 'store'])->name('developer.apps.webhooks.store')->whereNumber('app');
    Route::put('/apps/{app}/webhooks/{webhook}', [App\Http\Controllers\DeveloperWebhookController::class, 'update'])->name('developer.apps.webhooks.update')->whereNumber('app')->whereNumber('webhook');
    Route::delete('/apps/{app}/webhooks/{webhook}', [App\Http\Controllers\DeveloperWebhookController::class, 'destroy'])->name('developer.apps.webhooks.destroy')->whereNumber('app')->whereNumber('webhook');
    Route::post('/apps/{app}/webhooks/{webhook}/test', [App\Http\Controllers\DeveloperWebhookController::class, 'test'])->name('developer.apps.webhooks.test')->whereNumber('app')->whereNumber('webhook');
    Route::post('/apps/{app}/webhooks/deliveries/{delivery}/resend', [App\Http\Controllers\DeveloperWebhookController::class, 'resend'])->name('developer.apps.webhooks.resend')->whereNumber('app')->whereNumber('delivery');
});

// OAuth 2.0 (RFC 6749, RFC 7636 PKCE, RFC 7009 Revocation)
Route::get('/oauth/authorize', [App\Http\Controllers\OAuthController::class, 'authorizeRequest'])->name('oauth.authorize');
Route::post('/oauth/authorize', [App\Http\Controllers\OAuthController::class, 'authorizeResponse'])->name('oauth.authorize.post');
Route::post('/oauth/token', [App\Http\Controllers\OAuthController::class, 'token'])->name('oauth.token');
Route::post('/oauth/revoke', [App\Http\Controllers\OAuthController::class, 'revoke'])->name('oauth.revoke');

// Developer Embed Widgets (Scripts & Rendered Frames)
Route::get('/embed/developer/{app}/follow.js', [App\Http\Controllers\DeveloperWidgetController::class, 'follow'])->name('developer.widget.follow')->whereNumber('app');
Route::get('/embed/developer/{app}/profile.js', [App\Http\Controllers\DeveloperWidgetController::class, 'profile'])->name('developer.widget.profile')->whereNumber('app');
Route::get('/embed/developer/{app}/content.js', [App\Http\Controllers\DeveloperWidgetController::class, 'content'])->name('developer.widget.content')->whereNumber('app');
Route::get('/embed/developer/{app}/follow', [App\Http\Controllers\DeveloperWidgetController::class, 'followFrame'])->name('developer.widget.follow.frame')->whereNumber('app');
Route::get('/embed/developer/{app}/profile', [App\Http\Controllers\DeveloperWidgetController::class, 'profileFrame'])->name('developer.widget.profile.frame')->whereNumber('app');
Route::get('/embed/developer/{app}/content', [App\Http\Controllers\DeveloperWidgetController::class, 'contentFrame'])->name('developer.widget.content.frame')->whereNumber('app');
Route::post('/embed/developer/{app}/follow-toggle', [App\Http\Controllers\DeveloperWidgetController::class, 'followToggle'])->name('developer.widget.follow.toggle')->whereNumber('app');
Route::get('/badges', [ProfileController::class, 'allBadges'])->name('badges.all');

// Groups Routes
Route::get('/groups', [GroupController::class, 'index'])->name('groups.index');
Route::middleware(['auth'])->group(function () {
    Route::get('/groups/create', [GroupController::class, 'create'])->name('groups.create');
    Route::post('/groups', [GroupController::class, 'store'])->name('groups.store');
    Route::post('/groups/{group}/join', [GroupController::class, 'join'])->name('groups.join');
    Route::post('/groups/{group}/leave', [GroupController::class, 'leave'])->name('groups.leave');
    Route::post('/groups/{group}/discussions', [GroupController::class, 'storeDiscussion'])->name('groups.discussions.store');
    Route::post('/groups/{group}/members/{membership}/approve', [GroupController::class, 'approveMembership'])->name('groups.members.approve');
    Route::post('/groups/{group}/members/{membership}/reject', [GroupController::class, 'rejectMembership'])->name('groups.members.reject');
    Route::post('/groups/{group}/members/{membership}/ban', [GroupController::class, 'banMember'])->name('groups.members.ban');
    Route::post('/groups/{group}/members/{membership}/unban', [GroupController::class, 'unbanMember'])->name('groups.members.unban');
    Route::post('/groups/{group}/members/{membership}/role', [GroupController::class, 'updateRole'])->name('groups.members.role');
    Route::post('/groups/{group}/members/{membership}/transfer', [GroupController::class, 'transferOwnership'])->name('groups.transfer');
    Route::post('/groups/{group}/posts/{status}/pin', [GroupController::class, 'togglePinPost'])->name('groups.posts.pin');
    Route::delete('/groups/{group}/posts/{status}', [GroupController::class, 'deletePost'])->name('groups.posts.delete');
    Route::get('/groups/{group:slug}/edit', [GroupController::class, 'edit'])->name('groups.edit');
    Route::match(['put', 'patch'], '/groups/{group:slug}', [GroupController::class, 'update'])->name('groups.update');
    Route::delete('/groups/{group:slug}', [GroupController::class, 'destroy'])->name('groups.destroy');
});
Route::get('/groups/{group:slug}', [GroupController::class, 'show'])->name('groups.show');

// Message Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/create', [MessageController::class, 'create'])->name('messages.create');
    Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
    Route::get('/messages/attachment/{id}', [MessageController::class, 'attachment'])->name('messages.attachment');
    Route::get('/messages/updates', [MessageController::class, 'updates'])->name('messages.updates');
    Route::get('/messages/conversations', [MessageController::class, 'conversations'])->name('messages.conversations');
    Route::get('/messages/{id}', [MessageController::class, 'show'])->name('messages.show');
    Route::get('/messages/{id}/history', [MessageController::class, 'history'])->name('messages.history');
    Route::get('/messages/{id}/load', [MessageController::class, 'load'])->name('messages.load');
    Route::post('/messages/{id}/send', [MessageController::class, 'send'])->name('messages.send');
    Route::get('/notification', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notification/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark_all_read');
    Route::get('/notif/{id}', [NotificationController::class, 'show'])->name('notifications.show');
    Route::get('/live/stream', [\App\Http\Controllers\LiveStreamController::class, 'stream'])->name('live.stream');
    Route::get('/settings/billing', [BillingController::class, 'dashboard'])->name('billing.dashboard');
    Route::get('/billing', [BillingController::class, 'dashboard'])->name('billing.index');
    Route::post('/plans/validate-coupon', [BillingController::class, 'validateCoupon'])->name('billing.coupon.validate');
    Route::post('/plans/{plan}/trial', [BillingController::class, 'claimTrial'])->name('billing.trial.claim');
    Route::post('/plans/{plan}/purchase', [BillingController::class, 'purchase'])->name('billing.purchase');
    Route::get('/billing/orders/{order}', [BillingController::class, 'showOrder'])->name('billing.orders.show');
    Route::get('/billing/orders/{order}/receipt', [BillingController::class, 'showReceipt'])->name('billing.orders.receipt.show');
    Route::post('/billing/orders/{order}/receipt', [BillingController::class, 'uploadReceipt'])->name('billing.orders.receipt.update');
    Route::get('/billing/return/{gateway}/{order}', [BillingController::class, 'handleReturn'])->name('billing.return');
    Route::get('/billing/apple-pay/simulate/{order}', [BillingController::class, 'simulateApplePay'])->name('billing.apple_pay.simulate');
});

Route::post('/billing/webhook/{gateway}', [BillingController::class, 'handleWebhook'])->name('billing.webhook');

// Forum Routes
Route::get('/forum', [ForumController::class, 'index'])->name('forum.index');
Route::get('/f{id}', [ForumController::class, 'category'])->whereNumber('id')->name('forum.category');
Route::get('/t{id}', [ForumController::class, 'topic'])->whereNumber('id')->name('forum.topic');
Route::get('/post', [ForumController::class, 'create'])->name('forum.create');
Route::post('/post', [ForumController::class, 'store'])->name('forum.store')->middleware(['auth', 'throttle:15,1']);
Route::get('/editor/{id}', [ForumController::class, 'edit'])->name('forum.edit')->middleware('auth');
Route::post('/editor/{id}', [ForumController::class, 'update'])->name('forum.update')->middleware(['auth', 'throttle:15,1']);
Route::post('/forum/delete', [ForumController::class, 'destroy'])->name('forum.delete')->middleware(['auth', 'throttle:10,1']);
Route::post('/forum/{topic}/pin', [ForumController::class, 'togglePin'])->name('forum.pin')->middleware('auth');
Route::post('/forum/{topic}/lock', [ForumController::class, 'toggleLock'])->name('forum.lock')->middleware('auth');
Route::get('/forum/attachment/{attachment}', [ForumController::class, 'downloadAttachment'])->name('forum.attachment.download');
Route::post('/forum/report', [AdminController::class, 'storeReport'])->name('forum.report');
Route::post('/forum/comment/{id}/pin', [ForumController::class, 'togglePinComment'])->name('forum.comment.pin')->middleware('auth');
Route::post('/forum/comment/{id}/best-answer', [ForumController::class, 'toggleBestAnswer'])->name('forum.comment.best_answer')->middleware('auth');

// Directory Routes
Route::get('/directory', [DirectoryController::class, 'index'])->name('directory.index');
// SEO Checker
Route::get('/directory/seo-checker', [\App\Http\Controllers\SeoCheckerController::class, 'index'])->name('seo_checker.index');
Route::post('/directory/seo-checker', [\App\Http\Controllers\SeoCheckerController::class, 'analyze'])->name('seo_checker.analyze');

// SEO Slug URLs
Route::get('/directory/item/{slug}', [DirectoryController::class, 'showBySlug'])->name('directory.show.item_slug');
Route::get('/directory/site/{id}-{slug?}', [DirectoryController::class, 'showBySlug'])->name('directory.show.slug');
Route::get('/directory/c/{slug}', [DirectoryController::class, 'categoryBySlug'])->name('directory.category.slug');

Route::get('/directory/{id}', [DirectoryController::class, 'show'])->name('directory.show');
Route::get('/dr{id}', [DirectoryController::class, 'showShort'])->name('directory.show.short');
Route::get('/site-{hash}', [DirectoryController::class, 'redirectShort'])->name('directory.redirect.short');
Route::post('/directory/store', [DirectoryController::class, 'store'])->name('directory.store')->middleware(['auth', 'throttle:10,1']);
Route::get('/directory/{id}/edit', [DirectoryController::class, 'edit'])->name('directory.edit')->middleware('auth');
Route::put('/directory/{id}', [DirectoryController::class, 'update'])->name('directory.update')->middleware('auth');
Route::post('/directory/delete', [DirectoryController::class, 'destroy'])->name('directory.delete')->middleware('auth');
Route::post('/directory/{id}/upvote', [DirectoryController::class, 'upvote'])->name('directory.upvote')->middleware(['auth', 'throttle:30,1']);
Route::get('/directory/{id}/badge', [DirectoryController::class, 'badge'])->name('directory.badge');
Route::get('/directory/badge/{id}.svg', [DirectoryController::class, 'badge'])->name('directory.badge.svg');
Route::post('/directory/{id}/claim', [DirectoryController::class, 'claim'])->name('directory.claim')->middleware('auth');
Route::get('/directory/category/{id}', [DirectoryController::class, 'category'])->name('directory.category');
Route::get('/cat/{id}', [DirectoryController::class, 'category'])->name('directory.category.legacy');
Route::get('/add-site.html', [DirectoryController::class, 'create'])->name('directory.create');
Route::post('/directory/fetch-metadata', [DirectoryController::class, 'fetchMetadata'])->name('directory.fetch_metadata')->middleware('auth');
Route::get('/directory/image/{id}', [DirectoryController::class, 'fetchImage'])->name('directory.image.fetch');


// News Routes
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{id}', [NewsController::class, 'show'])->name('news.show');

// Ads Management Routes
Route::middleware(['auth'])->group(function () {
    // Main Ads Dashboard
    Route::get('/ads', [AdsController::class, 'index'])->name('ads.index');

    // Banners
    Route::get('/ads/banners', [AdsController::class, 'indexBanners'])->name('ads.banners.index');
    Route::get('/ads/banners/create', [AdsController::class, 'createBanner'])->name('ads.banners.create');
    Route::post('/ads/banners', [AdsController::class, 'storeBanner'])->name('ads.banners.store');
    Route::get('/ads/banners/code', [AdsController::class, 'codeBanner'])->name('ads.banners.code');
    Route::get('/ads/banners/{id}/edit', [AdsController::class, 'editBanner'])->name('ads.banners.edit');
    Route::put('/ads/banners/{id}', [AdsController::class, 'updateBanner'])->name('ads.banners.update');
    Route::delete('/ads/banners/{id}', [AdsController::class, 'destroyBanner'])->name('ads.banners.destroy');

    // Links
    Route::get('/ads/links', [AdsController::class, 'indexLinks'])->name('ads.links.index');
    Route::get('/ads/links/create', [AdsController::class, 'createLink'])->name('ads.links.create');
    Route::post('/ads/links', [AdsController::class, 'storeLink'])->name('ads.links.store');
    Route::get('/ads/links/code', [AdsController::class, 'codeLink'])->name('ads.links.code');
    Route::get('/ads/links/{id}/edit', [AdsController::class, 'editLink'])->name('ads.links.edit');
    Route::put('/ads/links/{id}', [AdsController::class, 'updateLink'])->name('ads.links.update');
    Route::delete('/ads/links/{id}', [AdsController::class, 'destroyLink'])->name('ads.links.destroy');

    // Smart Ads
    Route::get('/ads/smart', [SmartAdsController::class, 'index'])->name('ads.smart.index');
    Route::get('/ads/smart/create', [SmartAdsController::class, 'create'])->name('ads.smart.create');
    Route::post('/ads/smart', [SmartAdsController::class, 'store'])->name('ads.smart.store');
    Route::get('/ads/smart/code', [SmartAdsController::class, 'code'])->name('ads.smart.code');
    Route::get('/ads/smart/{id}/edit', [SmartAdsController::class, 'edit'])->name('ads.smart.edit');
    Route::put('/ads/smart/{id}', [SmartAdsController::class, 'update'])->name('ads.smart.update');
    Route::delete('/ads/smart/{id}', [SmartAdsController::class, 'destroy'])->name('ads.smart.destroy');

    // Custom Member-to-Member Ads
    Route::get('/ads/custom', [CustomAdsController::class, 'index'])->name('ads.custom.index');
    Route::get('/ads/custom/marketplace', [CustomAdsController::class, 'marketplace'])->name('ads.custom.marketplace');
    Route::get('/ads/custom/placements/create', [CustomAdsController::class, 'createPlacement'])->name('ads.custom.placements.create');
    Route::post('/ads/custom/placements', [CustomAdsController::class, 'storePlacement'])->name('ads.custom.placements.store');
    Route::get('/ads/custom/placements/{placement}/edit', [CustomAdsController::class, 'editPlacement'])->name('ads.custom.placements.edit');
    Route::put('/ads/custom/placements/{placement}', [CustomAdsController::class, 'updatePlacement'])->name('ads.custom.placements.update');
    Route::get('/ads/custom/placements/{placement}/code', [CustomAdsController::class, 'code'])->name('ads.custom.placements.code');
    Route::get('/ads/custom/placements/{placement}/request', [CustomAdsController::class, 'requestDeal'])->name('ads.custom.placements.request');
    Route::post('/ads/custom/placements/{placement}/request', [CustomAdsController::class, 'storeRequest'])->name('ads.custom.placements.request.store');
    Route::get('/ads/custom/placements/{placement}/invite', [CustomAdsController::class, 'inviteDeal'])->name('ads.custom.placements.invite');
    Route::post('/ads/custom/placements/{placement}/invite', [CustomAdsController::class, 'storeInvite'])->name('ads.custom.placements.invite.store');
    Route::get('/ads/custom/deals/{deal}', [CustomAdsController::class, 'showDeal'])->name('ads.custom.deals.show');
    Route::get('/ads/custom/deals/{deal}/edit', [CustomAdsController::class, 'editDeal'])->name('ads.custom.deals.edit');
    Route::put('/ads/custom/deals/{deal}', [CustomAdsController::class, 'updateDeal'])->name('ads.custom.deals.update');
    Route::post('/ads/custom/deals/{deal}/accept', [CustomAdsController::class, 'accept'])->name('ads.custom.deals.accept');
    Route::post('/ads/custom/deals/{deal}/reject', [CustomAdsController::class, 'reject'])->name('ads.custom.deals.reject');
    Route::post('/ads/custom/deals/{deal}/cancel', [CustomAdsController::class, 'cancel'])->name('ads.custom.deals.cancel');
    Route::post('/ads/custom/deals/{deal}/pause', [CustomAdsController::class, 'pause'])->name('ads.custom.deals.pause');
    Route::post('/ads/custom/deals/{deal}/resume', [CustomAdsController::class, 'resume'])->name('ads.custom.deals.resume');

    // Referrals
    Route::get('/ads/referrals', [AdsController::class, 'referrals'])->name('ads.referrals');

    // Post Promotions
    Route::get('/ads/posts', [StatusPromotionController::class, 'index'])->name('ads.posts.index');
    Route::get('/ads/posts/{status}/promote', [StatusPromotionController::class, 'create'])->name('ads.posts.create');
    Route::post('/ads/posts/{status}/quote', [StatusPromotionController::class, 'quote'])->name('ads.posts.quote');
    Route::post('/ads/posts/{status}/promote', [StatusPromotionController::class, 'store'])->name('ads.posts.store');

    // YouTube Exchange
    Route::prefix('youtube')->name('youtube.')->group(function () {
        Route::get('/advertiser', [App\Http\Controllers\YoutubeAdvertiserController::class, 'index'])->name('advertiser.index');
        Route::post('/advertiser', [App\Http\Controllers\YoutubeAdvertiserController::class, 'store'])->name('advertiser.store');
        Route::post('/advertiser/{video}/pause', [App\Http\Controllers\YoutubeAdvertiserController::class, 'pause'])->name('advertiser.pause');
        Route::post('/advertiser/{video}/resume', [App\Http\Controllers\YoutubeAdvertiserController::class, 'resume'])->name('advertiser.resume');

        Route::get('/exchange', [App\Http\Controllers\YoutubeExchangeController::class, 'index'])->name('exchange.index');
        Route::get('/exchange/watch/{video}', [App\Http\Controllers\YoutubeExchangeController::class, 'watch'])->name('exchange.watch');
        Route::post('/exchange/verify', [App\Http\Controllers\YoutubeExchangeController::class, 'verify'])->name('exchange.verify');
    });

    // Promote
    Route::get('/ads/promote', [AdsController::class, 'promote'])->name('ads.promote');
    Route::post('/ads/promote', [AdsController::class, 'storePromote'])->name('ads.promote.store');
    Route::get('/promote', [AdsController::class, 'promote']); // Alias
    Route::post('/promote', [AdsController::class, 'storePromote']); // Alias
});

// Ads Serving & Tracking (Legacy Compatibility)
Route::get('/bn.php', [AdsServingController::class, 'bannerScript'])->name('ads.script');
Route::get('/link.php', [AdsServingController::class, 'linkScript'])->name('ads.link.script');
Route::get('/smart.php', [AdsServingController::class, 'smartScript'])->name('ads.smart.script');
Route::get('/embed/banner.js', [AdsServingController::class, 'bannerEmbedScript'])->name('ads.embed.banner');
Route::get('/embed/link.js', [AdsServingController::class, 'linkEmbedScript'])->name('ads.embed.link');
Route::get('/embed/smart.js', [AdsServingController::class, 'smartEmbedScript'])->name('ads.embed.smart');
Route::get('/embed/custom.js', [CustomAdsServingController::class, 'embed'])->name('ads.custom.embed');
Route::get('/ads/custom/serve', [CustomAdsServingController::class, 'serve'])->name('ads.custom.serve');
Route::match(['get', 'post'], '/ads/custom/view/{token?}', [CustomAdsServingController::class, 'view'])->name('ads.custom.view');
Route::get('/ads/custom/click/{token}', [CustomAdsServingController::class, 'click'])->name('ads.custom.click');
Route::get('/show.php', [AdsServingController::class, 'redirect'])->name('ads.redirect');
Route::get('/ads/redirect', [AdsServingController::class, 'redirect']); // Alias

// Visits Exchange Routes
Route::redirect('/ads/surf', '/visits/surf');
Route::middleware(['auth'])->group(function () {
    Route::get('/visits', [VisitController::class, 'index'])->name('visits.index');
    Route::get('/visits/create', [VisitController::class, 'create'])->name('visits.create');
    Route::post('/visits', [VisitController::class, 'store'])->name('visits.store');
    Route::get('/visits/{id}/edit', [VisitController::class, 'edit'])->name('visits.edit');
    Route::put('/visits/{id}', [VisitController::class, 'update'])->name('visits.update');
    Route::delete('/visits/{id}', [VisitController::class, 'destroy'])->name('visits.destroy');
    Route::get('/visits/surf', [VisitController::class, 'surf'])->name('visits.surf');
    Route::post('/visits/verify', [VisitController::class, 'verify'])->name('visits.verify');
});

// Order Request Routes
Route::get('/orders', [OrderRequestController::class, 'index'])->name('orders.index');
Route::middleware(['auth'])->group(function () {
    Route::get('/orders/mine', [OrderRequestController::class, 'mine'])->name('orders.mine');
    Route::get('/orders/offers', [OrderRequestController::class, 'offers'])->name('orders.offers');
    Route::get('/orders/create', [OrderRequestController::class, 'create'])->name('orders.create');
    Route::post('/orders', [OrderRequestController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}/edit', [OrderRequestController::class, 'edit'])->name('orders.edit');
    Route::match(['put', 'patch'], '/orders/{order}', [OrderRequestController::class, 'update'])->name('orders.update');
    Route::post('/orders/{order}/offers', [OrderOfferController::class, 'store'])->name('orders.offers.store');
    Route::match(['put', 'patch'], '/orders/offers/{offer}', [OrderOfferController::class, 'update'])->name('orders.offers.update');
    Route::delete('/orders/offers/{offer}', [OrderOfferController::class, 'destroy'])->name('orders.offers.destroy');
    Route::post('/orders/{order}/award', [OrderRequestController::class, 'award'])->name('orders.award');
    Route::post('/orders/{order}/start', [OrderRequestController::class, 'start'])->name('orders.start');
    Route::post('/orders/{order}/deliver', [OrderRequestController::class, 'deliver'])->name('orders.deliver');
    Route::post('/orders/{order}/revision', [OrderRequestController::class, 'revision'])->name('orders.revision');
    Route::post('/orders/{order}/complete', [OrderRequestController::class, 'complete'])->name('orders.complete');
    Route::post('/orders/{order}/cancel', [OrderRequestController::class, 'cancel'])->name('orders.cancel');
    Route::post('/orders/{order}/rate', [OrderRequestController::class, 'rate'])->name('orders.rate');
    Route::post('/orders/{order}/rate-offer', [OrderRequestController::class, 'rate'])->name('orders.rate_offer');
    Route::post('/orders/{order}/select-best', [OrderRequestController::class, 'award'])->name('orders.select_best');
    Route::post('/orders/{order}/close', [OrderRequestController::class, 'close'])->name('orders.close');
    Route::delete('/orders/{order}', [OrderRequestController::class, 'destroy'])->name('orders.destroy');
    Route::get('/orders/{order}/attachment', [OrderRequestController::class, 'downloadAttachment'])->name('orders.attachment.download');
    Route::get('/orders/{order}/deliverable', [OrderRequestController::class, 'downloadDeliverable'])->name('orders.deliverable.download');
});
Route::get('/orders/{order}', [OrderRequestController::class, 'show'])->name('orders.show');

// Store Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/store/my-purchases', [StoreController::class, 'myPurchases'])->name('store.my_purchases');
    Route::get('/store/create', [StoreController::class, 'create'])->name('store.create');
    Route::post('/store/store', [StoreController::class, 'store'])->name('store.store');
    Route::post('/store/delete', [StoreController::class, 'destroy'])->name('store.delete');
    Route::get('/store/{name}/update', [StoreController::class, 'update'])->name('store.update');
    Route::post('/store/{name}/update', [StoreController::class, 'storeUpdate'])->name('store.update.store');
    Route::post('/store/{name}/update-media', [StoreController::class, 'updateMedia'])->name('store.update.media');
    Route::post('/store/{name}/update-price', [StoreController::class, 'updatePrice'])->name('store.update.price');
    Route::post('/store/{name}/update-topic', [StoreController::class, 'updateTopic'])->name('store.update.topic');
    Route::post('/store/{name}/update-details', [StoreController::class, 'updateDetails'])->name('store.update.details');
    Route::get('/store/{name}/downloads', [StoreController::class, 'downloads'])->name('store.downloads');
    Route::get('/store/{name}/updates-management', [StoreController::class, 'updates'])->name('store.updates');
    Route::delete('/store/{name}/updates-management/{file}', [StoreController::class, 'destroyUpdate'])->name('store.updates.destroy');
    Route::post('/store/download/{id}', [StoreController::class, 'download'])->name('store.download');
    Route::post('/store/upload-zip', [StoreController::class, 'uploadZip'])->name('store.upload_zip');
    Route::post('/store/verify-name', [StoreController::class, 'verifyName'])->name('store.verify_name');
    Route::post('/store/categories', [StoreController::class, 'loadCategories'])->name('store.categories');

    // Store Discount Codes
    Route::get('/store/discounts', [StoreController::class, 'discountsIndex'])->name('store.discounts.index');
    Route::get('/store/discounts/create', [StoreController::class, 'discountsCreate'])->name('store.discounts.create');
    Route::post('/store/discounts/store', [StoreController::class, 'discountsStore'])->name('store.discounts.store');
    Route::get('/store/discounts/{id}/edit', [StoreController::class, 'discountsEdit'])->name('store.discounts.edit');
    Route::post('/store/discounts/{id}/update', [StoreController::class, 'discountsUpdate'])->name('store.discounts.update');
    Route::match(['get', 'delete'], '/store/discounts/{id}', [StoreController::class, 'discountsDestroy'])->name('store.discounts.destroy');
    Route::post('/store/discounts/validate', [StoreController::class, 'validateDiscount'])->name('store.discounts.validate');
    Route::post('/store/upload-screenshot', [StoreController::class, 'uploadScreenshot'])->name('store.upload_screenshot');
    Route::post('/store/{id}/reviews', [StoreController::class, 'storeReview'])->name('store.reviews.store');
    Route::delete('/store/reviews/{id}', [StoreController::class, 'destroyReview'])->name('store.reviews.destroy');
    Route::post('/store/{name}/media', [StoreController::class, 'storeMedia'])->name('store.media.store');
    Route::delete('/store/{name}/media/{id}', [StoreController::class, 'destroyMedia'])->name('store.media.destroy');
    Route::post('/store/{id}/purchase', [StoreController::class, 'purchaseProduct'])->name('store.purchase');
});


Route::get('/store', [StoreController::class, 'index'])->name('store.index');
Route::get('/store/{script}/{category}', [StoreController::class, 'index'])->name('store.script_category');
Route::get('/store/{name}', [StoreController::class, 'show'])->name('store.show');
Route::get('/download/{hash}', [StoreController::class, 'downloadByHash'])->name('store.download.hash');
Route::get('/kb', [StoreController::class, 'knowledgebasePortal'])->name('kb.portal');
Route::get('/kb/captcha', [StoreController::class, 'knowledgebaseCaptcha'])->name('kb.captcha');
Route::post('/kb/store', [StoreController::class, 'knowledgebaseStore'])->name('kb.store')->middleware(['auth', 'throttle:10,1']);
Route::post('/kb/approve', [StoreController::class, 'knowledgebaseApprove'])->name('kb.approve')->middleware(['auth', 'throttle:10,1']);
Route::post('/kb/reject', [StoreController::class, 'knowledgebaseReject'])->name('kb.reject')->middleware(['auth', 'throttle:10,1']);
Route::post('/kb/community/publish', [StoreController::class, 'knowledgebasePublishToCommunity'])->name('kb.community.publish')->middleware('auth');
Route::post('/kb/community/delete', [StoreController::class, 'knowledgebaseDeleteCommunityPost'])->name('kb.community.delete')->middleware('auth');
Route::get('/kb/{name}/search', [StoreController::class, 'knowledgebaseSearch'])->name('kb.search')->where('name', '[^/:]+');
Route::post('/kb/{name}/feedback', [StoreController::class, 'knowledgebaseFeedback'])->name('kb.feedback')->where('name', '[^/:]+');
Route::get('/kb/{name}/create', [StoreController::class, 'knowledgebaseCreate'])->name('kb.create')->where('name', '[^/:]+');
Route::get('/kb/{name}/{article}/edit', [StoreController::class, 'knowledgebaseEdit'])->name('kb.edit.clean')->where('name', '[^/:]+')->where('article', '[^/:]+');
Route::get('/kb/{name}/{article}/pending', [StoreController::class, 'knowledgebasePending'])->name('kb.pending.clean')->where('name', '[^/:]+')->where('article', '[^/:]+');
Route::get('/kb/{name}/{article}/history', [StoreController::class, 'knowledgebaseHistory'])->name('kb.history.clean')->where('name', '[^/:]+')->where('article', '[^/:]+');
Route::get('/kb/{name}/{article}', [StoreController::class, 'knowledgebaseShow'])->name('kb.show.clean')->where('name', '[^/:]+')->where('article', '[^/:]+');
Route::get('/kb/{name}:{article}', [StoreController::class, 'knowledgebaseShow'])->name('kb.show')->where('name', '[^/:]+');
Route::get('/edk/{name}:{article}', [StoreController::class, 'knowledgebaseEdit'])->name('kb.edit')->where('name', '[^/:]+');
Route::get('/pgk/{name}:{article}', [StoreController::class, 'knowledgebasePending'])->name('kb.pending')->where('name', '[^/:]+');
Route::get('/hkd/{name}:{article}', [StoreController::class, 'knowledgebaseHistory'])->name('kb.history')->where('name', '[^/:]+');
Route::get('/kb/{name}', [StoreController::class, 'knowledgebaseIndex'])->name('kb.index')->where('name', '[^/]+');



// Profile Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/settings', [ProfileController::class, 'edit'])->name('settings'); // Alias for settings
    Route::get('/history', [ProfileController::class, 'history'])->name('profile.history');
    Route::get('/history/export', [ProfileController::class, 'exportHistoryCsv'])->name('profile.history.export');
    Route::get('/my-activity', [ProfileController::class, 'personalActivity'])->name('profile.personal_activity');
    Route::get('/settings/privacy', [ProfileController::class, 'privacy'])->name('profile.privacy');
    Route::post('/settings/privacy', [ProfileController::class, 'updatePrivacy'])->name('profile.privacy.update');
    Route::get('/settings/badges', [ProfileController::class, 'badges'])->name('profile.badges');
    Route::post('/settings/badges', [ProfileController::class, 'updateBadges'])->name('profile.badges.update');
    Route::get('/settings/verification', [ProfileController::class, 'verification'])->name('profile.verification');
    Route::post('/settings/verification', [ProfileController::class, 'submitVerification'])->name('profile.verification.submit');
    Route::get('/settings/social', [ProfileController::class, 'social'])->name('profile.social');
    Route::post('/settings/social', [ProfileController::class, 'updateSocial'])->name('profile.social.update');
    Route::get('/settings/sessions', [ProfileController::class, 'sessions'])->name('profile.sessions');
    Route::post('/settings/sessions/{id}/revoke', [ProfileController::class, 'revokeSession'])->name('profile.sessions.revoke');
    Route::get('/settings/apps', [ProfileController::class, 'authorizedApps'])->name('profile.apps');
    Route::post('/settings/apps/{authorization}/revoke', [ProfileController::class, 'revokeAuthorizedApp'])->name('profile.apps.revoke');
    Route::get('/settings/notification', [ProfileController::class, 'notificationSettings'])->name('profile.notifications');
    Route::post('/settings/notification', [ProfileController::class, 'updateNotificationSettings'])->name('profile.notifications.update');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/{username}/follow', [ProfileController::class, 'toggleFollow'])->name('profile.follow');
    Route::get('/profile/{identifier}/block', [\App\Http\Controllers\UserBlockController::class, 'create'])->name('profile.block.create');
    Route::post('/profile/{identifier}/block', [\App\Http\Controllers\UserBlockController::class, 'store'])->name('profile.block.store');
    Route::delete('/profile/{identifier}/unblock', [\App\Http\Controllers\UserBlockController::class, 'destroy'])->name('profile.block.destroy');
    Route::get('/settings/blocks', [\App\Http\Controllers\UserBlockController::class, 'index'])->name('profile.blocks');
});

// Legacy Redirects
Route::get('/e{id}', function($id) {
    if(Auth::check() && Auth::id() == $id) {
        return redirect()->route('profile.edit');
    }
    return redirect()->route('profile.show', \App\Models\User::findOrFail($id)->username);
})->where('id', '[0-9]+');

Route::get('/p{id}', function($id) {
    if(Auth::check() && Auth::id() == $id) {
        return redirect()->route('profile.edit');
    }
    return redirect()->route('profile.show', \App\Models\User::findOrFail($id)->username);
})->where('id', '[0-9]+');

Route::get('/uFriends/{id}', function($id) {
    $user = \App\Models\User::findOrFail($id);
    return redirect()->route('profile.followers', $user->username); // Or following, or separate view
})->where('id', '[0-9]+');

Route::get('/uPhotos/{username}', function($username) {
    return redirect()->route('profile.show', ['username' => $username, 'tab' => 'photos']);
});

Route::get('/uBlog/{username}', function($username) {
    return redirect()->route('profile.show', ['username' => $username, 'tab' => 'blog']);
});

Route::get('/ulinks/{username}', function($username) {
    return redirect()->route('profile.show', ['username' => $username, 'tab' => 'links']);
});

Route::get('/uforum/{username}', function($username) {
    $user = \App\Models\User::where('username', $username)->firstOrFail();
    return redirect()->route('forum.index', ['user' => $user->id]);
});

Route::get('/ushop/{username}', function($username) {
    return redirect()->route('store.show', $username);
});

// Public Profile Routes
Route::get('/u/{id}', [ProfileController::class, 'showById'])->where('id', '[0-9]+');
Route::get('/u/{username}', [ProfileController::class, 'show'])->name('profile.show');
Route::get('/profile/{username}', [ProfileController::class, 'show']); // Alias
Route::get('/u/{username}/followers', [ProfileController::class, 'followers'])->name('profile.followers');
Route::get('/u/{username}/following', [ProfileController::class, 'following'])->name('profile.following');
Route::get('/followers/{id}', function($id) {
    $user = \App\Models\User::findOrFail($id);
    return redirect()->route('profile.followers', $user->username);
}); // Legacy redirect
Route::get('/following/{id}', function($id) {
    $user = \App\Models\User::findOrFail($id);
    return redirect()->route('profile.following', $user->username);
}); // Legacy redirect

// Legacy Profile Short Link (e.g. /u/123) - Handled if username is numeric or special case
// But ProfileController@show expects username. 
// If {username} is numeric, we might need to find by ID if not found by username.
// Better to keep showById for ID-based lookups or redirect.
Route::get('/u/id/{id}', [ProfileController::class, 'showById'])->name('profile.short');

Route::get('/ajax/user-popover/{username}', [ProfileController::class, 'popover'])->name('profile.popover');

// Report Routes
Route::get('/report', [App\Http\Controllers\ReportController::class, 'index'])->name('report.index');
Route::post('/report', [App\Http\Controllers\ReportController::class, 'store'])->name('report.store')->middleware('auth');

// Admin Routes
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/confirm-password', [AdminSecurityController::class, 'showConfirmPasswordForm'])->name('admin.confirm-password.form');
    Route::post('/confirm-password', [AdminSecurityController::class, 'confirmPassword'])->name('admin.confirm-password.store');

    Route::middleware(['admin.password.confirm'])->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/marketplace-recommendations', [AdminController::class, 'marketplaceRecommendations'])->name('admin.marketplace_recommendations');
    Route::get('/ajax/dashboard/kpis', [AdminController::class, 'ajaxDashboardKpis'])->name('admin.ajax.kpis');
    Route::get('/ajax/dashboard/reactions', [AdminController::class, 'ajaxDashboardReactions'])->name('admin.ajax.reactions');
    Route::get('/ajax/dashboard/activity', [AdminController::class, 'ajaxDashboardActivity'])->name('admin.ajax.activity');
    Route::get('/ajax/dashboard/ad-charts', [AdminController::class, 'ajaxDashboardAdCharts'])->name('admin.ajax.ad_charts');
    Route::get('/ajax/dashboard/community-charts', [AdminController::class, 'ajaxDashboardCommunityCharts'])->name('admin.ajax.community_charts');
    Route::get('/ajax/dashboard/version-check', [AdminController::class, 'ajaxDashboardVersionCheck'])->name('admin.ajax.version_check');
    Route::get('/ajax/dashboard/site-health', [AdminController::class, 'ajaxDashboardSiteHealth'])->name('admin.ajax.site_health');
    Route::post('/ajax/dashboard/refresh', [AdminController::class, 'ajaxDashboardRefresh'])->name('admin.ajax.refresh');
    Route::get('/settings', [AdminController::class, 'settings'])->name('admin.settings');
    Route::post('/settings', [AdminController::class, 'updateSettings'])->name('admin.settings.update');
    Route::get('/settings/system', [AdminController::class, 'systemSettings'])->name('admin.settings.system');
    Route::post('/settings/system', [AdminController::class, 'updateSystemSettings'])->name('admin.settings.system.update');
    Route::get('/settings/mobile', [AdminController::class, 'mobileSettings'])->name('admin.settings.mobile');
    Route::post('/settings/mobile', [AdminController::class, 'updateMobileSettings'])->name('admin.settings.mobile.update');
    Route::post('/settings/mobile/test-push', [AdminController::class, 'sendTestPushNotification'])->name('admin.settings.mobile.test_push');
    Route::get('/settings/performance', [AdminController::class, 'performanceSettings'])->name('admin.settings.performance');
    Route::post('/settings/performance', [AdminController::class, 'updatePerformanceSettings'])->name('admin.settings.performance.update');
    Route::get('/profile-verification/requests', [App\Http\Controllers\AdminProfileVerificationController::class, 'index'])->name('admin.profile_verification.requests');
    Route::post('/profile-verification/requests/{verificationRequest}/review', [App\Http\Controllers\AdminProfileVerificationController::class, 'review'])->name('admin.profile_verification.review');
    Route::get('/profile-verification/settings', [App\Http\Controllers\AdminProfileVerificationController::class, 'settings'])->name('admin.profile_verification.settings');
    Route::post('/profile-verification/settings', [App\Http\Controllers\AdminProfileVerificationController::class, 'updateSettings'])->name('admin.profile_verification.settings.update');
    Route::get('/profile-verification/terms', [App\Http\Controllers\AdminProfileVerificationController::class, 'terms'])->name('admin.profile_verification.terms');
    Route::post('/profile-verification/terms', [App\Http\Controllers\AdminProfileVerificationController::class, 'updateTerms'])->name('admin.profile_verification.terms.update');
    Route::get('/shared-hosting-guide', [AdminController::class, 'sharedHostingGuide'])->name('admin.shared_hosting_guide');
    Route::get('/site-health', [AdminController::class, 'siteHealth'])->name('admin.site_health');
    Route::get('/system-monitor', [AdminController::class, 'systemMonitor'])->name('admin.system_monitor');
    Route::post('/system-monitor/clear-cache', [AdminController::class, 'clearSystemCache'])->name('admin.system_monitor.clear_cache');
    Route::post('/system-monitor/optimize-table', [AdminController::class, 'optimizeTable'])->name('admin.system_monitor.optimize_table');
    Route::post('/system-monitor/queue/retry-all', [AdminController::class, 'retryFailedJobs'])->name('admin.system_monitor.queue_retry');
    Route::post('/system-monitor/queue/flush', [AdminController::class, 'flushFailedJobs'])->name('admin.system_monitor.queue_flush');
    Route::get('/database-cleanup', [AdminController::class, 'databaseCleanup'])->name('admin.database_cleanup');
    Route::post('/database-cleanup', [AdminController::class, 'databaseCleanupAction'])->name('admin.database_cleanup.action');
    Route::post('/settings/api-key/generate', [AdminController::class, 'generateApiKey'])->name('admin.settings.api_key.generate');
    Route::get('/settings/mail', [AdminMailSettingsController::class, 'index'])->name('admin.settings.mail');
    Route::post('/settings/mail', [AdminMailSettingsController::class, 'update'])->name('admin.settings.mail.update');
    Route::post('/settings/mail/test', [AdminMailSettingsController::class, 'test'])->name('admin.settings.mail.test');
    Route::get('/settings/cookie-notice', [AdminController::class, 'cookieNoticeSettings'])->name('admin.cookie_notice');
    Route::post('/settings/cookie-notice', [AdminController::class, 'updateCookieNoticeSettings'])->name('admin.cookie_notice.update');
    Route::get('/seo', [AdminSeoController::class, 'index'])->name('admin.seo.index');
    Route::get('/seo/settings', [AdminSeoController::class, 'settings'])->name('admin.seo.settings');
    Route::post('/seo/settings', [AdminSeoController::class, 'updateSettings'])->name('admin.seo.settings.update');
    Route::get('/seo/head', [AdminSeoController::class, 'head'])->name('admin.seo.head');
    Route::post('/seo/head', [AdminSeoController::class, 'updateHead'])->name('admin.seo.head.update');
    Route::get('/seo/rules', [AdminSeoController::class, 'rules'])->name('admin.seo.rules');
    Route::post('/seo/rules', [AdminSeoController::class, 'storeRule'])->name('admin.seo.rules.store');
    Route::put('/seo/rules/{rule}', [AdminSeoController::class, 'updateRule'])->name('admin.seo.rules.update');
    Route::delete('/seo/rules/{rule}', [AdminSeoController::class, 'destroyRule'])->name('admin.seo.rules.delete');
    Route::get('/seo/indexing', [AdminSeoController::class, 'indexing'])->name('admin.seo.indexing');
    Route::post('/seo/indexing', [AdminSeoController::class, 'updateIndexing'])->name('admin.seo.indexing.update');
    Route::get('/seo/ads-files', [AdminSeoController::class, 'adsFiles'])->name('admin.seo.ads_files');
    Route::post('/seo/ads-files', [AdminSeoController::class, 'updateAdsFiles'])->name('admin.seo.ads_files.update');
    
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::post('/users/{id}/quick-update', [AdminController::class, 'quickUpdateUser'])->name('admin.users.quick_update');
    Route::get('/users/{id}/details', [AdminController::class, 'quickDetailsUser'])->name('admin.users.details');
    Route::post('/users/{id}/notify', [AdminController::class, 'notifyUser'])->name('admin.users.notify');
    Route::post('/users/{id}/reset-2fa', [AdminController::class, 'resetUserTwoFactor'])->name('admin.users.reset_2fa');
    Route::post('/users/bulk/action', [AdminController::class, 'bulkActionUsers'])->name('admin.users.bulk_action');
    Route::get('/pts-activities', [\App\Http\Controllers\AdminPtsActivityController::class, 'index'])->name('admin.pts_activities');
    Route::get('/users/{id}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit');
    Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::put('/users/{id}/password', [AdminController::class, 'updateUserPassword'])->name('admin.users.password');
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
    Route::delete('/users/bulk/delete', [AdminController::class, 'bulkDeleteUsers'])->name('admin.users.bulk_delete');
    Route::get('/admins', [AdminAdminsController::class, 'index'])->name('admin.admins');
    Route::get('/admins/search-users', [AdminAdminsController::class, 'searchUsers'])->name('admin.admins.search_users');
    Route::post('/admins', [AdminAdminsController::class, 'store'])->name('admin.admins.store');
    Route::put('/admins/{siteAdmin}', [AdminAdminsController::class, 'update'])->name('admin.admins.update');
    Route::patch('/admins/{siteAdmin}/status', [AdminAdminsController::class, 'toggleStatus'])->name('admin.admins.status');
    Route::delete('/admins/{siteAdmin}', [AdminAdminsController::class, 'destroy'])->name('admin.admins.delete');
    
    // Banners
    Route::get('/ads', [AdminController::class, 'adsHub'])->name('admin.ads');
    Route::get('/ads/settings', [AdminController::class, 'adsSettings'])->name('admin.ads.settings');
    Route::post('/ads/settings', [AdminController::class, 'updateAdsSettings'])->name('admin.ads.settings.update');
    Route::get('/ads/custom', [AdminCustomAdsController::class, 'index'])->name('admin.custom_ads.index');
    Route::get('/ads/custom/settings', [AdminCustomAdsController::class, 'settings'])->name('admin.custom_ads.settings');
    Route::post('/ads/custom/settings', [AdminCustomAdsController::class, 'updateSettings'])->name('admin.custom_ads.settings.update');
    Route::post('/ads/custom/deals/{deal}/status', [AdminCustomAdsController::class, 'updateDealStatus'])->name('admin.custom_ads.deals.status');
    Route::post('/ads/custom/placements/{placement}/status', [AdminCustomAdsController::class, 'updatePlacementStatus'])->name('admin.custom_ads.placements.status');
    Route::get('/ads/posts', [AdminStatusPromotionController::class, 'index'])->name('admin.ads.posts.index');
    Route::get('/ads/posts/settings', [AdminStatusPromotionController::class, 'settings'])->name('admin.ads.posts.settings');
    Route::post('/ads/posts/settings', [AdminStatusPromotionController::class, 'updateSettings'])->name('admin.ads.posts.settings.update');
    Route::post('/ads/posts/{promotion}/status', [AdminStatusPromotionController::class, 'updateStatus'])->name('admin.ads.posts.status');
    
    // YouTube
    Route::get('/youtube', [App\Http\Controllers\AdminYoutubeController::class, 'index'])->name('admin.youtube.index');
    Route::get('/youtube/settings', [App\Http\Controllers\AdminYoutubeController::class, 'settings'])->name('admin.youtube.settings');
    Route::post('/youtube/settings', [App\Http\Controllers\AdminYoutubeController::class, 'updateSettings'])->name('admin.youtube.settings.update');
    Route::post('/youtube/{video}/update', [App\Http\Controllers\AdminYoutubeController::class, 'update'])->name('admin.youtube.update');
    Route::delete('/youtube/{video}', [App\Http\Controllers\AdminYoutubeController::class, 'destroy'])->name('admin.youtube.destroy');
    Route::get('/banners', [AdminController::class, 'banners'])->name('admin.banners');
    Route::get('/banners/{id}/edit', [AdminController::class, 'editBanner'])->name('admin.banners.edit');
    Route::post('/banners/{id}', [AdminController::class, 'updateBanner'])->name('admin.banners.update');
    Route::delete('/banners/{id}', [AdminController::class, 'deleteBanner'])->name('admin.banners.delete');
    Route::delete('/banners/bulk/delete', [AdminController::class, 'bulkDeleteBanners'])->name('admin.banners.bulk_delete');
    
    // Stats
    Route::get('/stats', [AdminController::class, 'stats'])->name('admin.stats');

    // Links
    Route::get('/links', [AdminController::class, 'links'])->name('admin.links');
    Route::post('/links/{id}', [AdminController::class, 'updateLink'])->name('admin.links.update');
    Route::delete('/links/{id}', [AdminController::class, 'deleteLink'])->name('admin.links.delete');
    Route::delete('/links/bulk/delete', [AdminController::class, 'bulkDeleteLinks'])->name('admin.links.bulk_delete');

    // Smart Ads
    Route::get('/smart-ads', [AdminController::class, 'smartAds'])->name('admin.smart_ads');
    Route::get('/smart-ads/{id}/edit', [AdminController::class, 'editSmartAd'])->name('admin.smart_ads.edit');
    Route::post('/smart-ads/{id}', [AdminController::class, 'updateSmartAd'])->name('admin.smart_ads.update');
    Route::delete('/smart-ads/{id}', [AdminController::class, 'deleteSmartAd'])->name('admin.smart_ads.delete');
    Route::delete('/smart-ads/bulk/delete', [AdminController::class, 'bulkDeleteSmartAds'])->name('admin.smart_ads.bulk_delete');
    
    // Visits
    Route::get('/visits', [AdminController::class, 'visits'])->name('admin.visits');
    Route::post('/visits/{id}', [AdminController::class, 'updateVisit'])->name('admin.visits.update');
    Route::delete('/visits/{id}', [AdminController::class, 'deleteVisit'])->name('admin.visits.delete');
    Route::delete('/visits/bulk/delete', [AdminController::class, 'bulkDeleteVisits'])->name('admin.visits.bulk_delete');
    
    // Forum Categories
    Route::get('/forum/categories', [AdminController::class, 'forumCategories'])->name('admin.forum_categories');
    Route::post('/forum/categories', [AdminController::class, 'storeForumCategory'])->name('admin.forum_categories.store');
    Route::post('/forum/categories/reorder', [AdminController::class, 'reorderForumCategories'])->name('admin.forum_categories.reorder');
    Route::post('/forum/categories/{id}', [AdminController::class, 'updateForumCategory'])->name('admin.forum_categories.update');
    Route::delete('/forum/categories/{id}', [AdminController::class, 'deleteForumCategory'])->name('admin.forum_categories.delete');
    Route::get('/community/feed/settings', [AdminCommunityFeedController::class, 'settings'])->name('admin.community.feed.settings');
    Route::post('/community/feed/settings', [AdminCommunityFeedController::class, 'updateSettings'])->name('admin.community.feed.settings.update');
    Route::get('/groups', [AdminGroupController::class, 'index'])->name('admin.groups.index');
    Route::post('/groups/{group}/status', [AdminGroupController::class, 'updateStatus'])->name('admin.groups.status');
    Route::post('/groups/{group}/feature', [AdminGroupController::class, 'toggleFeatured'])->name('admin.groups.feature');
    Route::get('/groups/{group}/edit', [AdminGroupController::class, 'edit'])->name('admin.groups.edit');
    Route::match(['put', 'patch'], '/groups/{group}', [AdminGroupController::class, 'update'])->name('admin.groups.update');
    Route::delete('/groups/{group}', [AdminGroupController::class, 'destroy'])->name('admin.groups.destroy');
    Route::post('/groups/{group}/media/clear', [AdminGroupController::class, 'clearMedia'])->name('admin.groups.media.clear');
    Route::get('/groups/{group}/members', [AdminGroupController::class, 'members'])->name('admin.groups.members');
    Route::post('/groups/{group}/members/{membership}/role', [AdminGroupController::class, 'updateMemberRole'])->name('admin.groups.members.role');
    Route::post('/groups/{group}/members/{membership}/ban', [AdminGroupController::class, 'banMember'])->name('admin.groups.members.ban');
    Route::delete('/groups/{group}/members/{membership}', [AdminGroupController::class, 'removeMember'])->name('admin.groups.members.delete');
    Route::get('/groups/settings', [AdminGroupController::class, 'settings'])->name('admin.groups.settings');
    Route::post('/groups/settings', [AdminGroupController::class, 'updateSettings'])->name('admin.groups.settings.update');
    Route::get('/forum/settings', [AdminController::class, 'forumSettings'])->name('admin.forum.settings');
    Route::post('/forum/settings', [AdminController::class, 'updateForumSettings'])->name('admin.forum.settings.update');
    Route::get('/forum/moderators', [AdminController::class, 'forumModerators'])->name('admin.forum.moderators');
    Route::post('/forum/moderators', [AdminController::class, 'storeForumModerator'])->name('admin.forum.moderators.store');
    Route::put('/forum/moderators/{id}', [AdminController::class, 'updateForumModerator'])->name('admin.forum.moderators.update');
    Route::delete('/forum/moderators/{id}', [AdminController::class, 'deleteForumModerator'])->name('admin.forum.moderators.delete');
    
    // Comments Management
    Route::get('/comments', [AdminCommentController::class, 'index'])->name('admin.comments.index');
    Route::delete('/comments/{id}', [AdminCommentController::class, 'destroy'])->name('admin.comments.delete');
    
    // Reactions Management
    Route::get('/reactions', [AdminReactionController::class, 'index'])->name('admin.reactions.index');
    Route::delete('/reactions/{id}', [AdminReactionController::class, 'destroy'])->name('admin.reactions.delete');
    
    // Directory Categories
    Route::get('/directory/categories', [AdminController::class, 'directoryCategories'])->name('admin.directory_categories');
    Route::post('/directory/categories', [AdminController::class, 'storeDirectoryCategory'])->name('admin.directory_categories.store');
    Route::post('/directory/categories/reorder', [AdminController::class, 'reorderDirectoryCategories'])->name('admin.directory_categories.reorder');
    Route::post('/directory/categories/{id}/toggle-status', [AdminController::class, 'toggleDirectoryCategoryStatus'])->name('admin.directory_categories.toggle_status');
    Route::post('/directory/categories/{id}', [AdminController::class, 'updateDirectoryCategory'])->name('admin.directory_categories.update');
    Route::delete('/directory/categories/{id}', [AdminController::class, 'deleteDirectoryCategory'])->name('admin.directory_categories.delete');

    // SEO Checker Settings
    Route::get('/directory/seo-checker/settings', [\App\Http\Controllers\AdminSeoCheckerController::class, 'settings'])->name('admin.seo_checker.settings');
    Route::post('/directory/seo-checker/settings', [\App\Http\Controllers\AdminSeoCheckerController::class, 'updateSettings']);
    
    // Site Ads
    Route::get('/site-ads', [AdminController::class, 'siteAds'])->name('admin.site_ads');
    Route::post('/site-ads', [AdminController::class, 'updateSiteAds'])->name('admin.site_ads.update_all');
    Route::match(['POST', 'PUT', 'PATCH'], '/site-ads/{id}', [AdminController::class, 'updateSiteAd'])->name('admin.site_ads.update');
    Route::get('/site-ads/{id}', fn () => redirect()->route('admin.site_ads'));
    
    // Languages
    Route::get('/languages', [AdminController::class, 'languages'])->name('admin.languages');
    Route::post('/languages', [AdminController::class, 'storeLanguage'])->name('admin.languages.store');
    Route::post('/languages/set-default/{id}', [AdminController::class, 'setDefaultLanguage'])->name('admin.languages.set_default');
    Route::post('/languages/{id}', [AdminController::class, 'updateLanguage'])->name('admin.languages.update');
    Route::delete('/languages/{id}', [AdminController::class, 'deleteLanguage'])->name('admin.languages.delete');
    Route::get('/languages/{id}/terms', [AdminController::class, 'editLanguageTerms'])->name('admin.languages.terms');
    Route::post('/languages/{id}/terms', [AdminController::class, 'updateLanguageTerms'])->name('admin.languages.terms.update');
    Route::get('/languages/{id}/export', [AdminController::class, 'exportLanguage'])->name('admin.languages.export');
    
    // Knowledgebase
    Route::get('/knowledgebase', [AdminController::class, 'knowledgebase'])->name('admin.knowledgebase');
    Route::post('/knowledgebase', [AdminController::class, 'storeKnowledgebase'])->name('admin.knowledgebase.store');
    Route::post('/knowledgebase/{id}', [AdminController::class, 'updateKnowledgebase'])->name('admin.knowledgebase.update');
    Route::delete('/knowledgebase/{id}', [AdminController::class, 'deleteKnowledgebase'])->name('admin.knowledgebase.delete');
    Route::post('/knowledgebase/approve-pending/{id}', [AdminController::class, 'approvePendingKnowledgebase'])->name('admin.knowledgebase.approve_pending');
    Route::post('/knowledgebase/reject-pending/{id}', [AdminController::class, 'rejectPendingKnowledgebase'])->name('admin.knowledgebase.reject_pending');
    Route::get('/knowledgebase/article-preview/{id}', [AdminController::class, 'previewKnowledgebaseArticle'])->name('admin.knowledgebase.preview');
    Route::get('/knowledgebase/diff/{id}', [AdminController::class, 'diffKnowledgebaseArticle'])->name('admin.knowledgebase.diff');

    // KB Categories
    Route::get('/kb/categories', [AdminController::class, 'kbCategories'])->name('admin.kb_categories');
    Route::post('/kb/categories', [AdminController::class, 'storeKbCategory'])->name('admin.kb_categories.store');
    Route::post('/kb/categories/{id}', [AdminController::class, 'updateKbCategory'])->name('admin.kb_categories.update');
    Route::delete('/kb/categories/{id}', [AdminController::class, 'deleteKbCategory'])->name('admin.kb_categories.delete');

    // Script Subcategories (scriptcat)
    Route::get('/store/script-categories', [AdminController::class, 'scriptCategories'])->name('admin.script_categories');
    Route::post('/store/script-categories', [AdminController::class, 'storeScriptCategory'])->name('admin.script_categories.store');
    Route::post('/store/script-categories/{id}', [AdminController::class, 'updateScriptCategory'])->name('admin.script_categories.update');
    Route::delete('/store/script-categories/{id}', [AdminController::class, 'deleteScriptCategory'])->name('admin.script_categories.delete');

    // News
    Route::get('/news', [AdminController::class, 'news'])->name('admin.news');
    Route::post('/news', [AdminController::class, 'storeNews'])->name('admin.news.store');
    Route::post('/news/{id}', [AdminController::class, 'updateNews'])->name('admin.news.update');
    Route::delete('/news/{id}', [AdminController::class, 'deleteNews'])->name('admin.news.delete');

    // Reports
    Route::get('/reports', [AdminController::class, 'reports'])->name('admin.reports');
    Route::post('/reports/{id}/action', [AdminController::class, 'actionReport'])->name('admin.reports.action');
    Route::delete('/reports/{id}', [AdminController::class, 'deleteReport'])->name('admin.reports.delete');

    // Widgets
    Route::get('/widgets', [AdminController::class, 'widgets'])->name('admin.widgets');
    Route::get('/widgets/form', [AdminController::class, 'widgetForm'])->name('admin.widgets.form');
    Route::get('/widgets/{id}/form', [AdminController::class, 'widgetEditForm'])->name('admin.widgets.form.edit');
    Route::post('/widgets/reorder', [AdminController::class, 'reorderWidgets'])->name('admin.widgets.reorder');
    Route::post('/widgets', [AdminController::class, 'storeWidget'])->name('admin.widgets.store');
    Route::post('/widgets/{id}', [AdminController::class, 'updateWidget'])->name('admin.widgets.update');
    Route::delete('/widgets/{id}', [AdminController::class, 'deleteWidget'])->name('admin.widgets.delete');

    // Updates
    Route::get('/about', [App\Http\Controllers\AdminUpdatesController::class, 'about'])->name('admin.about');
    Route::get('/updates', [App\Http\Controllers\AdminUpdatesController::class, 'index'])->name('admin.updates');
    Route::post('/updates', [App\Http\Controllers\AdminUpdatesController::class, 'update'])->name('admin.updates.process');
    Route::post('/updates/check', [App\Http\Controllers\AdminUpdatesController::class, 'checkUpdate'])->name('admin.updates.check');
    Route::post('/updates/{token}/step', [App\Http\Controllers\AdminUpdatesController::class, 'step'])->name('admin.updates.step');
    Route::get('/updates/{token}/status', [App\Http\Controllers\AdminUpdatesController::class, 'status'])->name('admin.updates.status');
    Route::post('/updates/{token}/cancel', [App\Http\Controllers\AdminUpdatesController::class, 'cancel'])->name('admin.updates.cancel');

    // Menus
    Route::get('/menus', [AdminController::class, 'menus'])->name('admin.menus');
    Route::post('/menus', [AdminController::class, 'storeMenu'])->name('admin.menus.store');
    Route::match(['post', 'put'], '/menus/{id}', [AdminController::class, 'updateMenu'])->name('admin.menus.update');
    Route::delete('/menus/{id}', [AdminController::class, 'deleteMenu'])->name('admin.menus.delete');

    // Products
    Route::get('/products', [AdminController::class, 'products'])->name('admin.products');
    Route::delete('/products/delete', [AdminController::class, 'deleteProduct'])->name('admin.products.delete');
    Route::get('/products/{id}/edit', [AdminController::class, 'editProduct'])->name('admin.products.edit');
    Route::post('/products/{id}', [AdminController::class, 'updateProduct'])->name('admin.products.update');
    Route::post('/products/{id}/files/{fileId}', [AdminController::class, 'updateProductFile'])->name('admin.products.files.update');
    Route::delete('/products/{id}/files/{fileId}', [AdminController::class, 'deleteProductFile'])->name('admin.products.files.delete');
    Route::post('/products/{id}/suspend', [AdminController::class, 'suspendProduct'])->name('admin.products.suspend');
    Route::post('/products/{id}/approve', [AdminController::class, 'approveProduct'])->name('admin.products.approve');
    Route::post('/products/{id}/reject', [AdminController::class, 'rejectProduct'])->name('admin.products.reject');

    // Admin Store Sales & Licenses
    Route::get('/store/sales', [AdminController::class, 'storeSales'])->name('admin.store.sales');

    // Admin Store Reviews & Ratings
    Route::get('/store/reviews', [AdminController::class, 'storeReviews'])->name('admin.store.reviews');
    Route::delete('/store/reviews/{id}', [AdminController::class, 'deleteStoreReview'])->name('admin.store.reviews.delete');

    // Admin Store Discount Codes
    Route::get('/store/discounts', [AdminController::class, 'discountsIndex'])->name('admin.store.discounts.index');
    Route::get('/store/discounts/create', [AdminController::class, 'discountsCreate'])->name('admin.store.discounts.create');
    Route::post('/store/discounts/store', [AdminController::class, 'discountsStore'])->name('admin.store.discounts.store');
    Route::get('/store/discounts/{id}/edit', [AdminController::class, 'discountsEdit'])->name('admin.store.discounts.edit');
    Route::post('/store/discounts/{id}/update', [AdminController::class, 'discountsUpdate'])->name('admin.store.discounts.update');
    Route::get('/store/discounts/{id}/delete', [AdminController::class, 'discountsDestroy'])->name('admin.store.discounts.destroy');

    // Plugins
    Route::get('/plugins', [AdminController::class, 'plugins'])->name('admin.plugins');
    Route::get('/plugins/inspector', [AdminController::class, 'pluginsInspector'])->name('admin.plugins.inspector');

    Route::post('/plugins/activate', [AdminController::class, 'activatePlugin'])->name('admin.plugins.activate');
    Route::post('/plugins/deactivate', [AdminController::class, 'deactivatePlugin'])->name('admin.plugins.deactivate');
    Route::post('/plugins/delete', [AdminController::class, 'deletePlugin'])->name('admin.plugins.delete');
    Route::post('/plugins/upload', [AdminController::class, 'uploadPlugin'])->name('admin.plugins.upload');
    Route::post('plugins/upgrade', [AdminController::class, 'upgradePlugin'])->name('admin.plugins.upgrade');
    Route::post('plugins/install-marketplace', [AdminController::class, 'installPluginFromMarketplace'])->name('admin.plugins.install_marketplace');

    Route::get('plugins/thumbnail/{slug}', [AdminController::class, 'pluginThumbnail'])->name('admin.plugins.thumbnail');

    // New Storage & System Settings
    Route::get('/settings/upload', [AdminController::class, 'fileUploadSettings'])->name('admin.settings.upload');
    Route::post('/settings/upload', [AdminController::class, 'updateFileUploadSettings'])->name('admin.settings.upload.update');
    
    Route::get('/settings/amazon-s3', [AdminController::class, 'amazonS3Settings'])->name('admin.settings.amazon_s3');
    Route::post('/settings/amazon-s3', [AdminController::class, 'updateAmazonS3Settings'])->name('admin.settings.amazon_s3.update');
    Route::post('/settings/amazon-s3/test', [AdminController::class, 'testAmazonS3Connection'])->name('admin.settings.amazon_s3.test');
    Route::post('/settings/amazon-s3/upload', [AdminController::class, 'uploadFilesToAmazonS3'])->name('admin.settings.amazon_s3.upload');
    
    Route::get('/settings/ftp', [AdminController::class, 'ftpSettings'])->name('admin.settings.ftp');
    Route::post('/settings/ftp', [AdminController::class, 'updateFtpSettings'])->name('admin.settings.ftp.update');
    Route::post('/settings/ftp/test', [AdminController::class, 'testFtpConnection'])->name('admin.settings.ftp.test');
    Route::post('/settings/ftp/upload', [AdminController::class, 'uploadFilesToFtp'])->name('admin.settings.ftp.upload');
    
    Route::get('/settings/google-cloud', [AdminController::class, 'googleCloudSettings'])->name('admin.settings.google_cloud');
    Route::post('/settings/google-cloud', [AdminController::class, 'updateGoogleCloudSettings'])->name('admin.settings.google_cloud.update');
    Route::post('/settings/google-cloud/test', [AdminController::class, 'testGoogleCloudConnection'])->name('admin.settings.google_cloud.test');
    Route::post('/settings/google-cloud/upload', [AdminController::class, 'uploadFilesToGoogleCloud'])->name('admin.settings.google_cloud.upload');
    
    Route::get('/settings/digitalocean', [AdminController::class, 'digitaloceanSettings'])->name('admin.settings.digitalocean');
    Route::post('/settings/digitalocean', [AdminController::class, 'updateDigitaloceanSettings'])->name('admin.settings.digitalocean.update');
    Route::post('/settings/digitalocean/test', [AdminController::class, 'testDigitaloceanConnection'])->name('admin.settings.digitalocean.test');
    Route::post('/settings/digitalocean/upload', [AdminController::class, 'uploadFilesToDigitalocean'])->name('admin.settings.digitalocean.upload');
    
    Route::get('/settings/ffmpeg', [AdminController::class, 'ffmpegSettings'])->name('admin.settings.ffmpeg');
    Route::post('/settings/ffmpeg', [AdminController::class, 'updateFfmpegSettings'])->name('admin.settings.ffmpeg.update');
    Route::post('/settings/ffmpeg/debug', [AdminController::class, 'debugFfmpeg'])->name('admin.settings.ffmpeg.debug');
    Route::get('plugins/asset/{slug}', [AdminController::class, 'pluginAsset'])->name('admin.plugins.asset');
    Route::get('plugins/details/{slug}', [AdminController::class, 'pluginDetails'])->name('admin.plugins.details');

    // Themes
    Route::get('/themes', [AdminController::class, 'themes'])->name('admin.themes');
    Route::post('/themes/upload', [AdminController::class, 'uploadTheme'])->name('admin.themes.upload');
    Route::post('/themes/delete', [AdminController::class, 'deleteTheme'])->name('admin.themes.delete');
    Route::post('/themes/create', [AdminController::class, 'createTheme'])->name('admin.themes.create');
    Route::get('/themes/preview/{slug}', [AdminController::class, 'previewTheme'])->name('admin.themes.preview');
    Route::get('/themes/customizer', [AdminController::class, 'themeCustomizer'])->name('admin.themes.customizer');
    Route::post('/themes/customizer', [AdminController::class, 'updateThemeCustomizer'])->name('admin.themes.customizer.update');
    Route::post('/themes/customizer/reset', [AdminController::class, 'resetThemeCustomizer'])->name('admin.themes.customizer.reset');
    Route::post('/themes/activate', [AdminController::class, 'activateTheme'])->name('admin.themes.activate');
    Route::post('/themes/upgrade', [AdminController::class, 'upgradeTheme'])->name('admin.themes.upgrade');
    Route::post('/themes/install-marketplace', [AdminController::class, 'installThemeFromMarketplace'])->name('admin.themes.install_marketplace');

    Route::get('themes/thumbnail/{slug}', [AdminController::class, 'themeThumbnail'])->name('admin.themes.thumbnail');
    Route::get('themes/asset/{slug}', [AdminController::class, 'themeAsset'])->name('admin.themes.asset');
    Route::get('themes/details/{slug}', [AdminController::class, 'themeDetails'])->name('admin.themes.details');
    Route::match(['get', 'post'], '/sitemap/generate', [SitemapController::class, 'generate'])->name('admin.sitemap.generate');

    // Billing
    Route::prefix('billing')->group(function () {
        Route::get('/', [AdminBillingController::class, 'overview'])->name('admin.billing.overview');
        Route::get('/settings', [AdminBillingController::class, 'settings'])->name('admin.billing.settings');
        Route::post('/settings', [AdminBillingController::class, 'updateSettings'])->name('admin.billing.settings.update');
        Route::get('/plans', [AdminBillingController::class, 'plans'])->name('admin.billing.plans');
        Route::post('/plans', [AdminBillingController::class, 'storePlan'])->name('admin.billing.plans.store');
        Route::post('/plans/{plan}', [AdminBillingController::class, 'updatePlan'])->name('admin.billing.plans.update');
        Route::get('/orders', [AdminBillingController::class, 'orders'])->name('admin.billing.orders');
        Route::get('/orders/{order}', [AdminBillingController::class, 'showOrder'])->name('admin.billing.orders.show');
        Route::post('/orders/{order}/review', [AdminBillingController::class, 'reviewOrder'])->name('admin.billing.orders.review');
        Route::post('/orders/{order}/simulate-lemon-squeezy', [AdminBillingController::class, 'simulateLemonSqueezy'])->name('admin.billing.orders.simulate_lemon_squeezy');
        Route::get('/transactions', [AdminBillingController::class, 'transactions'])->name('admin.billing.transactions');
        Route::get('/currencies', [AdminBillingController::class, 'currencies'])->name('admin.billing.currencies');
        Route::post('/currencies', [AdminBillingController::class, 'storeCurrency'])->name('admin.billing.currencies.store');
        Route::post('/currencies/{currency}', [AdminBillingController::class, 'updateCurrency'])->name('admin.billing.currencies.update');
        Route::delete('/currencies/{currency}', [AdminBillingController::class, 'deleteCurrency'])->name('admin.billing.currencies.delete');
        Route::post('/currencies/{currency}/base', [AdminBillingController::class, 'setBaseCurrency'])->name('admin.billing.currencies.base');
        Route::get('/gateways', [AdminBillingController::class, 'gateways'])->name('admin.billing.gateways');
        Route::post('/gateways/{gateway}', [AdminBillingController::class, 'updateGateway'])->name('admin.billing.gateways.update');
        Route::get('/coupons', [AdminBillingController::class, 'coupons'])->name('admin.billing.coupons');
        Route::post('/coupons', [AdminBillingController::class, 'storeCoupon'])->name('admin.billing.coupons.store');
        Route::post('/coupons/{coupon}', [AdminBillingController::class, 'updateCoupon'])->name('admin.billing.coupons.update');
        Route::delete('/coupons/{coupon}', [AdminBillingController::class, 'deleteCoupon'])->name('admin.billing.coupons.delete');
    });

    Route::prefix('orders')->group(function () {
        Route::get('/', [AdminOrderController::class, 'index'])->name('admin.orders.index');
        Route::get('/export', [AdminOrderController::class, 'export'])->name('admin.orders.export');
        Route::get('/{order}', [AdminOrderController::class, 'show'])->name('admin.orders.show');
        Route::post('/{order}/update', [AdminOrderController::class, 'update'])->name('admin.orders.update');
        Route::post('/{order}/admin-notes', [AdminOrderController::class, 'updateAdminNotes'])->name('admin.orders.admin_notes');
        Route::post('/{order}/close', [AdminOrderController::class, 'close'])->name('admin.orders.close');
        Route::post('/{order}/cancel', [AdminOrderController::class, 'cancel'])->name('admin.orders.cancel');
        Route::delete('/{order}', [AdminOrderController::class, 'destroy'])->name('admin.orders.destroy');
        Route::delete('/offers/{offer}', [AdminOrderController::class, 'destroyOffer'])->name('admin.orders.offers.destroy');
    });

    // Pages
    Route::get('/pages', [AdminPageController::class, 'index'])->name('admin.pages');
    Route::get('/pages/create', [AdminPageController::class, 'create'])->name('admin.pages.create');
    Route::post('/pages', [AdminPageController::class, 'store'])->name('admin.pages.store');
    Route::get('/pages/{id}/edit', [AdminPageController::class, 'edit'])->name('admin.pages.edit');
    Route::put('/pages/{id}', [AdminPageController::class, 'update'])->name('admin.pages.update');
    Route::delete('/pages/{id}', [AdminPageController::class, 'destroy'])->name('admin.pages.delete');
    Route::post('/pages/generate-slug', [AdminPageController::class, 'generateSlug'])->name('admin.pages.generate_slug');

    // Developers
    Route::prefix('developers')->group(function () {
        Route::get('/', [App\Http\Controllers\AdminDeveloperController::class, 'index'])->name('admin.developers');
        Route::get('/settings', [App\Http\Controllers\AdminDeveloperController::class, 'settings'])->name('admin.developers.settings');
        Route::post('/settings', [App\Http\Controllers\AdminDeveloperController::class, 'updateSettings'])->name('admin.developers.settings.update');
        Route::get('/{app}', [App\Http\Controllers\AdminDeveloperController::class, 'show'])->name('admin.developers.show');
        Route::post('/{app}/status', [App\Http\Controllers\AdminDeveloperController::class, 'updateStatus'])->name('admin.developers.status');
        Route::delete('/{app}', [App\Http\Controllers\AdminDeveloperController::class, 'destroy'])->name('admin.developers.destroy');
    });

    // Maintenance
    Route::get('/maintenance', [AdminController::class, 'maintenance'])->name('admin.maintenance');
    Route::post('/maintenance/settings', [AdminController::class, 'updateMaintenanceSettings'])->name('admin.maintenance.settings.update');
    Route::post('/maintenance/clear-cache', [AdminController::class, 'clearCache'])->name('admin.maintenance.clear_cache');
    Route::post('/maintenance/migrate', [AdminController::class, 'runMigrations'])->name('admin.maintenance.migrate');
    Route::post('/maintenance/db-repair', [AdminController::class, 'dbRepair'])->name('admin.maintenance.db_repair');
    Route::post('/maintenance/repair-orphaned', [AdminController::class, 'repairOrphanedRecords'])->name('admin.maintenance.repair_orphaned');
    Route::post('/maintenance/repair-orphaned-content', [AdminController::class, 'repairOrphanedContent'])->name('admin.maintenance.repair_orphaned_content');
    Route::post('/maintenance/repair-orphaned-stats', [AdminController::class, 'repairOrphanedStats'])->name('admin.maintenance.repair_orphaned_stats');
    Route::post('/maintenance/prune-sessions', [AdminController::class, 'pruneSessionsAndTemp'])->name('admin.maintenance.prune_sessions');
    Route::post('/maintenance/prune-logs', [AdminController::class, 'pruneLogs'])->name('admin.maintenance.prune_logs');

    // Media Manager
    Route::get('/media', [App\Http\Controllers\AdminMediaController::class, 'index'])->name('admin.media');
    Route::post('/media/upload', [App\Http\Controllers\AdminMediaController::class, 'upload'])->name('admin.media.upload');
    Route::post('/media/rename', [App\Http\Controllers\AdminMediaController::class, 'rename'])->name('admin.media.rename');
    Route::post('/media/delete', [App\Http\Controllers\AdminMediaController::class, 'destroy'])->name('admin.media.delete');
    Route::post('/media/bulk-delete', [App\Http\Controllers\AdminMediaController::class, 'bulkDestroy'])->name('admin.media.bulk_delete');
    Route::post('/media/clear-cache', [App\Http\Controllers\AdminMediaController::class, 'clearCache'])->name('admin.media.clear_cache');

    // Security
    Route::get('/security', [AdminSecurityController::class, 'index'])->name('admin.security.index');
    Route::post('/security', [AdminSecurityController::class, 'update'])->name('admin.security.update');
    Route::get('/security/ip-bans', [AdminSecurityController::class, 'ipBans'])->name('admin.security.ip-bans');
    Route::post('/security/ip-bans', [AdminSecurityController::class, 'storeIpBan'])->name('admin.security.ip-bans.store');
    Route::delete('/security/ip-bans/{id}', [AdminSecurityController::class, 'destroyIpBan'])->name('admin.security.ip-bans.delete');
    Route::get('/security/sessions', [AdminSecurityController::class, 'sessions'])->name('admin.security.sessions');
    Route::post('/security/sessions/{id}/revoke', [AdminSecurityController::class, 'revokeSession'])->name('admin.security.sessions.revoke');

    // Support Tickets & Forum Management
    Route::prefix('tickets')->group(function () {
        Route::get('/', [App\Http\Controllers\AdminSupportController::class, 'tickets'])->name('admin.tickets.index');
        Route::get('/{id}', [App\Http\Controllers\AdminSupportController::class, 'showTicket'])->name('admin.tickets.show');
        Route::post('/{id}/reply', [App\Http\Controllers\AdminSupportController::class, 'replyTicket'])->name('admin.tickets.reply');
        Route::post('/{id}/status', [App\Http\Controllers\AdminSupportController::class, 'updateTicketStatus'])->name('admin.tickets.status');
        Route::match(['POST', 'DELETE'], '/{id}/delete', [App\Http\Controllers\AdminSupportController::class, 'deleteTicket'])->name('admin.tickets.delete');
    });

    Route::prefix('support')->group(function () {
        Route::get('/categories', [App\Http\Controllers\AdminSupportController::class, 'forumCategories'])->name('admin.support.forum.categories');
        Route::post('/categories', [App\Http\Controllers\AdminSupportController::class, 'storeCategory'])->name('admin.support.forum.categories.store');
        Route::post('/categories/{id}', [App\Http\Controllers\AdminSupportController::class, 'updateCategory'])->name('admin.support.forum.categories.update');
        Route::match(['POST', 'DELETE'], '/categories/{id}/delete', [App\Http\Controllers\AdminSupportController::class, 'deleteCategory'])->name('admin.support.forum.categories.delete');

        Route::get('/topics', [App\Http\Controllers\AdminSupportController::class, 'forumTopics'])->name('admin.support.forum.topics');
        Route::post('/topics/{id}/pin', [App\Http\Controllers\AdminSupportController::class, 'togglePinTopic'])->name('admin.support.forum.topics.pin');
        Route::post('/topics/{id}/lock', [App\Http\Controllers\AdminSupportController::class, 'toggleLockTopic'])->name('admin.support.forum.topics.lock');
        Route::match(['POST', 'DELETE'], '/topics/{id}/delete', [App\Http\Controllers\AdminSupportController::class, 'deleteTopic'])->name('admin.support.forum.topics.delete');
    });
    });
});

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap.xml');
Route::get('/sitemap.xsl', [SitemapController::class, 'stylesheet'])->name('sitemap.stylesheet');
Route::get('/sitemap-{type}.xml', [SitemapController::class, 'smartSection'])->name('sitemap.smart_section');
Route::get('/sitemap/{type}/{page}.xml', [SitemapController::class, 'section'])->name('sitemap.section');

// Tags
Route::get('/tag/{tag}', [TagController::class, 'index'])->name('tag.show');

// Legacy User Routes
Route::get('/b_list', [AdsController::class, 'indexBanners'])->name('legacy.b_list')->middleware('auth');
Route::get('/b_code', [AdsController::class, 'codeBanner'])->name('legacy.b_code')->middleware('auth');
Route::get('/l_list', [AdsController::class, 'indexLinks'])->name('legacy.l_list')->middleware('auth');
Route::get('/l_code', [AdsController::class, 'codeLink'])->name('legacy.l_code')->middleware('auth');
Route::get('/s_code', [SmartAdsController::class, 'code'])->name('legacy.s_code')->middleware('auth');
Route::get('/v_list', [VisitController::class, 'index'])->name('legacy.v_list')->middleware('auth');
Route::get('/r_code', [AdsController::class, 'referrals'])->name('legacy.r_code')->middleware('auth');
Route::get('/referral', [AdsController::class, 'referralList'])->name('legacy.referral')->middleware('auth');
Route::get('/state', [AdsController::class, 'state'])->name('legacy.state')->middleware('auth');
