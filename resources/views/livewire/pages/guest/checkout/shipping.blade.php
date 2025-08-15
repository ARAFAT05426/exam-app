<?php

use Livewire\Volt\Component;

new class extends Component {
    public string $shipping_country = 'Bangladesh';
    public string $shipping_city = '';
    public string $shipping_state = '';
    public string $shipping_postcode = '';
    public string $shipping_address = '';

    public function mount($shipping_country = 'Bangladesh', $shipping_city = '', $shipping_state = '', $shipping_postcode = '', $shipping_address = '')
    {
        $this->shipping_country = $shipping_country;
        $this->shipping_city = $shipping_city;
        $this->shipping_state = $shipping_state;
        $this->shipping_postcode = $shipping_postcode;
        $this->shipping_address = $shipping_address;
    }

    public function updated($propertyName)
    {
        $this->dispatch('shipping-updated', [
            'country' => $this->shipping_country,
            'city' => $this->shipping_city,
            'state' => $this->shipping_state,
            'postcode' => $this->shipping_postcode,
            'address' => $this->shipping_address,
        ]);
    }

    public function rules()
    {
        return [
            'shipping_country' => 'required|string|max:100',
            'shipping_city' => 'required|string|max:100',
            'shipping_state' => 'nullable|string|max:100',
            'shipping_postcode' => 'nullable|string|max:20',
            'shipping_address' => 'required|string|max:255',
        ];
    }

    public function validationAttributes()
    {
        return [
            'shipping_country' => 'country',
            'shipping_city' => 'city',
            'shipping_state' => 'state/province',
            'shipping_postcode' => 'ZIP/postal code',
            'shipping_address' => 'street address',
        ];
    }
}; ?>

<x-common.widget class="py-5 space-y-5 border-0.25">
    <x-slot name="title">
        <h2 class="px-2.5 md:px-3.5 lg:px-5 h4">Shipping Address</h2>
    </x-slot>

    <div class="px-2.5 md:px-3.5 lg:px-5 grid grid-cols-2 gap-3.5">
        <x-fields.text-field name="shipping_country" label="Country" wire:model.blur="shipping_country" required
            :error="$errors->first('shipping_country')" />

        <x-fields.text-field name="shipping_state" label="State/Province" wire:model.blur="shipping_state"
            :error="$errors->first('shipping_state')" />

        <x-fields.text-field name="shipping_city" label="City" wire:model.blur="shipping_city" required
            :error="$errors->first('shipping_city')" />

        <x-fields.text-field name="shipping_postcode" label="ZIP/Postal Code" wire:model.blur="shipping_postcode"
            :error="$errors->first('shipping_postcode')" />

        <x-fields.text-field class="col-span-1 md:col-span-2" name="shipping_address" label="Street Address"
            wire:model.blur="shipping_address" required :error="$errors->first('shipping_address')" />
    </div>
</x-common.widget>
