<?php

use Livewire\Volt\Component;
use Livewire\Attributes\On;

new class extends Component {
    public array $items = [];
    public array $orderSummary = [];
    public string $coupon_code = '';
    public bool $couponApplied = false;

    // Valid coupon codes with their discount amounts
    protected array $validCoupons = [
        'SAVE10' => 10,
        'WELCOME20' => 20,
        'DISCOUNT15' => 15,
    ];

    public function mount($items = [], $orderSummary = [])
    {
        $this->items = $items;
        $this->orderSummary = $orderSummary;
        $this->couponApplied = ($orderSummary['discount'] ?? 0) > 0;
    }

    #[On('update-summary')]
    public function updateSummary($items, $orderSummary)
    {
        $this->items = $items;
        $this->orderSummary = $orderSummary;
    }

    public function applyCoupon()
    {
        if (empty($this->coupon_code)) {
            session()->flash('coupon_error', 'Please enter a coupon code.');
            return;
        }

        if ($this->couponApplied) {
            session()->flash('coupon_error', 'A coupon has already been applied.');
            return;
        }

        $couponCode = strtoupper(trim($this->coupon_code));

        if (!isset($this->validCoupons[$couponCode])) {
            session()->flash('coupon_error', 'Invalid coupon code.');
            return;
        }

        $discount = $this->validCoupons[$couponCode];

        // Update order summary with discount
        $this->orderSummary['discount'] = $discount;
        $this->recalculateTotal();
        $this->couponApplied = true;

        session()->flash('coupon_success', "Coupon applied! You saved $$discount.");

        // Notify parent component
        $this->dispatch('coupon-applied', $this->orderSummary, $couponCode);
    }

    public function removeCoupon()
    {
        $this->orderSummary['discount'] = 0;
        $this->recalculateTotal();
        $this->coupon_code = '';
        $this->couponApplied = false;

        session()->flash('coupon_success', 'Coupon removed.');

        // Notify parent component
        $this->dispatch('coupon-removed', $this->orderSummary);
    }

    private function recalculateTotal()
    {
        $this->orderSummary['total'] = $this->orderSummary['subtotal'] - $this->orderSummary['discount'] + $this->orderSummary['shipping_cost'] + $this->orderSummary['tax'];
    }
}; ?>

