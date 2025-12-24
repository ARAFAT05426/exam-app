<?php

use Livewire\Volt\Component;
use App\Models\Package;
use App\Models\SiteSetting;
use App\Services\PaymentService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

new class extends Component {
    public Package $package;
    public SiteSetting $setting;

    /**
     * Mount the component with props
     */
    public function mount(Package $package, SiteSetting $setting)
    {
        $this->package = $package;
        $this->setting = $setting;
    }

    /**
     * ---------------------------------------------------------------------
     *  STRIPE PAYMENT
     * ---------------------------------------------------------------------
     */
    public function stripe(PaymentService $payment)
    {
        try {
            Log::info('Stripe payment attempt', [
                'package_id' => $this->package->id,
                'amount' => $this->package->price,
                'currency' => $this->setting->currency ?? 'USD',
            ]);

            $result = $payment->stripe_checkout(
                amount: $this->package->price,
                currency: $this->setting->currency ?? 'USD',
                package_name: $this->package->name,
                options: [
                    'success_url' => route('success') . '?package_id=' . $this->package->id . '&session_id={CHECKOUT_SESSION_ID}',
                    'cancel_url' => route('failed'),
                    'metadata' => ['package_id' => $this->package->id],
                ],
            );

            if (!$result->success) {
                Log::warning('Stripe payment failed', ['message' => $result->message]);
                return $this->dispatch('alert', [
                    'type' => 'warning',
                    'message' => $result->message ?? 'Stripe failed to initialize.',
                ]);
            }

            Log::info('Stripe checkout session created', ['session_id' => $result->transactionId]);
            return redirect()->away($result->data['checkout_url']);
        } catch (\Exception $e) {
            Log::error('Stripe payment exception', ['error' => $e->getMessage()]);
            return $this->dispatch('alert', [
                'type' => 'warning',
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * ---------------------------------------------------------------------
     *  PAYPAL PAYMENT
     * ---------------------------------------------------------------------
     */
    public function paypal(PaymentService $payment)
    {
        try {
            Log::info('PayPal payment attempt', [
                'package_id' => $this->package->id,
                'amount' => $this->package->price,
                'currency' => $this->setting->currency ?? 'USD',
            ]);

            $result = $payment->paypal_order(
                amount: $this->package->price,
                currency: $this->setting->currency ?? 'USD',
                package_name: $this->package->name,
                options: [
                    'success_url' => route('success', ['package_id' => $this->package->id]),
                    'cancel_url' => route('failed'),
                ],
            );

            if (!$result->success) {
                Log::warning('PayPal payment failed', ['message' => $result->message]);
                return $this->dispatch('alert', [
                    'type' => 'warning',
                    'message' => $result->message ?? 'PayPal failed to initialize.',
                ]);
            }

            Log::info('PayPal order created', ['order_id' => $result->transactionId]);
            return redirect()->away($result->data['approval_url']);
        } catch (\Exception $e) {
            Log::error('PayPal payment exception', ['error' => $e->getMessage()]);
            return $this->dispatch('alert', [
                'type' => 'warning',
                'message' => $e->getMessage(),
            ]);
        }
    }
}; ?>

<div x-cloak x-data="{ payment_btn: false }" class="mt-5">
    <!-- Koop knop -->
    <button x-show="!payment_btn" @click="payment_btn = true"
        class="w-full py-3.5 bg-primary text-white md:text-lg tracking-widest font-semibold rounded shadow-xl transition-all">
        Koop
    </button>

    <!-- Betaalopties -->
    <div x-cloak x-show="payment_btn" class="mt-5 flex flex-col gap-3.5" x-transition>

        <!-- Stripe / iDEAL -->
        <button wire:click="stripe"
            class="w-full py-3.5 flex-center gap-2.5 bg-[#6772E5] text-white font-semibold md:text-lg rounded shadow-xl hover:bg-[#5469d4] transition-all">
            <!-- Stripe SVG -->
            <svg fill="currentColor" viewBox="0 0 32 32" class="size-6">
                <path
                    d="M13.706 9.663c0-1.394 1.162-1.931 3.025-1.931 2.713 0 6.156 0.831 8.869 2.294v-8.393c-2.956-1.181-5.906-1.631-8.863-1.631-7.231 0-12.050 3.775-12.050 10.087 0 9.869 13.55 8.269 13.55 12.525 0 1.65-1.431 2.181-3.419 2.181-2.95 0-6.763-1.219-9.756-2.844v8.031c3.079 1.329 6.396 2.017 9.75 2.025 7.413 0 12.519-3.188 12.519-9.6 0-10.637-13.625-8.731-13.625-12.744z">
                </path>
            </svg>
            Betalen met iDEAL
        </button>

        <!-- PayPal -->
        <button wire:click="paypal"
            class="w-full py-3.5 flex-center gap-2.5 bg-[#003087] text-white font-semibold md:text-lg rounded shadow-xl hover:bg-[#001f5f] transition-all">
            <!-- PayPal SVG -->
            <svg fill="currentColor" viewBox="0 0 32 32" class="size-6">
                <path
                    d="M9.961 26.732h-6.739c-0.273 0-0.536-0.12-0.711-0.334s-0.246-0.487-0.197-0.76l4.321-23.505c0.257-1.285 1.313-2.139 2.637-2.139h10.371c4.168 0 6.974 2.664 6.974 6.63 0 3.999-2.757 11.465-9.392 11.465h-4.535l-1.827 7.926c-0.098 0.421-0.47 0.717-0.903 0.717z">
                </path>
            </svg>
            Betalen met PayPal
        </button>

    </div>
</div>