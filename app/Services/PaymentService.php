<?php

namespace App\Services;

use PayPalCheckoutSdk\Orders\OrdersCreateRequest;
use PayPalCheckoutSdk\Orders\OrdersCaptureRequest;
use PayPalCheckoutSdk\Orders\OrdersGetRequest; // Add this
use PayPalCheckoutSdk\Core\ProductionEnvironment;
use PayPalCheckoutSdk\Core\SandboxEnvironment;
use PayPalCheckoutSdk\Core\PayPalHttpClient;
use Illuminate\Support\Facades\Cache;
use App\Models\PaymentGateway;
use Stripe\Checkout\Session;
use Stripe\Stripe;

class PaymentService
{
    protected PaymentGateway $gateway;

    public function __construct()
    {
        $this->gateway = Cache::rememberForever('payment_gateways', function () {
            return PaymentGateway::firstOrFail();
        });
    }

    /**
     * ---------------------------------------------------------------------
     *  STRIPE CHECKOUT
     * ---------------------------------------------------------------------
     */
    public function stripe_checkout(
        float $amount,
        string $currency,
        string $package_name,
        array $options = []
    ): PaymentResult {
        try {
            $mode = $this->gateway->stripe_mode ?? 'sandbox';

            $credentials = [
                'publishable_key' => $mode === 'live'
                    ? $this->gateway->stripe_live_publishable_key
                    : $this->gateway->stripe_sandbox_publishable_key,
                'secret_key' => $mode === 'live'
                    ? $this->gateway->stripe_live_secret_key
                    : $this->gateway->stripe_sandbox_secret_key,
            ];

            if (empty($credentials['secret_key'])) {
                return new PaymentResult(false, null, 'Stripe not configured.');
            }

            Stripe::setApiKey($credentials['secret_key']);

            // Ensure success_url includes session_id placeholder
            $success_url = $options['success_url'] ?? route('payment.success');
            if (!str_contains($success_url, '{CHECKOUT_SESSION_ID}')) {
                $success_url = rtrim($success_url, '/') . '?session_id={CHECKOUT_SESSION_ID}';
            }

            $session = Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => strtolower($currency),
                        'product_data' => ['name' => $package_name],
                        'unit_amount' => (int) round($amount * 100),
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => $success_url,
                'cancel_url' => $options['cancel_url'] ?? route('payment.cancel'),
                'metadata' => $options['metadata'] ?? [],
            ]);

