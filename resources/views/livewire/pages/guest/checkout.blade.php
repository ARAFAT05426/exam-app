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
    <!-- Purchase Button -->
    <button x-show="!payment_btn" @click="payment_btn = true"
        class="w-full py-3.5 bg-primary text-white md:text-lg tracking-widest font-semibold rounded shadow-xl transition-all">
        PURCHASE NOW
    </button>

    <!-- Payment Options -->
    <div x-cloak x-show="payment_btn" class="mt-5 flex flex-col gap-3.5" x-transition>
        <!-- Stripe Button -->
        <button wire:click="stripe"
            class="w-full py-3.5 flex-center gap-2.5 bg-[#6772E5] text-white font-semibold md:text-lg rounded shadow-xl hover:bg-[#5469d4] transition-all">
            <!-- Stripe SVG -->
            <svg fill="currentColor" viewBox="0 0 32 32" class="size-6">
                <path
                    d="M13.706 9.663c0-1.394 1.162-1.931 3.025-1.931 2.713 0 6.156 0.831 8.869 2.294v-8.393c-2.956-1.181-5.906-1.631-8.863-1.631-7.231 0-12.050 3.775-12.050 10.087 0 9.869 13.55 8.269 13.55 12.525 0 1.65-1.431 2.181-3.419 2.181-2.95 0-6.763-1.219-9.756-2.844v8.031c3.079 1.329 6.396 2.017 9.75 2.025 7.413 0 12.519-3.188 12.519-9.6 0-10.637-13.625-8.731-13.625-12.744z">
                </path>
            </svg>
            Pay with IDeal
        </button>

        <!-- PayPal Button -->
        <button wire:click="paypal"
            class="w-full py-3.5 flex-center gap-2.5 bg-[#003087] text-white font-semibold md:text-lg rounded shadow-xl hover:bg-[#001f5f] transition-all">
            <!-- PayPal SVG -->
            <svg fill="currentColor" viewBox="0 0 32 32" class="size-6">
                <path
                    d="M9.961 26.732h-6.739c-0.273 0-0.536-0.12-0.711-0.334s-0.246-0.487-0.197-0.76l4.321-23.505c0.257-1.285 1.313-2.139 2.637-2.139h10.371c4.168 0 6.974 2.664 6.974 6.63 0 3.999-2.757 11.465-9.392 11.465h-4.535l-1.827 7.926c-0.098 0.421-0.47 0.717-0.903 0.717zM4.332 24.889l4.896-0 1.822-7.926c0.098-0.421 0.47-0.717 0.903-0.717h5.273c5.268 0 7.543-6.367 7.543-9.616 0-2.948-1.964-4.781-5.125-4.781h-10.371c-0.257 0-0.711 0.082-0.82 0.64zM13.161 32.005l-6.739 0c-0.274 0-0.531-0.12-0.706-0.328s-0.252-0.487-0.202-0.755l0.864-4.923c0.088-0.503 0.563-0.837 1.067-0.749s0.837 0.569 0.749 1.067l-0.673 3.84h4.896l1.745-8.003c0.093-0.427 0.47-0.728 0.903-0.728h5.273c5.268 0 7.543-6.367 7.543-9.616 0-2.117-0.892-3.577-2.642-4.338-0.465-0.202-0.684-0.749-0.476-1.214 0.202-0.47 0.749-0.684 1.214-0.481 2.418 1.050 3.752 3.195 3.752 6.034 0 3.999-2.757 11.465-9.392 11.465h-4.529l-1.745 8.003c-0.093 0.427-0.47 0.728-0.903 0.728h0zM14.37 12.909h-1.816c-0.274 0-0.531-0.12-0.711-0.334-0.175-0.208-0.252-0.487-0.202-0.755l1.214-6.739c0.077-0.438 0.46-0.76 0.908-0.76h2.937c1.11 0 1.997 0.356 2.56 1.023 0.613 0.728 0.815 1.761 0.596 3.080-0.443 3.134-2.084 4.485-5.486 4.485zM13.659 11.060l0.711-0c2.746 0 3.391-0.985 3.665-2.921 0.088-0.542 0.126-1.236-0.18-1.603-0.257-0.306-0.771-0.366-1.154-0.366h-2.166l-0.875 4.89z">
                </path>
            </svg>
            Pay with PayPal
        </button>
    </div>
</div>
