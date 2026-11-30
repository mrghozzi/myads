<?php

namespace App\Http\Controllers;

use App\Helpers\Hooks;
use App\Models\BillingCoupon;
use App\Models\BillingOrder;
use App\Models\BillingTransaction;
use App\Models\SubscriptionPlan;
use App\Services\Billing\BillingCouponService;
use App\Services\Billing\BillingCurrencyService;
use App\Services\Billing\BillingGatewayRegistry;
use App\Services\Billing\SubscriptionLifecycleService;
use App\Services\Billing\SubscriptionPlanService;
use App\Services\V420SchemaService;
use App\Support\SubscriptionGatewaySettings;
use App\Support\SubscriptionSettings;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;

class AdminBillingController extends Controller
{
    public function __construct(
        private readonly V420SchemaService $schema,
        private readonly BillingGatewayRegistry $gateways,
        private readonly BillingCurrencyService $currencies,
        private readonly SubscriptionPlanService $plans,
        private readonly SubscriptionLifecycleService $lifecycle,
        private readonly BillingCouponService $coupons
    ) {
    }

    public function overview()
    {
        $featureAvailable = $this->schema->supports('subscriptions_billing');
        $upgradeNotice = $this->schema->notice('subscriptions_billing', __('messages.billing_feature_title'));
        $settings = SubscriptionSettings::all();
        $recentOrders = collect();
        $summary = [
            'active_plans' => 0,
            'active_subscriptions' => 0,
            'pending_bank_transfers' => 0,
            'monthly_revenue' => 0,
        ];

        if ($featureAvailable) {
            try {
                $recentOrders = BillingOrder::query()
                    ->with(['user', 'subscription'])
                    ->latest()
                    ->take(8)
                    ->get();

                $monthlyRev = (float) BillingOrder::query()
                    ->where('status', BillingOrder::STATUS_PAID)
                    ->where('paid_at', '>=', now()->subDays(30))
                    ->sum('base_amount');
                $activeSubs = \App\Models\MemberSubscription::query()->where('status', 'active')->count();
                $totalUsers = \App\Models\User::count();
                $arpu = $activeSubs > 0 ? round($monthlyRev / $activeSubs, 2) : 0;
                $convRate = $totalUsers > 0 ? round(($activeSubs / $totalUsers) * 100, 2) : 0;

                $summary = [
                    'active_plans' => SubscriptionPlan::query()->where('is_active', true)->count(),
                    'active_subscriptions' => $activeSubs,
                    'pending_bank_transfers' => BillingOrder::query()
                        ->where('gateway', 'bank_transfer')
                        ->where('status', BillingOrder::STATUS_PENDING_REVIEW)
                        ->count(),
                    'monthly_revenue' => $monthlyRev,
                    'estimated_arr' => round($monthlyRev * 12, 2),
                    'arpu' => $arpu,
                    'conversion_rate' => $convRate,
                ];
            } catch (\Throwable) {
                $recentOrders = collect();
            }
        }

        return view('admin::admin.billing.overview', [
            'featureAvailable' => $featureAvailable,
            'upgradeNotice' => $upgradeNotice,
            'settings' => $settings,
            'gatewayDefinitions' => $this->gateways->definitionsForAdmin(),
            'recentOrders' => $recentOrders,
            'currencies' => $this->currencies->all(true),
            'summary' => $summary,
        ]);
    }

    public function settings()
    {
        return view('admin::admin.billing.settings', [
            'featureAvailable' => $this->schema->supports('subscriptions_billing'),
            'upgradeNotice' => $this->schema->notice('subscriptions_billing', __('messages.billing_feature_title')),
            'settings' => SubscriptionSettings::all(),
            'currencies' => $this->currencies->all(),
        ]);
    }

