<?php

use Livewire\Volt\Component;
use App\Models\Package;
use App\Models\SiteSetting;
use App\Services\PaymentService;
use Illuminate\Support\Facades\Cache;

new class extends Component {
    public Package $package;
    public $setting;

    /**
     * Mount the component and load site settings
     */
    public function mount()
    {
        $this->setting = $this->getSiteSettings();
    }

    /**
     * Get site settings with caching
     */
    private function getSiteSettings()
    {
        try {
            return Cache::rememberForever('site_settings', function () {
                return SiteSetting::firstOrCreate();
            });
        } catch (\Exception $e) {
            // Fallback to a new instance if query fails
            return new SiteSetting();
        }
    }

    /**
     * ---------------------------------------------------------------------
     *  STRIPE PAYMENT
     * ---------------------------------------------------------------------
     */
    public function stripe(PaymentService $payment)
    {
        try {
            $result = $payment->stripe_checkout(
                amount: $this->package->price,
                currency: $this->setting->currency ?? 'USD',
                productName: $this->package->name,
                options: [
                    'success_url' => route('about'),
                    'cancel_url' => route('contact'),
                    'metadata' => ['package_id' => $this->package->id],
                ],
            );

            if (!$result->success) {
                return $this->dispatch('alert', [
                    'type' => 'warning',
                    'message' => $result->message ?? 'Stripe failed to initialize.',
                ]);
            }

            return redirect()->away($result->data['checkout_url']);
        } catch (\Exception $e) {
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
            $result = $payment->paypal_order(
                amount: $this->package->price,
                currency: $this->setting->currency ?? 'USD',
                packageName: $this->package->name,
                options: [
                    'success_url' => route('about'),
                    'cancel_url' => route('contact'),
                ],
            );

            if (!$result->success) {
                return $this->dispatch('alert', [
                    'type' => 'warning',
                    'message' => $result->message ?? 'PayPal failed to initialize.',
                ]);
            }

            // Redirect to PayPal approval link
            return redirect()->away($result->data['approval_url']);
        } catch (\Exception $e) {
            return $this->dispatch('alert', [
                'type' => 'warning',
                'message' => $e->getMessage(),
            ]);
        }
    }
};
?>

<section class="py-6 sm:py-8 md:py-10 lg:py-12 xl:py-16">

    <div class="container space-y-5">
        <h2 class="h3 font-semibold">Complete Your Payment For {{ $package->name }}</h2>

        <p>{{ $package->description }}</p>

        <!-- Package Details -->
        @if ($package->features)
            <h3 class="h5 font-semibold">Features:</h3>
            <ul class="ml-1 list-decimal list-inside">
                @foreach ($package->features as $feature)
                    <li class="md:text-lg font-medium">{{ $feature }}</li>
                @endforeach
            </ul>
        @endif

        <h3 class="h5 font-semibold">
            Price: {{ $setting->currency_symbol ?? '$' }}{{ number_format($package->price, 2) }}
        </h3>

        <!-- Payment Buttons -->
        <div class="mt-5 flex flex-col gap-3.5">

            <button wire:click="stripe" class="w-full btn-secondary py-3.5">
                Pay with Stripe
            </button>

            <button wire:click="paypal" class="w-full btn-primary py-3.5">
                Pay with PayPal
            </button>

        </div>

        <p class="mt-3.5 text-sm text-center opacity-75">
            Your payment is secure and encrypted.
        </p>
    </div>

</section>
