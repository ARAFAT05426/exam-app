<section class="py-8 sm:py-10 md:py-12 xl:py-16">
    <div class="container">
        @if (count($cartItems) > 0)

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Checkout Form - Takes 2/3 columns on lg+ screens -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Customer Information -->
                    <x-common.widget class="py-5 space-y-5 border-0.25">
                        <x-slot name="title">
                            <h2 class="px-2.5 md:px-3.5 lg:px-5 h4">Customer Information</h2>
                        </x-slot>

                        <div class="px-2.5 md:px-3.5 lg:px-5 space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <x-fields.text-field name="customer.name" label="Full Name" wire:model="customer.name"
                                    required :error="$errors->first('customer.name')" />

                                <x-fields.text-field name="customer.email" label="Email Address" type="email"
                                    wire:model="customer.email" required :error="$errors->first('customer.email')" />
                            </div>

                            <x-fields.text-field name="customer.phone" label="Phone Number" wire:model="customer.phone"
                                required :error="$errors->first('customer.phone')" />
                        </div>
                    </x-common.widget>

                    <!-- Shipping Address -->
                    <x-common.widget class="py-5 space-y-5 border-0.25">
                        <x-slot name="title">
                            <h2 class="px-2.5 md:px-3.5 lg:px-5 h4">Shipping Address</h2>
                        </x-slot>

                        <div class="px-2.5 md:px-3.5 lg:px-5 space-y-4">
                            <x-fields.text-field name="shipping.country" label="Country" wire:model="shipping.country"
                                required :error="$errors->first('shipping.country')" />

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <x-fields.text-field name="shipping.city" label="City" wire:model="shipping.city"
                                    required :error="$errors->first('shipping.city')" />

                                <x-fields.text-field name="shipping.state" label="State/Province"
                                    wire:model="shipping.state" :error="$errors->first('shipping.state')" />

                                <x-fields.text-field name="shipping.postcode" label="ZIP/Postal Code"
                                    wire:model="shipping.postcode" :error="$errors->first('shipping.postcode')" />
                            </div>

                            <x-fields.text-field name="shipping.address" label="Street Address"
                                wire:model="shipping.address" required :error="$errors->first('shipping.address')" />
                        </div>
                    </x-common.widget>

                    <!-- Billing Address -->
                    <x-common.widget class="py-5 space-y-5 border-0.25">
                        <x-slot name="title">
                            <div class="flex justify-between items-center">
                                <h2 class="px-2.5 md:px-3.5 lg:px-5 h4">Billing Address</h2>
                                <x-fields.checkbox-field name="same_as_billing" label="Same as shipping address"
                                    wire:model="same_as_billing" />
                            </div>
                        </x-slot>

                        @if (!$same_as_billing)
                            <div class="px-2.5 md:px-3.5 lg:px-5 space-y-4">
                                <x-fields.text-field name="billing.address" label="Street Address"
                                    wire:model="billing.address" required :error="$errors->first('billing.address')" />

                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <x-fields.text-field name="billing.city" label="City" wire:model="billing.city"
                                        required :error="$errors->first('billing.city')" />

                                    <x-fields.text-field name="billing.state" label="State/Province"
                                        wire:model="billing.state" :error="$errors->first('billing.state')" />

                                    <x-fields.text-field name="billing.postcode" label="ZIP/Postal Code"
                                        wire:model="billing.postcode" :error="$errors->first('billing.postcode')" />
                                </div>

                                <x-fields.text-field name="billing.country" label="Country" wire:model="billing.country"
                                    required :error="$errors->first('billing.country')" />
                            </div>
                        @endif
                    </x-common.widget>

                    <!-- Payment Method -->
                    <x-common.widget class="py-5 space-y-5 border-0.25">
                        <x-slot name="title">
                            <h2 class="px-2.5 md:px-3.5 lg:px-5 h4">Payment Method</h2>
                        </x-slot>

                        <div class="px-2.5 md:px-3.5 lg:px-5 grid grid-cols-2 gap-4">
                            @foreach (['stripe', 'paypal', 'cod', 'sslcommerz'] as $method)
                                <x-fields.radio-field name="payment_method" :value="$method"
                                    wire:model="payment_method" :label="ucfirst($method)" />
                            @endforeach
                        </div>
                        @error('payment_method')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </x-common.widget>

                    <!-- Order Notes -->
                    <x-common.widget class="py-5 space-y-5 border-0.25">
                        <x-slot name="title">
                            <h2 class="px-2.5 md:px-3.5 lg:px-5 h4">Order Notes (Optional)</h2>
                        </x-slot>
                        <div class="px-2.5 md:px-3.5 lg:px-5">
                            <x-fields.textarea-field name="notes" label="" wire:model="notes" rows="3" />
                        </div>
                    </x-common.widget>
                </div>

                <!-- Order Summary - Takes 1/3 columns on lg+ screens -->
                <div class="lg:col-span-1">
                    <x-common.widget class="sticky top-40 py-5 space-y-5 border-0.25">
                        <x-slot name="title">
                            <h2 class="px-2.5 md:px-3.5 lg:px-5 h4">Order Summary</h2>
                        </x-slot>

                        <div class="px-2.5 md:px-3.5 lg:px-5">

                            <div class="space-y-4 max-h-64 overflow-y-auto">
                                @foreach ($cartItems as $item)
                                    <div class="flex-center gap-2.5 border-b-0.25 last:border-b-0 pb-3.5">
                                        {{-- Product Image --}}
                                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}"
                                            class="w-14 h-12 object-cover rounded-sm flex-shrink-0" />

                                        {{-- Product Info --}}
                                        <div class="flex-1">
                                            <h3 class="font-medium capitalize">{{ $item['name'] }}</h3>
                                            <p class="des">{{ $item['quantity'] }} ×
                                                ${{ number_format($item['price'], 2) }}</p>
                                        </div>

                                        {{-- Total Price --}}
                                        <div class="font-semibold text-right whitespace-nowrap">
                                            ${{ number_format($item['price'] * $item['quantity'], 2) }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Order Totals -->
                            <div class="space-y-0.5 border-t pt-2.5">
                                <div class="grid grid-cols-2">
                                    <span>Subtotal</span>
                                    <span class="text-right">${{ number_format($orderSummary['subtotal'], 2) }}</span>
                                </div>

                                @if ($orderSummary['discount'] > 0)
                                    <div class="grid grid-cols-2 text-green-600">
                                        <span>Discount</span>
                                        <span
                                            class="text-right">-${{ number_format($orderSummary['discount'], 2) }}</span>
                                    </div>
                                @endif

                                <div class="grid grid-cols-2">
                                    <span>Shipping</span>
                                    <span
                                        class="text-right">${{ number_format($orderSummary['shipping_cost'], 2) }}</span>
                                </div>

                                <div class="grid grid-cols-2">
                                    <span>Tax</span>
                                    <span class="text-right">${{ number_format($orderSummary['tax'], 2) }}</span>
                                </div>

                                <div class="grid grid-cols-2 font-bold text-lg pt-2.5 border-t-0.25">
                                    <span>Total</span>
                                    <span class="text-right">${{ number_format($orderSummary['total'], 2) }}</span>
                                </div>
                            </div>

                            <!-- Coupon Code -->
                            <div class="mt-6 grid grid-cols-1 gap-2">
                                <x-fields.text-field name="coupon_code" label="Coupon Code" wire:model="coupon_code"
                                    placeholder="Enter coupon code" />
                                <button wire:click="applyCoupon"
                                    class="w-full bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-md">
                                    Apply Coupon
                                </button>
                                @if (session('coupon_message'))
                                    <p class="text-green-600 text-sm mt-1">{{ session('coupon_message') }}</p>
                                @endif
                            </div>

                            <!-- Checkout Button -->
                            <button wire:click="checkout"
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-md mt-6 font-medium">
                                Complete Order
                            </button>
                        </div>

                        <!-- Cart Items -->
                    </x-common.widget>
                </div>
            </div>
        @else
            <!-- Empty Cart -->
            <div class="grid place-items-center py-12">
                <x-common.widget class="py-12 text-center">
                    <div class="grid gap-1.5 justify-items-center">
                        <x-icons.bag class="size-20 text-primary" />
                        <h3 class="h5">Your cart is empty.</h3>
                        <p class="max-w-xs">Looks like you haven't added any items to your cart yet.</p>
                        <a href="{{ route('home') }}" class="px-5 py-2 btn-primary mt-4">
                            Continue Shopping
                        </a>
                    </div>
                </x-common.widget>
            </div>
        @endif
    </div>
</section>
