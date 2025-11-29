<?php

namespace App\Services;

use PayPalCheckoutSdk\Orders\OrdersCreateRequest;
use PayPalCheckoutSdk\Orders\OrdersCaptureRequest;
use PayPalCheckoutSdk\Core\ProductionEnvironment;
use PayPalCheckoutSdk\Core\SandboxEnvironment;
use PayPalCheckoutSdk\Core\PayPalHttpClient;
use Illuminate\Support\Facades\Cache;
use App\Models\PaymentGateway;
use Stripe\Stripe;
use Stripe\Checkout\Session;

class PaymentService
{
    protected PaymentGateway $gateway;

    public function __construct()
    {
        // Load gateway settings from DB (cached forever)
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
        string $productName,
        array $options = []
    ): PaymentResult {
        try {
            $credentials = $this->gateway->getCredentials('stripe');
            if (!$credentials) {
                return new PaymentResult(false, null, 'Stripe not configured.');
            }

            Stripe::setApiKey($credentials['secret_key']);

            $session = Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => strtolower($currency),
                        'product_data' => [
                            'name' => $productName,
                        ],
                        'unit_amount' => (int) round($amount * 100),
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => $options['success_url'] ?? route('payment.success'),
                'cancel_url' => $options['cancel_url'] ?? route('payment.cancel'),
                'metadata' => $options['metadata'] ?? [],
            ]);

            return new PaymentResult(true, $session->id, 'Stripe session created.', [
                'checkout_url' => $session->url,
            ]);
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
        string $packageName,
        array $options = []
    ): PaymentResult {
        try {
            $credentials = $this->gateway->getCredentials('paypal');
            if (!$credentials) {
                return new PaymentResult(false, null, 'PayPal not configured.');
            }

            $client = $this->paypalClient($credentials, $this->gateway->paypal_mode);

            $request = new OrdersCreateRequest();
            $request->prefer('return=representation');

            $request->body = [
                'intent' => 'CAPTURE',
                'purchase_units' => [[
                    'description' => $packageName,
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

            // Extract approval link
            $approvalUrl = collect($response->result->links)
                ->firstWhere('rel', 'approve')
                ->href ?? null;

            if (!$approvalUrl) {
                return new PaymentResult(false, null, 'PayPal approval URL missing.');
            }

            return new PaymentResult(true, $response->result->id, 'PayPal order created.', [
                'approval_url' => $approvalUrl,
            ]);
        } catch (\Exception $e) {
            return new PaymentResult(false, null, $e->getMessage());
        }
    }

    /**
     * ---------------------------------------------------------------------
     *  PAYPAL — CAPTURE ORDER
     * ---------------------------------------------------------------------
     */
    public function capturePaypalOrder(string $orderId): PaymentResult
    {
        try {
            $credentials = $this->gateway->getCredentials('paypal');
            if (!$credentials) {
                return new PaymentResult(false, null, 'PayPal not configured.');
            }

            $client = $this->paypalClient($credentials, $this->gateway->paypal_mode);

            $response = $client->execute(new OrdersCaptureRequest($orderId));

            $completed = $response->result->status === 'COMPLETED';

            return new PaymentResult(
                $completed,
                $response->result->id,
                $completed ? 'PayPal payment successful.' : "PayPal status: {$response->result->status}",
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
    private function paypalClient(array $credentials, string $mode): PayPalHttpClient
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