    public function updateSettings(Request $request): RedirectResponse|JsonResponse
    {
        if (!$this->schema->supports('subscriptions_billing')) {
            $msg = $this->schema->blockedActionMessage('subscriptions_billing', __('messages.billing_feature_title'));
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 403);
            }
            return redirect()->route('admin.billing.settings')->with('error', $msg);
        }

        $validated = $request->validate([
            'enabled' => 'nullable|boolean',
            'base_currency_code' => 'required|string|max:10',
        ]);

        SubscriptionSettings::save($validated);

        $currency = $this->currencies->findByCode((string) $validated['base_currency_code']);
        if ($currency) {
            $this->currencies->setBaseCurrency($currency);
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => __('messages.billing_settings_saved'),
                'settings' => SubscriptionSettings::all(),
            ]);
        }

        return redirect()->route('admin.billing.settings')
            ->with('success', __('messages.billing_settings_saved'));
    }

    public function plans(Request $request)
    {
        $featureAvailable = $this->schema->supports('subscriptions_billing');
        $upgradeNotice = $this->schema->notice('subscriptions_billing', __('messages.billing_plans_title'));
        $search = trim((string) $request->query('search', ''));
        $plans = $this->plans->paginateForAdmin($search);
        $editingPlan = $request->filled('edit')
            ? $this->plans->find($request->integer('edit'))
            : null;

        return view('admin::admin.billing.plans', [
            'featureAvailable' => $featureAvailable,
            'upgradeNotice' => $upgradeNotice,
            'plans' => $plans,
            'search' => $search,
            'editingPlan' => $editingPlan,
            'entitlementDefaults' => array_merge(
                $this->plans->entitlementDefaults(),
                (array) ($editingPlan?->entitlements ?? [])
            ),
        ]);
    }

    public function storePlan(Request $request): RedirectResponse|JsonResponse
    {
        if (!$this->schema->supports('subscriptions_billing')) {
            $msg = $this->schema->blockedActionMessage('subscriptions_billing', __('messages.billing_plans_title'));
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 403);
            }
            return redirect()->route('admin.billing.plans')->with('error', $msg);
        }

        $validated = $this->validatePlan($request);
        $plan = $this->plans->store($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => __('messages.billing_plan_saved'),
                'plan' => $plan,
            ]);
        }

        return redirect()->route('admin.billing.plans')
            ->with('success', __('messages.billing_plan_saved'));
    }

    public function updatePlan(Request $request, int $plan): RedirectResponse|JsonResponse
    {
        if (!$this->schema->supports('subscriptions_billing')) {
            $msg = $this->schema->blockedActionMessage('subscriptions_billing', __('messages.billing_plans_title'));
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 403);
            }
            return redirect()->route('admin.billing.plans')->with('error', $msg);
        }

        $planModel = $this->plans->find($plan);
        abort_if(!$planModel, 404);

        $validated = $this->validatePlan($request);
        $this->plans->update($planModel, $validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => __('messages.billing_plan_saved'),
                'plan' => $planModel->fresh(),
            ]);
        }

        return redirect()->route('admin.billing.plans')
            ->with('success', __('messages.billing_plan_saved'));
    }

    public function coupons(Request $request)
    {
        $featureAvailable = $this->schema->supports('subscriptions_billing');
        $upgradeNotice = $this->schema->notice('subscriptions_billing', __('messages.billing_coupons_title'));
        $search = trim((string) $request->query('search', ''));
        $coupons = $this->emptyPaginator();
        $plans = collect();
        $editingCoupon = null;

        if ($featureAvailable) {
            try {
                $coupons = $this->coupons->paginateForAdmin($search);
                $plans = SubscriptionPlan::query()->orderBy('sort_order')->get();
                if ($request->filled('edit')) {
                    $editingCoupon = BillingCoupon::find($request->integer('edit'));
                }
            } catch (\Throwable) {
                $coupons = $this->emptyPaginator();
            }
        }

        return view('admin::admin.billing.coupons', [
            'featureAvailable' => $featureAvailable,
            'upgradeNotice' => $upgradeNotice,
            'coupons' => $coupons,
            'plans' => $plans,
            'search' => $search,
            'editingCoupon' => $editingCoupon,
        ]);
    }

    public function storeCoupon(Request $request): RedirectResponse|JsonResponse
    {
        if (!$this->schema->supports('subscriptions_billing')) {
            $msg = $this->schema->blockedActionMessage('subscriptions_billing', __('messages.billing_coupons_title'));
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 403);
            }
            return redirect()->route('admin.billing.coupons')->with('error', $msg);
        }

        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:billing_coupons,code',
            'description' => 'nullable|string|max:255',
            'discount_type' => 'required|in:percent,fixed',
            'discount_value' => 'required|numeric|min:0.01',
            'subscription_plan_id' => 'nullable|integer|exists:subscription_plans,id',
            'max_uses' => 'nullable|integer|min:1',
            'expires_at' => 'nullable|date',
            'is_active' => 'nullable|boolean',
        ]);

        $coupon = $this->coupons->store($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => __('messages.billing_coupon_saved'),
                'coupon' => $coupon,
            ]);
        }

        return redirect()->route('admin.billing.coupons')
            ->with('success', __('messages.billing_coupon_saved'));
    }

    public function updateCoupon(Request $request, int $coupon): RedirectResponse|JsonResponse
    {
        if (!$this->schema->supports('subscriptions_billing')) {
            $msg = $this->schema->blockedActionMessage('subscriptions_billing', __('messages.billing_coupons_title'));
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 403);
            }
            return redirect()->route('admin.billing.coupons')->with('error', $msg);
        }

        $couponModel = BillingCoupon::find($coupon);
        abort_if(!$couponModel, 404);

        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:billing_coupons,code,' . $couponModel->id,
            'description' => 'nullable|string|max:255',
            'discount_type' => 'required|in:percent,fixed',
            'discount_value' => 'required|numeric|min:0.01',
            'subscription_plan_id' => 'nullable|integer|exists:subscription_plans,id',
            'max_uses' => 'nullable|integer|min:1',
            'expires_at' => 'nullable|date',
            'is_active' => 'nullable|boolean',
        ]);

        $this->coupons->update($couponModel, $validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => __('messages.billing_coupon_saved'),
                'coupon' => $couponModel->fresh(),
            ]);
        }

        return redirect()->route('admin.billing.coupons')
            ->with('success', __('messages.billing_coupon_saved'));
    }

    public function deleteCoupon(Request $request, int $coupon): RedirectResponse|JsonResponse
    {
        if (!$this->schema->supports('subscriptions_billing')) {
            $msg = $this->schema->blockedActionMessage('subscriptions_billing', __('messages.billing_coupons_title'));
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 403);
            }
            return redirect()->route('admin.billing.coupons')->with('error', $msg);
        }

        $couponModel = BillingCoupon::find($coupon);
        abort_if(!$couponModel, 404);

        $this->coupons->delete($couponModel);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => __('messages.billing_coupon_deleted'),
            ]);
        }

        return redirect()->route('admin.billing.coupons')
            ->with('success', __('messages.billing_coupon_deleted'));
    }

    public function orders(Request $request)
    {
        $featureAvailable = $this->schema->supports('subscriptions_billing');
        $upgradeNotice = $this->schema->notice('subscriptions_billing', __('messages.billing_orders_title'));
        $search = trim((string) $request->query('search', ''));
        $status = trim((string) $request->query('status', ''));
        $gateway = trim((string) $request->query('gateway', ''));
        $orders = $this->emptyPaginator();

        if ($featureAvailable) {
            try {
                $orders = BillingOrder::query()
                    ->with(['user', 'subscription'])
                    ->when($search !== '', function ($query) use ($search) {
                        $query->where(function ($inner) use ($search) {
                            $inner->where('order_number', 'like', '%' . $search . '%')
                                ->orWhereHas('user', fn ($userQuery) => $userQuery->where('username', 'like', '%' . $search . '%'));
                        });
                    })
                    ->when($status !== '', fn ($query) => $query->where('status', $status))
                    ->when($gateway !== '', fn ($query) => $query->where('gateway', $gateway))
                    ->latest()
                    ->paginate(20)
                    ->withQueryString();
            } catch (\Throwable) {
                $orders = $this->emptyPaginator();
            }
        }

        return view('admin::admin.billing.orders', [
            'featureAvailable' => $featureAvailable,
            'upgradeNotice' => $upgradeNotice,
            'orders' => $orders,
            'search' => $search,
            'status' => $status,
            'gateway' => $gateway,
            'gateways' => $this->gateways->definitionsForAdmin(),
        ]);
    }

    public function showOrder(int $order)
    {
        $featureAvailable = $this->schema->supports('subscriptions_billing');
        $upgradeNotice = $this->schema->notice('subscriptions_billing', __('messages.billing_orders_title'));
        $orderModel = null;

        if ($featureAvailable) {
            try {
                $orderModel = BillingOrder::query()
                    ->with(['user', 'plan', 'subscription', 'transactions'])
                    ->findOrFail($order);
            } catch (\Throwable) {
                $orderModel = null;
            }
        }

        return view('admin::admin.billing.order_show', [
            'featureAvailable' => $featureAvailable,
            'upgradeNotice' => $upgradeNotice,
            'order' => $orderModel,
            'bankTransferConfig' => SubscriptionGatewaySettings::for('bank_transfer'),
        ]);
    }

    public function reviewOrder(Request $request, int $order): RedirectResponse|JsonResponse
    {
        if (!$this->schema->supports('subscriptions_billing')) {
            $msg = $this->schema->blockedActionMessage('subscriptions_billing', __('messages.billing_orders_title'));
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 403);
            }
            return redirect()->route('admin.billing.orders')->with('error', $msg);
        }

        $validated = $request->validate([
            'action' => 'required|in:approve,reject',
            'admin_note' => 'nullable|string|max:2000',
        ]);

        $orderModel = BillingOrder::query()->findOrFail($order);

        if ($orderModel->gateway !== 'bank_transfer' || !$orderModel->isAwaitingManualReview()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => __('messages.billing_order_review_unavailable')], 422);
            }
            throw ValidationException::withMessages([
                'action' => __('messages.billing_order_review_unavailable'),
            ]);
        }

        $this->lifecycle->reviewBankTransfer($orderModel, (string) $validated['action'], $validated['admin_note'] ?? null);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => __('messages.billing_order_review_saved'),
                'order' => $orderModel->fresh(['user', 'subscription', 'transactions']),
            ]);
        }

        return redirect()->route('admin.billing.orders.show', $order)
            ->with('success', __('messages.billing_order_review_saved'));
    }

    public function simulateLemonSqueezy(Request $request, int $order): RedirectResponse|JsonResponse
    {
        if (!$this->schema->supports('subscriptions_billing')) {
            $msg = $this->schema->blockedActionMessage('subscriptions_billing', __('messages.billing_orders_title'));
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 403);
            }
            return redirect()->route('admin.billing.orders')->with('error', $msg);
        }

        $orderModel = BillingOrder::query()->findOrFail($order);

        if ($orderModel->gateway !== 'lemon_squeezy' || $orderModel->status !== BillingOrder::STATUS_PENDING_CHECKOUT) {
            $errMsg = __('messages.billing_order_sync_unavailable');
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $errMsg], 422);
            }
            return redirect()->route('admin.billing.orders.show', $orderModel->id)
                ->with('error', $errMsg);
        }

        $this->lifecycle->completePaidOrder($orderModel, [
            'status' => BillingOrder::STATUS_PAID,
            'external_transaction_id' => 'simulated_local_sync_' . time(),
            'gateway_checkout_reference' => $orderModel->gateway_checkout_reference,
            'amount' => $orderModel->base_amount,
            'currency_code' => $orderModel->currency_code,
            'meta' => [
                'simulated' => true,
                'lemon_squeezy_status' => 'paid',
            ]
        ]);

        $successMsg = __('messages.billing_simulate_payment_success');
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $successMsg,
                'order' => $orderModel->fresh(['user', 'subscription', 'transactions']),
            ]);
        }

        return redirect()->route('admin.billing.orders.show', $orderModel->id)
            ->with('success', $successMsg);
    }

    public function transactions(Request $request)
    {
        $featureAvailable = $this->schema->supports('subscriptions_billing');
        $upgradeNotice = $this->schema->notice('subscriptions_billing', __('messages.billing_transactions_title'));
        $search = trim((string) $request->query('search', ''));
        $transactions = $this->emptyPaginator();

        if ($featureAvailable) {
            try {
                $transactions = BillingTransaction::query()
                    ->with(['user', 'order'])
                    ->when($search !== '', function ($query) use ($search) {
                        $query->where(function ($inner) use ($search) {
                            $inner->where('external_transaction_id', 'like', '%' . $search . '%')
                                ->orWhereHas('order', fn ($orderQuery) => $orderQuery->where('order_number', 'like', '%' . $search . '%'));
                        });
                    })
                    ->latest()
                    ->paginate(20)
                    ->withQueryString();
            } catch (\Throwable) {
                $transactions = $this->emptyPaginator();
            }
        }

        return view('admin::admin.billing.transactions', [
            'featureAvailable' => $featureAvailable,
            'upgradeNotice' => $upgradeNotice,
            'transactions' => $transactions,
            'search' => $search,
        ]);
    }

    public function currencies(Request $request)
    {
        $editingCurrency = $request->filled('edit')
            ? $this->currencies->find($request->integer('edit'))
            : null;

        return view('admin::admin.billing.currencies', [
            'featureAvailable' => $this->schema->supports('subscriptions_billing'),
            'upgradeNotice' => $this->schema->notice('subscriptions_billing', __('messages.billing_currencies_title')),
            'currencies' => $this->currencies->all(),
            'editingCurrency' => $editingCurrency,
        ]);
    }

    public function storeCurrency(Request $request): RedirectResponse|JsonResponse
    {
        if (!$this->schema->supports('subscriptions_billing')) {
            $msg = $this->schema->blockedActionMessage('subscriptions_billing', __('messages.billing_currencies_title'));
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 403);
            }
            return redirect()->route('admin.billing.currencies')->with('error', $msg);
        }

        $validated = $this->validateCurrency($request, null);
        $currency = $this->currencies->store($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => __('messages.billing_currency_saved'),
                'currency' => $currency,
            ]);
        }

        return redirect()->route('admin.billing.currencies')
            ->with('success', __('messages.billing_currency_saved'));
    }

    public function updateCurrency(Request $request, int $currency): RedirectResponse|JsonResponse
    {
        if (!$this->schema->supports('subscriptions_billing')) {
            $msg = $this->schema->blockedActionMessage('subscriptions_billing', __('messages.billing_currencies_title'));
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 403);
            }
            return redirect()->route('admin.billing.currencies')->with('error', $msg);
        }

        $currencyModel = $this->currencies->find($currency);
        abort_if(!$currencyModel, 404);

        $validated = $this->validateCurrency($request, $currencyModel->id);
        $this->currencies->update($currencyModel, $validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => __('messages.billing_currency_saved'),
                'currency' => $currencyModel->fresh(),
            ]);
        }

        return redirect()->route('admin.billing.currencies')
            ->with('success', __('messages.billing_currency_saved'));
    }

    public function deleteCurrency(Request $request, int $currency): RedirectResponse|JsonResponse
    {
        if (!$this->schema->supports('subscriptions_billing')) {
            $msg = $this->schema->blockedActionMessage('subscriptions_billing', __('messages.billing_currencies_title'));
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 403);
            }
            return redirect()->route('admin.billing.currencies')->with('error', $msg);
        }

        $currencyModel = $this->currencies->find($currency);
        abort_if(!$currencyModel, 404);

        try {
            $this->currencies->delete($currencyModel);
        } catch (\Throwable $exception) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $exception->getMessage()], 422);
            }
            return redirect()->route('admin.billing.currencies')
                ->with('error', $exception->getMessage());
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => __('messages.billing_currency_deleted'),
            ]);
        }

        return redirect()->route('admin.billing.currencies')
            ->with('success', __('messages.billing_currency_deleted'));
    }

    public function setBaseCurrency(Request $request, int $currency): RedirectResponse|JsonResponse
    {
        if (!$this->schema->supports('subscriptions_billing')) {
            $msg = $this->schema->blockedActionMessage('subscriptions_billing', __('messages.billing_currencies_title'));
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 403);
            }
            return redirect()->route('admin.billing.currencies')->with('error', $msg);
        }

        $currencyModel = $this->currencies->find($currency);
        abort_if(!$currencyModel, 404);
        $this->currencies->setBaseCurrency($currencyModel);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => __('messages.billing_currency_base_saved'),
                'currency' => $currencyModel->fresh(),
            ]);
        }

        return redirect()->route('admin.billing.currencies')
            ->with('success', __('messages.billing_currency_base_saved'));
    }

    public function gateways()
    {
        return view('admin::admin.billing.gateways', [
            'featureAvailable' => $this->schema->supports('subscriptions_billing'),
            'upgradeNotice' => $this->schema->notice('subscriptions_billing', __('messages.billing_gateways_title')),
            'gatewayDefinitions' => $this->gateways->definitionsForAdmin(),
            'currencies' => $this->currencies->all(true),
        ]);
    }

    public function updateGateway(Request $request, string $gateway): RedirectResponse|JsonResponse
    {
        if (!$this->schema->supports('subscriptions_billing')) {
            $msg = $this->schema->blockedActionMessage('subscriptions_billing', __('messages.billing_gateways_title'));
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 403);
            }
            return redirect()->route('admin.billing.gateways')->with('error', $msg);
        }

        $validated = $this->validateGateway($request, $gateway);
        SubscriptionGatewaySettings::save($gateway, $validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => __('messages.billing_gateway_saved'),
                'gateway' => $gateway,
                'config' => SubscriptionGatewaySettings::for($gateway),
            ]);
        }

        return redirect()->route('admin.billing.gateways')
            ->with('success', __('messages.billing_gateway_saved'));
    }

    private function validatePlan(Request $request): array
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'description' => 'nullable|string|max:5000',
            'duration_days' => 'nullable|integer|min:1|max:3650',
            'is_lifetime' => 'nullable|boolean',
            'base_price' => 'required|numeric|min:0|max:999999',
            'sale_price' => 'nullable|numeric|min:0|max:999999',
            'sale_ends_at' => 'nullable|date',
            'trial_days' => 'nullable|integer|min:0|max:365',
            'layout_style' => 'nullable|string|max:50',
            'is_featured' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0|max:999999',
            'accent_color' => 'nullable|string|max:20',
            'recommended_text' => 'nullable|string|max:100',
            'marketing_bullets_text' => 'nullable|string|max:5000',
            'profile_badge_label' => 'nullable|string|max:100',
            'profile_badge_color' => 'nullable|string|max:20',
            'subscription_verified_badge' => 'nullable|boolean',
            'bonus_pts' => 'nullable|numeric|min:0|max:999999',
            'bonus_nvu' => 'nullable|numeric|min:0|max:999999',
            'bonus_nlink' => 'nullable|numeric|min:0|max:999999',
            'bonus_nsmart' => 'nullable|numeric|min:0|max:999999',
            'status_promotion_discount_pct' => 'nullable|numeric|min:0|max:95',
            'ad_free' => 'nullable|boolean',
            'pts_multiplier' => 'nullable|numeric|min:1|max:10',
            'store_commission_pct' => 'nullable|numeric|min:0|max:100',
            'exchange_priority' => 'nullable|boolean',
            'featured_directory_badge' => 'nullable|boolean',
            'max_upload_size_mb' => 'nullable|integer|min:10|max:1000',
            'extra_included_benefits_text' => 'nullable|string|max:5000',
        ]);

        $validated['extra_included_benefits'] = $validated['extra_included_benefits_text'] ?? '';

        return $validated;
    }

    private function validateCurrency(Request $request, ?int $ignoreId): array
    {
        $uniqueRule = 'unique:billing_currencies,code';
        if ($ignoreId) {
            $uniqueRule .= ',' . $ignoreId;
        }

        return $request->validate([
            'code' => ['required', 'string', 'max:10', $uniqueRule],
            'name' => 'nullable|string|max:100',
            'symbol' => 'nullable|string|max:16',
            'exchange_rate' => 'required|numeric|min:0.000001|max:999999',
            'decimal_places' => 'nullable|integer|min:0|max:4',
            'is_active' => 'nullable|boolean',
            'is_base' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0|max:999999',
        ]);
    }

    private function validateGateway(Request $request, string $gateway): array
    {
        $baseRules = [
            'enabled' => 'nullable|boolean',
            'supported_currencies' => 'nullable|array',
            'supported_currencies.*' => 'string|max:10',
        ];

        $rules = match ($gateway) {
            'stripe' => [
                ...$baseRules,
                'mode' => 'required|in:sandbox,live',
                'publishable_key' => 'nullable|string|max:255',
                'secret_key' => 'nullable|string|max:500',
                'webhook_secret' => 'nullable|string|max:500',
            ],
            'paypal' => [
                ...$baseRules,
                'mode' => 'required|in:sandbox,live',
                'client_id' => 'nullable|string|max:255',
                'secret_key' => 'nullable|string|max:500',
                'webhook_id' => 'nullable|string|max:255',
            ],
            'bank_transfer' => [
                ...$baseRules,
                'instructions' => 'nullable|string|max:10000',
                'note' => 'nullable|string|max:3000',
            ],
            'lemon_squeezy' => [
                ...$baseRules,
                'store_id' => 'nullable|string|max:255',
                'variant_id' => 'nullable|string|max:255',
                'api_key' => 'nullable|string|max:5000',
                'webhook_secret' => 'nullable|string|max:1000',
            ],
            'paddle' => [
                ...$baseRules,
                'mode' => 'required|in:sandbox,live',
                'api_key' => 'nullable|string|max:5000',
                'price_id' => 'nullable|string|max:255',
                'webhook_secret' => 'nullable|string|max:1000',
            ],
            'tabby' => [
                ...$baseRules,
                'region' => 'required|in:UAE,KSA',
                'public_key' => 'nullable|string|max:255',
                'secret_key' => 'nullable|string|max:500',
                'merchant_code' => 'nullable|string|max:255',
                'webhook_secret' => 'nullable|string|max:500',
            ],
            'flouci' => [
                ...$baseRules,
                'public_key' => 'nullable|string|max:255',
                'secret_key' => 'nullable|string|max:500',
            ],
            'apple_pay' => [
                ...$baseRules,
                'mode' => 'required|in:sandbox,live',
                'merchant_id' => 'nullable|string|max:255',
            ],
            default => Hooks::apply_filters('billing_gateway_validation_rules', null, $gateway, $baseRules, $request) ?? abort(404),
        };

        return $request->validate($rules);
    }

    private function emptyPaginator(int $perPage = 20): LengthAwarePaginator
    {
        return new LengthAwarePaginator([], 0, $perPage, request()->integer('page', 1), [
            'path' => request()->url(),
            'query' => request()->query(),
        ]);
    }
}
