<?php

use App\Models\PaymentGateway;
use Livewire\Volt\Component;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

new class extends Component {
    public PaymentGateway $paymentGateway;

    // ===== PAYPAL SETTINGS =====
    public string $paypal_mode = 'sandbox';
    public ?string $paypal_sandbox_client_id = null;
    public ?string $paypal_sandbox_client_secret = null;
    public ?string $paypal_live_client_id = null;
    public ?string $paypal_live_client_secret = null;

    // ===== STRIPE SETTINGS =====
    public string $stripe_mode = 'sandbox';
    public ?string $stripe_sandbox_publishable_key = null;
    public ?string $stripe_sandbox_secret_key = null;
    public ?string $stripe_live_publishable_key = null;
    public ?string $stripe_live_secret_key = null;

    public function mount(): void
    {
        $this->paymentGateway = PaymentGateway::firstOrCreate(
            ['provider' => 'gateways'],
            [
                'paypal_mode' => 'sandbox',
                'stripe_mode' => 'sandbox',
            ],
        );

        $this->fill($this->paymentGateway->toArray());
    }

    protected function rules(): array
    {
        return [
            // PayPal Settings
            'paypal_mode' => ['required', 'string', 'in:sandbox,live'],
            'paypal_sandbox_client_id' => ['required_if:paypal_mode,sandbox', 'string'],
            'paypal_sandbox_client_secret' => ['required_if:paypal_mode,sandbox', 'string'],
            'paypal_live_client_id' => ['required_if:paypal_mode,live', 'string'],
            'paypal_live_client_secret' => ['required_if:paypal_mode,live', 'string'],

            // Stripe Settings
            'stripe_mode' => ['required', 'string', 'in:sandbox,live'],
            'stripe_sandbox_publishable_key' => ['required_if:stripe_mode,sandbox', 'string'],
            'stripe_sandbox_secret_key' => ['required_if:stripe_mode,sandbox', 'string'],
            'stripe_live_publishable_key' => ['required_if:stripe_mode,live', 'string'],
            'stripe_live_secret_key' => ['required_if:stripe_mode,live', 'string'],
        ];
    }

    public function update()
    {
        try {
            $validated = $this->validate();

            $this->paymentGateway->update($validated);
            $this->refreshCache();

            session()->flash('success', 'Payment gateway settings updated successfully!');
            return redirect()->route('settings.payment-gateways');
        } catch (ValidationException $e) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'message' => 'Please fix validation errors and try again.',
            ]);
            throw $e;
        } catch (\Exception $e) {
            Log::error('Payment gateway settings update failed', ['error' => $e->getMessage()]);
            session()->flash('error', 'An error occurred while updating payment gateway settings.');
        }
    }

    private function refreshCache(): void
    {
        Cache::forget('payment_gateways');
        Cache::rememberForever('payment_gateways', fn() => $this->paymentGateway->fresh());
    }
};
?>