            return new PaymentResult(true, $session->id, 'Stripe session created.', [
                'checkout_url' => $session->url,
                'mode' => $mode,
            ]);
        } catch (\Exception $e) {
            return new PaymentResult(false, null, $e->getMessage());
        }
    }


    /**
     * ---------------------------------------------------------------------
     *  STRIPE — VERIFY SESSION (Add this)
     * ---------------------------------------------------------------------
     */
    public function verify_stripe_session(string $sessionId): PaymentResult
    {
        try {
            $mode = $this->gateway->stripe_mode ?? 'sandbox';

            $secret_key = $mode === 'live'
                ? $this->gateway->stripe_live_secret_key
                : $this->gateway->stripe_sandbox_secret_key;

            if (empty($secret_key)) {
                return new PaymentResult(false, null, 'Stripe not configured.');
            }

            Stripe::setApiKey($secret_key);
            $session = Session::retrieve($sessionId);

            $isPaid = $session->payment_status === 'paid';

            return new PaymentResult(
                $isPaid,
                $session->payment_intent,
                $isPaid ? 'Payment verified.' : "Payment status: {$session->payment_status}",
                [
                    'session' => $session,
                    'amount_paid' => $session->amount_total / 100,
                    'currency' => $session->currency,
                    'metadata' => $session->metadata->toArray(),
                ]
            );
        } catch (\Exception $e) {
            return new PaymentResult(false, null, $e->getMessage());
        }
    }

    /**
     * ---------------------------------------------------------------------
     *  PAYPAL — CREATE ORDER
     * ---------------------------------------------------------------------
     */
    public function paypal_order(
        float $amount,
        string $currency,
        string $package_name,
        array $options = []
    ): PaymentResult {
        try {
            $mode = $this->gateway->paypal_mode ?? 'sandbox';

            $credentials = [
                'client_id' => $mode === 'live'
                    ? $this->gateway->paypal_live_client_id
                    : $this->gateway->paypal_sandbox_client_id,
                'client_secret' => $mode === 'live'
                    ? $this->gateway->paypal_live_client_secret
                    : $this->gateway->paypal_sandbox_client_secret,
            ];

            if (empty($credentials['client_id']) || empty($credentials['client_secret'])) {
                return new PaymentResult(false, null, 'PayPal not configured.');
            }

            $client = $this->paypal_client($credentials, $mode);

            $request = new OrdersCreateRequest();
            $request->prefer('return=representation');
            $request->body = [
                'intent' => 'CAPTURE',
                'purchase_units' => [[
                    'description' => $package_name,
                    'amount' => [
                        'value' => number_format($amount, 2, '.', ''),
                        'currency_code' => strtoupper($currency),
                    ],
                ]],
                'application_context' => [
                    'return_url' => $options['success_url'] ?? route('payment.success'),
                    'cancel_url' => $options['cancel_url'] ?? route('payment.cancel'),
                    'brand_name' => config('app.name'),
                    'landing_page' => 'NO_PREFERENCE',
                    'user_action' => 'PAY_NOW',
                ],
            ];

            $response = $client->execute($request);

            $approval_url = collect($response->result->links)
                ->firstWhere('rel', 'approve')
                ->href ?? null;

            if (!$approval_url) {
                return new PaymentResult(false, null, 'PayPal approval URL missing.');
            }

            return new PaymentResult(true, $response->result->id, 'PayPal order created.', [
                'approval_url' => $approval_url,
                'mode' => $mode,
            ]);
        } catch (\Exception $e) {
            return new PaymentResult(false, null, $e->getMessage());
        }
    }

    /**
     * ---------------------------------------------------------------------
     *  PAYPAL — CAPTURE ORDER (Keep existing, this is correct)
     * ---------------------------------------------------------------------
     */
    public function capture_paypal_order(string $orderId): PaymentResult
    {
        try {
            $mode = $this->gateway->paypal_mode ?? 'sandbox';

            $credentials = [
                'client_id' => $mode === 'live'
                    ? $this->gateway->paypal_live_client_id
                    : $this->gateway->paypal_sandbox_client_id,
                'client_secret' => $mode === 'live'
                    ? $this->gateway->paypal_live_client_secret
                    : $this->gateway->paypal_sandbox_client_secret,
            ];

            $client = $this->paypal_client($credentials, $mode);
            $response = $client->execute(new OrdersCaptureRequest($orderId));

            $completed = $response->result->status === 'COMPLETED';

            return new PaymentResult(
                $completed,
                $response->result->id,
                $completed ? 'PayPal payment successful.' : "PayPal status: {$response->result->status}",
                [
                    'order' => (array) $response->result,
                    'amount_paid' => $response->result->purchase_units[0]->amount->value ?? 0,
                    'currency' => $response->result->purchase_units[0]->amount->currency_code ?? 'USD',
                ]
            );
        } catch (\Exception $e) {
            return new PaymentResult(false, null, $e->getMessage());
        }
    }

    /**
     * ---------------------------------------------------------------------
     *  PAYPAL — GET ORDER DETAILS (Add this for verification without capture)
     * ---------------------------------------------------------------------
     */
    public function get_paypal_order(string $orderId): PaymentResult
    {
        try {
            $mode = $this->gateway->paypal_mode ?? 'sandbox';

            $credentials = [
                'client_id' => $mode === 'live'
                    ? $this->gateway->paypal_live_client_id
                    : $this->gateway->paypal_sandbox_client_id,
                'client_secret' => $mode === 'live'
                    ? $this->gateway->paypal_live_client_secret
                    : $this->gateway->paypal_sandbox_client_secret,
            ];

            $client = $this->paypal_client($credentials, $mode);
            $response = $client->execute(new OrdersGetRequest($orderId));

            $approved = $response->result->status === 'APPROVED';

            return new PaymentResult(
                $approved,
                $response->result->id,
                $approved ? 'Order approved.' : "Order status: {$response->result->status}",
                (array) $response->result
            );
        } catch (\Exception $e) {
            return new PaymentResult(false, null, $e->getMessage());
        }
    }

    /**
     * ---------------------------------------------------------------------
     *  PAYPAL CLIENT
     * ---------------------------------------------------------------------
     */
    private function paypal_client(array $credentials, string $mode): PayPalHttpClient
    {
        $env = $mode === 'sandbox'
            ? new SandboxEnvironment($credentials['client_id'], $credentials['client_secret'])
            : new ProductionEnvironment($credentials['client_id'], $credentials['client_secret']);

        return new PayPalHttpClient($env);
    }
}

class PaymentResult
{
    public function __construct(
        public bool $success,
        public ?string $transactionId = null,
        public ?string $message = null,
        public array $data = []
    ) {}
}
