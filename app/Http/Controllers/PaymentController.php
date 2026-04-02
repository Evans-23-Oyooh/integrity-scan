<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\SubscriptionPlan;
use App\Rules\ValidationRules;
use App\Services\BillingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    protected $billingService;

    public function __construct(BillingService $billingService)
    {
        $this->billingService = $billingService;
    }

    /**
     * Initialize payment with validation
     */
    public function initializePayment(Request $request)
    {
        $user = auth()->user();
        
        try {
            // Validate input
            $validated = $request->validate(
                ValidationRules::paymentInitialize(),
                ValidationRules::messages()
            );

            // Get plan
            $plan = SubscriptionPlan::where('slug', $validated['plan'])
                ->where('is_active', true)
                ->firstOrFail();

            // Get secret key
            $secretKey = config('services.paystack.secret_key');
            if (!$secretKey) {
                Log::error('Paystack secret key not configured');
                return back()->with('error', 'Payment gateway not configured. Please contact support.');
            }

            $reference = 'IS-' . strtoupper(uniqid());
            $billingPeriod = $request->input('billing_period', 'monthly');
            
            // Validate billing period
            if (!in_array($billingPeriod, ['monthly', 'yearly'])) {
                return back()->with('error', 'Invalid billing period.');
            }
            
            $isYearly = $billingPeriod === 'yearly';
            $amount = $isYearly ? ($plan->price * 12 * 0.8) : $plan->price;
            $amountInCents = (int)($amount * 100);

            // Create payment record first
            $payment = Payment::create([
                'user_id' => $user->id,
                'reference' => $reference,
                'plan' => $plan->slug,
                'amount' => $amount,
                'currency' => 'KES',
                'status' => 'pending',
                'billing_period' => $billingPeriod,
            ]);

            // Validate email format
            if (!filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
                Log::error('Invalid user email', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                ]);
                return back()->with('error', 'Your email address is invalid. Please update your profile.');
            }

            // Prepare payload
            $payload = [
                'email' => trim($user->email),
                'amount' => $amountInCents,
                'reference' => $reference,
                'currency' => 'KES',
                'callback_url' => route('payment.callback'),
            ];

            Log::info('Initiating Paystack payment', [
                'payment_id' => $payment->id,
                'amount' => $amount,
                'plan' => $plan->slug,
            ]);

            // Call Paystack API
            $response = Http::withToken($secretKey)
                ->timeout(15)
                ->post('https://api.paystack.co/transaction/initialize', $payload);

            $responseData = $response->json();

            Log::info('Paystack API response', [
                'http_status' => $response->status(),
            ]);

            if (!$response->successful()) {
                Log::error('Paystack HTTP error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                return back()->with('error', 'Payment gateway error. Please try again.');
            }

            if (!isset($responseData['status']) || !$responseData['status']) {
                Log::error('Paystack returned error', [
                    'message' => $responseData['message'] ?? 'Unknown error',
                    'response' => $responseData,
                ]);
                return back()->with('error', 'Payment initialization failed: ' . ($responseData['message'] ?? 'Unknown error'));
            }

            if (!isset($responseData['data']['authorization_url'])) {
                Log::error('Paystack missing authorization URL', ['response' => $responseData]);
                return back()->with('error', 'Payment gateway error. Please try again.');
            }

            Log::info('Payment initialized successfully', [
                'payment_id' => $payment->id,
                'user_id' => $user->id,
                'plan' => $plan->slug,
            ]);

            return redirect($responseData['data']['authorization_url']);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors());
        } catch (\Exception $e) {
            Log::error('Payment initialization exception', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return back()->with('error', 'Could not initialize payment. Please try again.');
        }
    }

    /**
     * Handle Paystack callback
     */
    public function handleCallback(Request $request)
    {
        $reference = $request->query('reference') ?? $request->query('trxref');

        if (!$reference) {
            Log::warning('Payment callback missing reference');
            return redirect()->route('upgrade')->with('error', 'Invalid payment reference.');
        }

        $secretKey = config('services.paystack.secret_key');
        if (!$secretKey) {
            Log::error('Paystack secret key not configured in callback');
            return redirect()->route('upgrade')->with('error', 'Payment gateway error.');
        }

        // Verify Paystack webhook signature to prevent forged callbacks
        $paystackSignature = $request->header('x-paystack-signature');
        if ($paystackSignature) {
            $computedSignature = hash_hmac('sha512', $request->getContent(), $secretKey);
            if (!hash_equals($computedSignature, $paystackSignature)) {
                Log::warning('Invalid Paystack webhook signature', ['reference' => $reference]);
                return redirect()->route('upgrade')->with('error', 'Invalid payment signature.');
            }
        }

        try {
            // Check for idempotency - prevent duplicate processing
            $payment = Payment::where('reference', $reference)->first();
            if ($payment && $payment->status !== 'pending') {
                Log::warning('Duplicate payment callback attempt', ['reference' => $reference]);
                return redirect()->route('upgrade')->with('info', 'Payment already processed.');
            }

            // Verify transaction
            $response = Http::withToken($secretKey)
                ->timeout(15)
                ->get("https://api.paystack.co/transaction/verify/{$reference}");

            $responseData = $response->json();

            Log::info('Paystack verification response', [
                'reference' => $reference,
                'http_status' => $response->status(),
            ]);

            if (!$response->successful()) {
                Log::error('Paystack verification HTTP error', [
                    'status' => $response->status(),
                    'reference' => $reference,
                ]);
                return redirect()->route('upgrade')->with('error', 'Payment verification failed.');
            }

            if (!isset($responseData['status']) || !$responseData['status']) {
                Log::error('Paystack verification returned error', [
                    'reference' => $reference,
                ]);
                return redirect()->route('upgrade')->with('error', 'Payment verification failed.');
            }

            $data = $responseData['data'];
            $payment = Payment::where('reference', $reference)->first();

            if (!$payment) {
                Log::warning('Payment record not found', ['reference' => $reference]);
                return redirect()->route('upgrade')->with('error', 'Payment record not found.');
            }

            // Verify amount matches
            $expectedAmount = (int)($payment->amount * 100);
            $actualAmount = $data['amount'] ?? 0;
            if ($expectedAmount !== $actualAmount) {
                Log::error('Payment amount mismatch', [
                    'reference' => $reference,
                    'expected' => $expectedAmount,
                    'actual' => $actualAmount,
                ]);
                $payment->update(['status' => 'failed']);
                return redirect()->route('upgrade')->with('error', 'Payment amount mismatch.');
            }

            if ($data['status'] === 'success') {
                $payment->update([
                    'status' => 'success',
                    'channel' => $data['channel'] ?? null,
                ]);

                // Use BillingService to upgrade plan with integrity checks
                $upgraded = $this->billingService->upgradePlan(
                    $payment->user,
                    $payment->plan,
                    $reference,
                    $payment->amount,
                    null,
                    $payment->billing_period ?? 'monthly'
                );

                if (!$upgraded) {
                    Log::error('Billing service upgrade failed', [
                        'payment_id' => $payment->id,
                        'user_id' => $payment->user_id,
                    ]);
                    return redirect()->route('upgrade')->with('error', 'Plan upgrade failed. Please contact support.');
                }

                Log::info('Payment successful and plan upgraded', [
                    'payment_id' => $payment->id,
                    'user_id' => $payment->user_id,
                    'plan' => $payment->plan,
                ]);

                $billingPeriod = $payment->billing_period ?? 'monthly';
                $periodLabel = $billingPeriod === 'yearly' ? 'year' : 'month';
                return redirect()->route('upgrade')
                    ->with('success', 'Payment successful! Your plan has been upgraded to ' . ucfirst($payment->plan) . ' (' . $periodLabel . ').');
            }

            $payment->update(['status' => 'failed']);

            Log::warning('Payment failed', [
                'payment_id' => $payment->id,
            ]);

            return redirect()->route('upgrade')->with('error', 'Payment was not successful. Please try again.');

        } catch (\Exception $e) {
            Log::error('Payment callback exception', [
                'reference' => $reference,
                'error' => $e->getMessage(),
            ]);
            return redirect()->route('upgrade')->with('error', 'Payment verification failed. Please contact support.');
        }
    }

    /**
     * Show payment history
     */
    public function history()
    {
        $payments = Payment::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('payment.history', compact('payments'));
    }

    /**
     * Test Paystack connection
     */
    public function testPaystack()
    {
        $secretKey = config('services.paystack.secret_key');
        
        if (!$secretKey) {
            return response()->json([
                'status' => false,
                'message' => 'Paystack secret key not configured',
            ], 500);
        }

        try {
            $response = Http::withToken($secretKey)
                ->timeout(10)
                ->get('https://api.paystack.co/bank');

            if ($response->successful()) {
                return response()->json([
                    'status' => true,
                    'message' => 'Paystack connection successful',
                    'data' => [
                        'banks_count' => count($response->json('data') ?? []),
                    ]
                ]);
            }

            return response()->json([
                'status' => false,
                'message' => 'Paystack API error: ' . $response->status(),
                'response' => $response->json(),
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Connection error: ' . $e->getMessage(),
            ], 500);
        }
    }
}