<section>
    @foreach (['success', 'error'] as $msg)
        @if (session()->has($msg))
            <x-common.flash-message timeout="1500" :type="$msg" :message="session($msg)" />
        @endif
    @endforeach

    <form wire:submit.prevent="update">
        {{-- PayPal Configuration --}}
        <x-common.widget class="bg-background pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4">PayPal Configuration</h3>
            </x-slot>
            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.select-field name="paypal_mode" label="Mode" model="paypal_mode" :value="$paypal_mode"
                    :options="[['value' => 'sandbox', 'label' => 'Sandbox'], ['value' => 'live', 'label' => 'Live']]" :required="true" :error="$errors->first('paypal_mode')" />
            </div>
        </x-common.widget>

        {{-- PayPal Sandbox Settings --}}
        <x-common.widget
            class="bg-background pb-5 mb-3.5 {{ $paypal_mode === 'sandbox' ? 'ring-4 ring-green-500' : '' }}">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 flex items-center justify-between">
                    <span>PayPal Sandbox Settings</span>
                    @if ($paypal_mode === 'sandbox')
                        <span class="text-xs font-semibold text-white bg-green-500 px-2 py-1.5 rounded-sm">ACTIVE</span>
                    @endif
                </h3>
            </x-slot>
            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.text-field name="paypal_sandbox_client_id" label="Sandbox Client ID"
                    model="paypal_sandbox_client_id" :required="$paypal_mode === 'sandbox'" :error="$errors->first('paypal_sandbox_client_id')" />

                <x-fields.text-field name="paypal_sandbox_client_secret" label="Sandbox Client Secret"
                    model="paypal_sandbox_client_secret" type="password" :required="$paypal_mode === 'sandbox'" :error="$errors->first('paypal_sandbox_client_secret')" />
            </div>
        </x-common.widget>

        {{-- PayPal Live Settings --}}
        <x-common.widget class="bg-background pb-5 mb-3.5 {{ $paypal_mode === 'live' ? 'ring-4 ring-green-500' : '' }}">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 flex items-center justify-between">
                    <span>PayPal Live Settings</span>
                    @if ($paypal_mode === 'live')
                        <span class="text-xs font-semibold text-white bg-green-500 px-2 py-1.5 rounded-sm">ACTIVE</span>
                    @endif
                </h3>
            </x-slot>
            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.text-field name="paypal_live_client_id" label="Live Client ID" model="paypal_live_client_id"
                    :required="$paypal_mode === 'live'" :error="$errors->first('paypal_live_client_id')" />

                <x-fields.text-field name="paypal_live_client_secret" label="Live Client Secret"
                    model="paypal_live_client_secret" type="password" :required="$paypal_mode === 'live'" :error="$errors->first('paypal_live_client_secret')" />
            </div>
        </x-common.widget>

        {{-- Stripe Configuration --}}
        <x-common.widget class="bg-background pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4">Stripe Configuration</h3>
            </x-slot>
            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.select-field name="stripe_mode" label="Mode" model="stripe_mode" :value="$stripe_mode"
                    :options="[
                        ['value' => 'sandbox', 'label' => 'Sandbox (Test)'],
                        ['value' => 'live', 'label' => 'Live'],
                    ]" :required="true" :error="$errors->first('stripe_mode')" />
            </div>
        </x-common.widget>

        {{-- Stripe Sandbox Settings --}}
        <x-common.widget
            class="bg-background pb-5 mb-3.5 {{ $stripe_mode === 'sandbox' ? 'ring-4 ring-green-500' : '' }}">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 flex items-center justify-between">
                    <span>Stripe Sandbox Settings</span>
                    @if ($stripe_mode === 'sandbox')
                        <span class="text-xs font-semibold text-white bg-green-500 px-2 py-1.5 rounded-sm">ACTIVE</span>
                    @endif
                </h3>
            </x-slot>
            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.text-field name="stripe_sandbox_publishable_key" label="Sandbox Publishable Key"
                    model="stripe_sandbox_publishable_key" :required="$stripe_mode === 'sandbox'" :error="$errors->first('stripe_sandbox_publishable_key')" />

                <x-fields.text-field name="stripe_sandbox_secret_key" label="Sandbox Secret Key"
                    model="stripe_sandbox_secret_key" type="password" :required="$stripe_mode === 'sandbox'" :error="$errors->first('stripe_sandbox_secret_key')" />
            </div>
        </x-common.widget>

        {{-- Stripe Live Settings --}}
        <x-common.widget class="bg-background pb-5 mb-3.5 {{ $stripe_mode === 'live' ? 'ring-4 ring-green-500' : '' }}">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 flex items-center justify-between">
                    <span>Stripe Live Settings</span>
                    @if ($stripe_mode === 'live')
                        <span class="text-xs font-semibold text-white bg-green-500 px-2 py-1.5 rounded-sm">ACTIVE</span>
                    @endif
                </h3>
            </x-slot>
            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.text-field name="stripe_live_publishable_key" label="Live Publishable Key"
                    model="stripe_live_publishable_key" :required="$stripe_mode === 'live'" :error="$errors->first('stripe_live_publishable_key')" />

                <x-fields.text-field name="stripe_live_secret_key" label="Live Secret Key"
                    model="stripe_live_secret_key" type="password" :required="$stripe_mode === 'live'" :error="$errors->first('stripe_live_secret_key')" />
            </div>
        </x-common.widget>

        {{-- Submit --}}
        <button type="submit" class="w-full btn-primary px-5 py-2.5 md:py-3.5">
            Update Payment Gateway Settings
        </button>
    </form>
</section>
