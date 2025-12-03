<?php

use Livewire\Volt\Component;
use Illuminate\Validation\Rule;
use App\Models\Subscription;
use App\Models\User;
use App\Models\Package;

new class extends Component {
    // The subscription model instance from route-model-binding
    public Subscription $subscription;

    // Relations
    public int $user_id;
    public int $package_id;

    // Core info
    public string $status = 'active';
    public float $price = 0.0;
    public string $billing_interval = 'one_time';

    // Payment info
    public ?string $payment_id = null;
    public ?string $payment_method = null;

    // Metadata
    public ?string $notes = null;

    /**
     * Mount the component with the subscription data.
     */
    public function mount(Subscription $subscription): void
    {
        $this->subscription = $subscription;

        // Populate all public properties from the model
        $this->user_id = $subscription->user_id;
        $this->package_id = $subscription->package_id;
        $this->status = $subscription->status;
        $this->price = $subscription->price;
        $this->billing_interval = $subscription->billing_interval;
        $this->payment_id = $subscription->payment_id;
        $this->payment_method = $subscription->payment_method;
        $this->notes = $subscription->notes;
    }

    /**
     * Get validation rules that apply to the request.
     */
    protected function rules(): array
    {
        return [
            // Relations
            'user_id' => ['required', 'exists:users,id'],
            'package_id' => ['required', 'exists:packages,id'],

            // Core info
            'status' => ['required', 'string', 'max:30', Rule::in(['pending', 'active', 'trialing', 'canceled', 'expired', 'past_due'])],
            'price' => ['required', 'numeric', 'min:0'],
            'billing_interval' => ['nullable', 'string', 'max:20', Rule::in(['one_time', 'monthly', 'yearly', 'lifetime'])],

            // Payment info
            'payment_id' => ['nullable', 'string', 'max:255'],
            'payment_method' => ['nullable', 'string', 'max:255'],

            // Metadata
            'notes' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * Update the subscription.
     */
    public function update()
    {
        try {
            $validated = $this->validate();

            // The `invoice_data` is intentionally not included in the update payload
            // to prevent accidental overwriting of data from payment gateways.
            $this->subscription->update($validated);

            session()->flash('success', 'Subscription updated successfully!');
            return redirect()->route('admin.subscriptions.index'); // Adjust route name as needed
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'message' => 'Please fix validation errors and try again.',
            ]);
            throw $e;
        } catch (\Throwable $e) {
            \Log::error('Subscription update failed', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            $this->dispatch('alert', [
                'type' => 'error',
                'message' => 'Something went wrong. Please try again later.',
            ]);
        }
    }
};
?>

<section>
    @foreach (['success', 'error', 'info', 'warning'] as $msg)
        @if (session()->has($msg))
            <x-common.flash-message timeout="1500" :type="$msg" :message="session($msg)" />
        @endif
    @endforeach

    <form wire:submit.prevent="update">
        {{-- Basic Subscription Information --}}
        <x-common.widget class="bg-background pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Subscription Information</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">

                {{-- Relations --}}
                <x-fields.select-field name="user_id" label="User" model="user_id" :required="true" :options="App\Models\User::orderBy('name')
                    ->get(['id', 'name'])
                    ->map(fn($user) => ['value' => $user->id, 'label' => $user->name])
                    ->toArray()"
                    :error="$errors->first('user_id')" />
                <x-fields.select-field name="package_id" label="Package" model="package_id" :required="true"
                    :options="App\Models\Package::orderBy('name')
                        ->get(['id', 'name'])
                        ->map(fn($package) => ['value' => $package->id, 'label' => $package->name])
                        ->toArray()" :error="$errors->first('package_id')" />

                {{-- Core Info --}}
                <x-fields.select-field name="status" label="Status" model="status" :options="[
                    ['value' => 'pending', 'label' => 'Pending'],
                    ['value' => 'active', 'label' => 'Active'],
                    ['value' => 'trialing', 'label' => 'Trialing'],
                    ['value' => 'canceled', 'label' => 'Canceled'],
                    ['value' => 'expired', 'label' => 'Expired'],
                    ['value' => 'past_due', 'label' => 'Past Due'],
                ]" :required="true"
                    :error="$errors->first('status')" />
                <x-fields.numeric-field name="price" label="Price" model="price" type="number" step="any"
                    :required="true" :error="$errors->first('price')" />
                {{-- <x-fields.select-field name="billing_interval" label="Billing Interval" model="billing_interval"
                    :options="[
                        ['value' => 'one_time', 'label' => 'One Time'],
                        ['value' => 'monthly', 'label' => 'Monthly'],
                        ['value' => 'yearly', 'label' => 'Yearly'],
                        ['value' => 'lifetime', 'label' => 'Lifetime'],
                    ]" :required="true" :error="$errors->first('billing_interval')" /> --}}

                {{-- Payment Info --}}
                <x-fields.text-field name="payment_method" label="Payment Method" model="payment_method"
                    placeholder="e.g., Stripe, PayPal" :error="$errors->first('payment_method')" />
                <x-fields.text-field name="payment_id" label="Gateway Transaction ID" model="payment_id"
                    placeholder="e.g., ch_1A2b3C4d5e6f" :error="$errors->first('payment_id')" />

                {{-- Metadata --}}
                <div class="col-span-1 md:col-span-2">
                    <x-fields.textarea-field name="notes" label="Notes" model="notes" rows="3"
                        :error="$errors->first('notes')" />
                </div>

            </div>
        </x-common.widget>

        <button type="submit" class="w-full btn-primary px-5 py-2.5">
            Update Subscription
        </button>
    </form>
</section>
