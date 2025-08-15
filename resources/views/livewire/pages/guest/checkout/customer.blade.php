<?php

use Livewire\Volt\Component;

new class extends Component {
    public string $customer_name = '';
    public string $customer_email = '';
    public string $customer_phone = '+880';

    public function mount($customer_name = '', $customer_email = '', $customer_phone = '+880')
    {
        $this->customer_name = $customer_name;
        $this->customer_email = $customer_email;
        $this->customer_phone = $customer_phone;
    }

    public function updated($propertyName)
    {
        $this->dispatch('customer-updated', [
            'name' => $this->customer_name,
            'email' => $this->customer_email,
            'phone' => $this->customer_phone,
        ]);
    }

    public function rules()
    {
        return [
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
        ];
    }

    public function validationAttributes()
    {
        return [
            'customer_name' => 'full name',
            'customer_email' => 'email address',
            'customer_phone' => 'phone number',
        ];
    }
}; ?>

<x-common.widget class="py-5 space-y-5 border-0.25">
    <x-slot name="title">
        <h2 class="px-2.5 md:px-3.5 lg:px-5 h4">Customer Information</h2>
    </x-slot>

    <div class="px-2.5 md:px-3.5 lg:px-5 space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
            <x-fields.text-field name="customer_name" label="Full Name" wire:model.blur="customer_name" required
                :error="$errors->first('customer_name')" />

            <x-fields.text-field name="customer_email" label="Email Address" type="email"
                wire:model.blur="customer_email" required :error="$errors->first('customer_email')" />
        </div>

        <x-fields.text-field name="customer_phone" label="Phone Number" wire:model.blur="customer_phone" required
            :error="$errors->first('customer_phone')" />
    </div>
</x-common.widget>
