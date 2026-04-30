<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Document;
use App\Models\Form;
use App\Models\FormResponse;
use App\Models\SubscriptionPlan;
use App\Models\PaymentChannel;
use App\Services\BillingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    protected $billingService;

    public function __construct(BillingService $billingService)
    {
        $this->billingService = $billingService;
    }

    public function dashboard()
    {
        // Basic stats
        $stats = [
            'total_users'           => User::count(),
            'verified_users'        => User::whereNotNull('email_verified_at')->count(),
            'active_subscriptions'  => User::where('subscription_plan', '!=', 'free')->count(),
            'total_documents'       => Document::count(),
            'total_forms'           => Form::count(),
            'total_responses'       => FormResponse::count(),
            'revenue_this_month'    => $this->calculateMonthlyRevenue(),
            'revenue_total'         => $this->calculateTotalRevenue(),
        ];

        // Monthly generation stats
        $monthlyStats = [
            'ai_detections'         => \App\Models\AIDetection::whereMonth('created_at', now()->month)->count(),
            'plagiarism_checks'     => \App\Models\PlagiarismCheck::whereMonth('created_at', now()->month)->count(),
            'documents_created'     => Document::whereMonth('created_at', now()->month)->count(),
            'forms_created'         => Form::whereMonth('created_at', now()->month)->count(),
            'form_responses'        => FormResponse::whereMonth('created_at', now()->month)->count(),
            'shortened_urls'        => \App\Models\ShortenedUrl::whereMonth('created_at', now()->month)->count(),
            'text_analyses'         => \App\Models\TextStatistic::whereMonth('created_at', now()->month)->count(),
            'sentiment_analyses'    => \App\Models\SentimentAnalysis::whereMonth('created_at', now()->month)->count(),
        ];

        // Growth stats (compare to last month)
        $growthStats = [
            'users_growth'          => $this->calculateGrowth(User::class),
            'subscriptions_growth'  => $this->calculateGrowth(User::class, ['subscription_plan', '!=', 'free']),
            'documents_growth'      => $this->calculateGrowth(Document::class),
            'forms_growth'          => $this->calculateGrowth(Form::class),
        ];

        // Recent activity
        $recentUsers = User::latest()->take(10)->get();
        $planPrices = SubscriptionPlan::pluck('price', 'slug');
        $recentSubscriptions = User::where('subscription_plan', '!=', 'free')
            ->latest('subscription_starts_at')
            ->take(10)
            ->get()
            ->each(function ($user) use ($planPrices) {
                $user->plan_price = $planPrices[$user->subscription_plan] ?? 0;
            });

        // System health
        $systemHealth = [
            'storage_used'          => $this->getStorageUsed(),
            'database_size'         => $this->getDatabaseSize(),
            'cache_status'          => $this->getCacheStatus(),
        ];

        return view('admin.dashboard', compact('stats', 'monthlyStats', 'growthStats', 'recentUsers', 'recentSubscriptions', 'systemHealth'));
    }

    private function calculateGrowth($model, $conditions = [])
    {
        $thisMonth = $model::whereMonth('created_at', now()->month);
        $lastMonth = $model::whereMonth('created_at', now()->subMonth()->month);
        
        if (!empty($conditions)) {
            $thisMonth->where($conditions[0], $conditions[1], $conditions[2]);
            $lastMonth->where($conditions[0], $conditions[1], $conditions[2]);
        }
        
        $thisMonthCount = $thisMonth->count();
        $lastMonthCount = $lastMonth->count();
        
        if ($lastMonthCount == 0) return $thisMonthCount > 0 ? 100 : 0;
        
        return round((($thisMonthCount - $lastMonthCount) / $lastMonthCount) * 100, 1);
    }

    private function getStorageUsed()
    {
        $path = storage_path('app/public');
        if (!file_exists($path)) return '0 MB';
        
        $size = 0;
        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($path)) as $file) {
            $size += $file->getSize();
        }
        
        return $this->formatBytes($size);
    }

    private function getDatabaseSize()
    {
        try {
            $dbName = config('database.connections.mysql.database');
            $result = \DB::select("SELECT SUM(data_length + index_length) as size FROM information_schema.TABLES WHERE table_schema = ?", [$dbName]);
            return $this->formatBytes($result[0]->size ?? 0);
        } catch (\Exception $e) {
            return 'N/A';
        }
    }

    private function getCacheStatus()
    {
        try {
            \Cache::get('test');
            return 'Active';
        } catch (\Exception $e) {
            return 'Inactive';
        }
    }

    private function formatBytes($bytes)
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        }
        return $bytes . ' B';
    }

    public function users(Request $request)
    {
        // Validate inputs first
        $request->validate([
            'search' => 'nullable|string|max:255',
            'plan'   => 'nullable|in:free,basic,pro,enterprise,business,premium',
        ]);

        $query = User::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('plan')) {
            $query->where('subscription_plan', $request->plan);
        }

        $users = $query->latest()->paginate(20);

        return view('admin.users', compact('users'));
    }

    public function editUser($id)
    {
        $user = User::findOrFail($id);
        $plans = SubscriptionPlan::orderBy('sort_order')->get();
        return view('admin.edit-user', compact('user', 'plans'));
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validPlans = SubscriptionPlan::pluck('slug')->toArray();

        $request->validate([
            'name'              => 'required|string|max:255',
            'email'             => 'required|email|unique:users,email,' . $id,
            'subscription_plan' => 'required|in:' . implode(',', $validPlans),
            'role'              => 'required|in:user,admin',
        ]);

        $oldPlan = $user->subscription_plan;
        $newPlan = $request->subscription_plan;

        // Update basic user info
        $user->update([
            'name'           => $request->name,
            'email'          => $request->email,
            'role'           => $request->role,
            'is_blacklisted' => $request->has('is_blacklisted'),
        ]);

        // Handle plan changes through BillingService
        if ($oldPlan !== $newPlan) {
            $plan = SubscriptionPlan::where('slug', $newPlan)->firstOrFail();
            
            if ($newPlan === 'free') {
                // Downgrade to free
                $this->billingService->downgradePlan($user, 'Admin downgraded to free plan', auth()->id());
            } else {
                // Upgrade or change plan
                $this->billingService->upgradePlan(
                    $user,
                    $newPlan,
                    'ADMIN-' . bin2hex(random_bytes(8)),
                    $plan->price,
                    auth()->id()
                );
            }
        }

        // Refresh user to get updated data
        $user->refresh();

        return redirect()->route('admin.users')->with('success', 'User updated successfully. Plan changed to ' . ucfirst($user->subscription_plan));
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account');
        }

        $user->delete();
        return back()->with('success', 'User deleted successfully');
    }

    public function subscriptions(Request $request)
    {
        $allPlans    = SubscriptionPlan::orderBy('sort_order')->get();
        $planPrices  = $allPlans->pluck('price', 'slug');
        $planSlugs   = $allPlans->pluck('slug')->toArray();

        // Build query — show ALL users, optionally filtered
        $query = User::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name',  'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('plan')) {
            $request->validate(['plan' => 'in:' . implode(',', $planSlugs)]);
            $query->where('subscription_plan', $request->plan);
        }

        $subscriptions = $query->latest()->paginate(20);

        // Attach plan price to each user
        $subscriptions->each(function ($user) use ($planPrices) {
            $user->plan_price = $planPrices[$user->subscription_plan] ?? 0;
        });

        // Stats
        $planCounts = User::selectRaw('subscription_plan, COUNT(*) as total')
            ->groupBy('subscription_plan')
            ->pluck('total', 'subscription_plan');

        $stats = [
            'free'           => $planCounts['free']       ?? 0,
            'pro'            => $planCounts['pro']        ?? 0,
            'enterprise'     => $planCounts['enterprise'] ?? 0,
            'basic'          => $planCounts['basic']      ?? 0,
            'business'       => $planCounts['business']   ?? 0,
            'premium'        => $planCounts['premium']    ?? 0,
            'expiring_soon'  => User::where('subscription_plan', '!=', 'free')
                                    ->where('subscription_ends_at', '<=', now()->addDays(7))
                                    ->where('subscription_ends_at', '>=', now())
                                    ->count(),
            'monthly_revenue' => $allPlans->sum(fn($p) => ($planCounts[$p->slug] ?? 0) * $p->price),
        ];

        return view('admin.subscriptions', compact('subscriptions', 'stats', 'allPlans', 'planPrices'));
    }

    public function createSubscription()
    {
        $users = User::orderBy('name')->get();
        $plans = SubscriptionPlan::where('slug', '!=', 'free')->orderBy('sort_order')->get();
        return view('admin.subscriptions-create', compact('users', 'plans'));
    }

    public function storeSubscription(Request $request)
    {
        $validPlans = SubscriptionPlan::where('slug', '!=', 'free')->pluck('slug')->toArray();

        $request->validate([
            'user_id'           => 'required|exists:users,id',
            'subscription_plan' => 'required|in:' . implode(',', $validPlans),
            'duration'          => 'required|integer|min:1',
            'payment_method'    => 'nullable|string',
        ]);

        $user = User::findOrFail($request->user_id);
        $plan = SubscriptionPlan::where('slug', $request->subscription_plan)->firstOrFail();

        $this->billingService->upgradePlan(
            $user,
            $request->subscription_plan,
            'ADMIN-' . bin2hex(random_bytes(8)),
            $plan->price,
            auth()->id()
        );

        return redirect()->route('admin.subscriptions')->with('success', 'Subscription created successfully for ' . $user->name);
    }

    public function cancelSubscription($id)
    {
        $user = User::findOrFail($id);
        $this->billingService->downgradePlan($user, 'Admin cancelled subscription', auth()->id());

        return back()->with('success', 'Subscription cancelled for ' . $user->name);
    }

    public function payments()
    {
        $payments = DB::table('payments')
            ->join('users', 'payments.user_id', '=', 'users.id')
            ->select('payments.*', 'users.name as user_name', 'users.email as user_email')
            ->orderBy('payments.created_at', 'desc')
            ->paginate(20);

        $stats = [
            'total_revenue' => DB::table('payments')->where('status', 'success')->sum('amount'),
            'successful'    => DB::table('payments')->where('status', 'success')->count(),
            'pending'       => DB::table('payments')->where('status', 'pending')->count(),
            'failed'        => DB::table('payments')->where('status', 'failed')->count(),
        ];

        return view('admin.payments', compact('payments', 'stats'));
    }

    public function pendingPayments()
    {
        $pendingPayments = DB::table('payments')
            ->join('users', 'payments.user_id', '=', 'users.id')
            ->where('payments.status', 'pending')
            ->select('payments.*', 'users.name as user_name', 'users.email as user_email')
            ->orderBy('payments.created_at', 'desc')
            ->paginate(20);

        return view('admin.payments-pending', compact('pendingPayments'));
    }

    public function revenue()
    {
        $monthlyRevenue = DB::table('payments')
            ->where('status', 'success')
            ->whereYear('created_at', now()->year)
            ->selectRaw('MONTH(created_at) as month, SUM(amount) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $revenueByPlan = DB::table('payments')
            ->where('status', 'success')
            ->selectRaw('plan, SUM(amount) as total, COUNT(*) as count')
            ->groupBy('plan')
            ->get();

        $stats = [
            'today'      => DB::table('payments')->where('status', 'success')->whereDate('created_at', today())->sum('amount'),
            'this_month' => DB::table('payments')->where('status', 'success')->whereMonth('created_at', now()->month)->sum('amount'),
            'this_year'  => DB::table('payments')->where('status', 'success')->whereYear('created_at', now()->year)->sum('amount'),
            'all_time'   => DB::table('payments')->where('status', 'success')->sum('amount'),
        ];

        return view('admin.revenue', compact('monthlyRevenue', 'revenueByPlan', 'stats'));
    }

    public function documents()
    {
        $documents = Document::with('user')->latest()->paginate(20);
        return view('admin.documents', compact('documents'));
    }

    public function forms()
    {
        $forms = Form::where('user_id', auth()->id())
            ->with('user')
            ->withCount('responses')
            ->latest()
            ->paginate(20);
        return view('admin.forms', compact('forms'));
    }

    public function settings()
    {
        $plans          = SubscriptionPlan::orderBy('sort_order')->get();
        $paymentChannels = PaymentChannel::orderBy('sort_order')->get();
        $logoPath       = DB::table('app_settings')->where('key', 'logo_path')->value('value');
        return view('admin.settings', compact('plans', 'paymentChannels', 'logoPath'));
    }

    public function updateSettings(Request $request)
    {
        if ($request->hasFile('logo')) {
            $request->validate(['logo' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048']);
            $old = DB::table('app_settings')->where('key', 'logo_path')->value('value');
            if ($old) Storage::disk('public')->delete($old);
            $path = $request->file('logo')->store('logos', 'public');
            DB::table('app_settings')->updateOrInsert(['key' => 'logo_path'], ['value' => $path]);
            return back()->with('success', 'Logo updated successfully');
        }

        if ($request->has('remove_logo')) {
            $old = DB::table('app_settings')->where('key', 'logo_path')->value('value');
            if ($old) Storage::disk('public')->delete($old);
            DB::table('app_settings')->updateOrInsert(['key' => 'logo_path'], ['value' => null]);
            return back()->with('success', 'Logo removed successfully');
        }

        return back()->with('success', 'Settings updated successfully');
    }

    public function storePlan(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|unique:subscription_plans',
            'slug'          => 'required|string|unique:subscription_plans',
            'price'         => 'required|numeric|min:0',
            'description'   => 'nullable|string',
            'max_documents' => 'nullable|integer|min:-1',
            'max_forms'     => 'nullable|integer|min:-1',
        ]);

        SubscriptionPlan::create([
            'name'          => $request->name,
            'slug'          => $request->slug,
            'price'         => $request->price,
            'description'   => $request->description,
            'features'      => [],
            'max_documents' => $request->max_documents ?? 50,
            'max_forms'     => $request->max_forms ?? 25,
            'sort_order'    => SubscriptionPlan::max('sort_order') + 1,
        ]);

        return back()->with('success', 'Subscription plan created successfully');
    }

    public function updatePlan(Request $request, $id)
    {
        $plan = SubscriptionPlan::findOrFail($id);

        $request->validate([
            'name'          => 'required|string|unique:subscription_plans,name,' . $id,
            'slug'          => 'required|string|unique:subscription_plans,slug,' . $id,
            'price'         => 'required|numeric|min:0',
            'description'   => 'nullable|string',
            'max_documents' => 'nullable|integer',
            'max_forms'     => 'nullable|integer',
        ]);

        $featuresAccess = [];
        if ($request->has('features_access')) {
            foreach ($request->features_access as $key => $data) {
                $featuresAccess[$key] = [
                    'enabled' => isset($data['enabled']) && $data['enabled'] == '1',
                    'limit' => (int) ($data['limit'] ?? 0),
                ];
            }
        }

        $plan->update([
            'name'            => $request->name,
            'slug'            => $request->slug,
            'price'           => $request->price,
            'description'     => $request->description,
            'max_documents'   => $request->max_documents,
            'max_forms'       => $request->max_forms,
            'is_active'       => $request->has('is_active'),
            'features_access' => $featuresAccess,
        ]);

        return back()->with('success', 'Plan "' . $plan->name . '" updated successfully.');
    }

    public function deletePlan($id)
    {
        $plan = SubscriptionPlan::findOrFail($id);
        $plan->delete();

        return back()->with('success', 'Subscription plan deleted successfully');
    }

    public function updatePaymentChannel(Request $request, $id)
    {
        $channel = PaymentChannel::findOrFail($id);

        // Validate credentials structure based on channel type
        $credentialRules = $this->getCredentialRules($channel->slug);
        $request->validate([
            'is_enabled'  => 'boolean',
            'credentials' => 'nullable|array',
            ...$credentialRules,
        ]);

        $credentials = [];
        if ($request->has('credentials') && is_array($request->credentials)) {
            // Only allow whitelisted credential keys for this channel
            $allowedKeys = $this->getAllowedCredentialKeys($channel->slug);
            foreach ($request->credentials as $key => $value) {
                // Validate key is in allowlist
                if (!in_array($key, $allowedKeys, true)) {
                    continue;
                }
                // Only store non-empty values
                if ($value !== null && $value !== '') {
                    $credentials[$key] = trim($value);
                }
            }
        }

        // Log the change for audit trail
        $oldCredentials = $channel->credentials;
        $channel->update([
            'is_enabled'  => $request->has('is_enabled'),
            'credentials' => $credentials,
        ]);

        // Audit log (mask sensitive values)
        \Log::info('Payment channel credentials updated', [
            'channel_id'   => $channel->id,
            'channel_slug' => $channel->slug,
            'admin_id'     => auth()->id(),
            'changed_keys' => array_keys($credentials),
        ]);

        return back()->with('success', ucfirst($channel->name) . ' payment channel updated successfully');
    }

    /**
     * Get allowed credential keys for a payment channel
     */
    private function getAllowedCredentialKeys(string $slug): array
    {
        $allowedCredentials = [
            'paystack'  => ['secret_key', 'public_key'],
            'stripe'    => ['secret_key', 'publishable_key'],
            'flutterwave' => ['secret_key', 'public_key'],
            'monnify'   => ['api_key', 'secret_key'],
        ];

        return $allowedCredentials[$slug] ?? [];
    }

    /**
     * Get validation rules for credentials based on channel type
     */
    private function getCredentialRules(string $slug): array
    {
        $rules = [
            'paystack'  => [
                'credentials.secret_key'   => 'nullable|string|max:255',
                'credentials.public_key'   => 'nullable|string|max:255',
            ],
            'stripe'    => [
                'credentials.secret_key'   => 'nullable|string|max:255',
                'credentials.publishable_key' => 'nullable|string|max:255',
            ],
            'flutterwave' => [
                'credentials.secret_key'   => 'nullable|string|max:255',
                'credentials.public_key'   => 'nullable|string|max:255',
            ],
            'monnify'   => [
                'credentials.api_key'      => 'nullable|string|max:255',
                'credentials.secret_key'   => 'nullable|string|max:255',
            ],
        ];

        return $rules[$slug] ?? [];
    }

    private function calculateMonthlyRevenue()
    {
        return DB::table('payments')
            ->where('status', 'success')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('amount');
    }

    private function calculateTotalRevenue()
    {
        return DB::table('payments')
            ->where('status', 'success')
            ->sum('amount');
    }

    public function upgradePageSettings()
    {
        $settings = [
            'header_title' => \App\Models\UpgradePageSetting::get('header_title', 'Choose Your Plan'),
            'header_description' => \App\Models\UpgradePageSetting::get('header_description', 'All plans include access to IntegrityScan\'s core platform'),
            'yearly_savings_text' => \App\Models\UpgradePageSetting::get('yearly_savings_text', 'Save 20% yearly'),
            'show_comparison_table' => \App\Models\UpgradePageSetting::get('show_comparison_table', '1'),
            'show_faq_section' => \App\Models\UpgradePageSetting::get('show_faq_section', '1'),
            'faq_items' => \App\Models\UpgradePageSetting::getFaqItems(),
        ];

        return view('admin.upgrade-settings', compact('settings'));
    }

    public function updateUpgradePageSettings(Request $request)
    {
        $request->validate([
            'header_title' => 'required|string|max:255',
            'header_description' => 'required|string|max:500',
            'yearly_savings_text' => 'required|string|max:100',
            'show_comparison_table' => 'boolean',
            'show_faq_section' => 'boolean',
            'faq_items' => 'nullable|array',
            'faq_items.*.question' => 'required_with:faq_items|string|max:255',
            'faq_items.*.answer' => 'required_with:faq_items|string|max:1000',
        ]);

        \App\Models\UpgradePageSetting::set('header_title', $request->header_title);
        \App\Models\UpgradePageSetting::set('header_description', $request->header_description);
        \App\Models\UpgradePageSetting::set('yearly_savings_text', $request->yearly_savings_text);
        \App\Models\UpgradePageSetting::set('show_comparison_table', $request->has('show_comparison_table') ? '1' : '0');
        \App\Models\UpgradePageSetting::set('show_faq_section', $request->has('show_faq_section') ? '1' : '0');

        if ($request->has('faq_items') && is_array($request->faq_items)) {
            $faqItems = array_filter($request->faq_items, fn($item) => !empty($item['question']) && !empty($item['answer']));
            \App\Models\UpgradePageSetting::setFaqItems(array_values($faqItems));
        }

        return back()->with('success', 'Upgrade page settings updated successfully');
    }

    public function supportMessages()
    {
        $messages = \App\Models\SupportMessage::latest()->paginate(20);
        $stats = [
            'total' => \App\Models\SupportMessage::count(),
            'open' => \App\Models\SupportMessage::where('status', 'open')->count(),
            'in_progress' => \App\Models\SupportMessage::where('status', 'in_progress')->count(),
            'resolved' => \App\Models\SupportMessage::where('status', 'resolved')->count(),
        ];

        return view('admin.support', compact('messages', 'stats'));
    }

    public function showSupportMessage(\App\Models\SupportMessage $message)
    {
        return view('admin.support-show', compact('message'));
    }

    public function replySupportMessage(Request $request, \App\Models\SupportMessage $message)
    {
        $request->validate([
            'admin_reply' => 'required|string|min:5|max:5000',
            'action' => 'required|in:reply,resolve',
        ]);

        $message->markAsResolved($request->admin_reply);

        try {
            Mail::to($message->email)->send(new \App\Mail\SupportReplyReceived($message));
        } catch (\Exception $e) {
            \Log::error('Failed to send support reply email: ' . $e->getMessage());
        }

        return back()->with('success', 'Reply sent successfully');
    }

    public function updateSupportMessageStatus(Request $request, \App\Models\SupportMessage $message)
    {
        $request->validate(['status' => 'required|in:open,in_progress,resolved,closed']);

        $message->update(['status' => $request->status]);

        return back()->with('success', 'Status updated successfully');
    }
}