<x-common.widget class="sticky top-36 py-5 space-y-5 border-0.25">
    <x-slot name="title">
        <h2 class="px-2.5 md:px-3.5 lg:px-5 h4">Order Summary</h2>
    </x-slot>

    <div class="px-2.5 md:px-3.5 lg:px-5 space-y-5">
        <!-- Order Items -->
        @if (count($items) > 0)
            <div class="max-h-64 rounded-xs overflow-y-auto">
                @foreach ($items as $item)
                    <div class="py-2.5 flex items-center gap-3.5 border-b-0.25 last:border-b-0">
                        {{-- Product Image --}}
                        <div class="flex-shrink-0">
                            <img src="{{ Storage::url($item['image']) ?? '/placeholder-image.jpg' }}"
                                alt="{{ $item['name'] }}" class="w-12 h-10 object-cover rounded-xs border">
                        </div>

                        {{-- Product Info --}}
                        <div class="flex-1 min-w-0">
                            <h4 class="text-sm truncate font-medium capitalize">{{ $item['name'] }}</h4>
                            <p class="des">
                                Qty: {{ $item['quantity'] }} × ${{ number_format($item['price'], 2) }}
                            </p>
                            @if (isset($item['variant']) && !empty($item['variant']))
                                <p class="des">{{ $item['variant'] }}</p>
                            @endif
                        </div>

                        {{-- Total Price --}}
                        <div class="flex-shrink-0 text-right">
                            <span class="font-semibold">
                                ${{ number_format($item['price'] * $item['quantity'], 2) }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Coupon Code Section -->
        <div class="space-y-2.5">
            @if (!$couponApplied)
                <div class="space-y-2">
                    <x-fields.text-field name="coupon_code" label="Have a coupon ?" wire:model="coupon_code"
                        placeholder="Enter coupon code" class="text-sm" />

                    <button wire:click="applyCoupon" wire:loading.attr="disabled"
                        class="w-full btn-secondary py-2 rounded-xs disabled:opacity-50">
                        <span wire:loading.remove wire:target="applyCoupon">Apply Coupon</span>
                        <span wire:loading wire:target="applyCoupon">Applying...</span>
                    </button>
                </div>
            @else
                <div class="flex items-center justify-between p-3 bg-green-50 border border-green-200 rounded-xs">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-sm font-medium text-green-800">Coupon Applied</span>
                    </div>
                    <button wire:click="removeCoupon" class="text-green-600 hover:text-green-800 font-medium text-sm">
                        Remove
                    </button>
                </div>
            @endif

            <!-- Messages -->
            @if (session('coupon_success'))
                <p class="text-sm text-green-600 bg-green-50 p-2 rounded">
                    {{ session('coupon_success') }}
                </p>
            @endif

            @if (session('coupon_error'))
                <p class="text-sm text-red-600 bg-red-50 p-2 rounded">
                    {{ session('coupon_error') }}
                </p>
            @endif
        </div>

        <!-- Order Totals -->
        <div class="space-y-2 border-t pt-3.5">
            <div class="flex-between">
                <span class="">Subtotal</span>
                <span class="font-medium">${{ number_format($orderSummary['subtotal'] ?? 0, 2) }}</span>
            </div>

            @if (($orderSummary['discount'] ?? 0) > 0)
                <div class="flex-between text-green-600">
                    <span>Discount</span>
                    <span>-${{ number_format($orderSummary['discount'], 2) }}</span>
                </div>
            @endif

            <div class="flex-between">
                <span class="">Shipping</span>
                <span class="font-medium">
                    @if (($orderSummary['shipping_cost'] ?? 0) > 0)
                        ${{ number_format($orderSummary['shipping_cost'], 2) }}
                    @else
                        <span class="text-green-600">Free</span>
                    @endif
                </span>
            </div>

            <div class="flex-between">
                <span class="">Tax</span>
                <span class="font-medium">${{ number_format($orderSummary['tax'] ?? 0, 2) }}</span>
            </div>

            <div class="pt-2.5 flex-between h7 border-t-0.25">
                <span>Total</span>
                <span class="text-primary">${{ number_format($orderSummary['total'] ?? 0, 2) }}</span>
            </div>
        </div>

        <!-- Checkout Button -->
        <button wire:click="$dispatch('checkout')" wire:loading.attr="disabled"
            class="w-full btn-primary py-4 text-base font-semibold rounded-xs disabled:opacity-50 transition-opacity">
            <span wire:loading.remove wire:target="checkout">Complete Order</span>
            <span wire:loading wire:target="checkout" class="flex items-center justify-center gap-2">
                <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white"></div>
                Processing...
            </span>
        </button>

        <!-- Security Badge -->
        <div class="text-center">
            <p class="text-sm flex-center gap-1.5">
                <svg class="-mt-0.5 size-3.5" viewBox="0 0 24 24" fill="none">
                    <circle cx="12" cy="16" r="2" stroke="currentColor" stroke-width="1.5"></circle>
                    <path
                        d="M11 22H8C5.17157 22 3.75736 22 2.87868 21.1213C2 20.2426 2 18.8284 2 16C2 13.1716 2 11.7574 2.87868 10.8787C3.75736 10 5.17157 10 8 10H16C18.8284 10 20.2426 10 21.1213 10.8787C22 11.7574 22 13.1716 22 16C22 18.8284 22 20.2426 21.1213 21.1213C20.2426 22 18.8284 22 16 22H15"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                    <path
                        d="M6 10V8C6 7.65929 6.0284 7.32521 6.08296 7M17.811 6.5C17.1449 3.91216 14.7958 2 12 2C10.223 2 8.62643 2.7725 7.52779 4"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                </svg>
                Secure checkout powered by SSL encryption
            </p>
        </div>
    </div>
</x-common.widget>
