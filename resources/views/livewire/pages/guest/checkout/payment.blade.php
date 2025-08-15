<?php

use Livewire\Volt\Component;

new class extends Component {
    public string $payment_method = 'bkash';
    public string $notes = '';

    public array $paymentMethods = [
        [
            'id' => 'bkash',
            'name' => 'Bkash',
            'image' => '/images/bkash.png',
        ],
        [
            'id' => 'sslcommerz',
            'name' => 'SSLCommerz',
            'image' => '/images/sslcommerce.png',
        ],
        [
            'id' => 'cod',
            'name' => 'Cash on Delivery',
            'image' => 'https://images.vexels.com/media/users/3/199964/isolated/preview/ae782cab8ae7e722febb5869c09574cc-happy-delivery-boy-character.png',
        ],
    ];

    public function mount($payment_method = 'bkash', $notes = '')
    {
        $this->payment_method = $payment_method;
        $this->notes = $notes;
    }

    public function updated($propertyName)
    {
        $this->dispatch('payment-updated', $this->payment_method, $this->notes);
    }

    public function selectPaymentMethod($method)
    {
        $this->payment_method = $method;
        $this->dispatch('payment-updated', $this->payment_method, $this->notes);
    }

    public function rules()
    {
        return [
            'payment_method' => 'required|in:stripe,paypal,sslcommerz,bkash,cod',
            'notes' => 'nullable|string|max:500',
        ];
    }

    public function validationAttributes()
    {
        return [
            'payment_method' => 'payment method',
            'notes' => 'order notes',
        ];
    }
}; ?>

<div class="space-y-5">
    <!-- Payment Method -->
    <x-common.widget class="py-5 space-y-5 border-0.25">
        <x-slot name="title">
            <h2 class="px-2.5 md:px-3.5 lg:px-5 h4">Payment Method</h2>
        </x-slot>

        <div class="px-2.5 md:px-3.5 lg:px-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                @foreach ($paymentMethods as $method)
                    <div wire:key="payment-{{ $method['id'] }}" role="radio" tabindex="0"
                        aria-checked="{{ $payment_method === $method['id'] ? 'true' : 'false' }}"
                        wire:click="selectPaymentMethod('{{ $method['id'] }}')"
                        wire:keydown.enter="selectPaymentMethod('{{ $method['id'] }}')"
                        class="p-3.5 last:col-span-2 flex items-center gap-2.5 border-0.25 rounded-xs cursor-pointer hover:border-primary transition-all
                        {{ $payment_method === $method['id'] ? 'border-primary bg-primary/5' : '' }}">

                        <img src="{{ $method['image'] }}" alt="{{ $method['name'] }}"
                            class="w-14 h-12 object-contain flex-shrink-0">
                        <span class="text-sm font-medium">{{ $method['name'] }}</span>
                    </div>
                @endforeach
            </div>

            @error('payment_method')
                <div class="mt-2">
                    <span class="text-red-500 text-xs">{{ $message }}</span>
                </div>
            @enderror
        </div>
    </x-common.widget>

    <!-- Order Notes -->
    <x-common.widget class="py-5 space-y-5 border-0.25">
        <x-slot name="title">
            <h2 class="px-2.5 md:px-3.5 lg:px-5 h4">Order Notes (Optional)</h2>
        </x-slot>
        <div class="px-2.5 md:px-3.5 lg:px-5">
            <x-fields.textarea-field name="notes" label="Add any special instructions for your order"
                wire:model.blur="notes" rows="3" placeholder="e.g., Please leave at the front door"
                :error="$errors->first('notes')" />
        </div>
    </x-common.widget>
</div>
