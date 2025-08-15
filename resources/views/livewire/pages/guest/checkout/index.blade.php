<section class="py-8 sm:py-10 md:py-12 xl:py-16">
    <div class="container">
        @if (count($items) > 0)
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                <!-- Checkout Form - Takes 2/3 columns on lg+ screens -->
                <div class="lg:col-span-2 space-y-5">
                    <!-- Customer Information -->
                    <x-common.widget class="py-5 space-y-5 border-0.25">
                        <x-slot name="title">
                            <h2 class="px-2.5 md:px-3.5 lg:px-5 h4">Customer Information</h2>
                        </x-slot>

                        <div class="px-2.5 md:px-3.5 lg:px-5 space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                                <x-fields.text-field name="customer_name" label="Full Name" model="customer_name"
                                    required :error="$errors->first('customer_name')" />

                                <x-fields.text-field name="customer_email" label="Email Address" type="email"
                                    model="customer_email" required :error="$errors->first('customer_email')" />
                            </div>

                            <x-fields.text-field name="customer_phone" label="Phone Number" model="customer_phone"
                                required :error="$errors->first('customer_phone')" />
                        </div>
                    </x-common.widget>

                    <!-- Shipping Address -->
                    <x-common.widget class="py-5 space-y-5 border-0.25">
                        <x-slot name="title">
                            <h2 class="px-2.5 md:px-3.5 lg:px-5 h4">Shipping Address</h2>
                        </x-slot>

                        <div class="px-2.5 md:px-3.5 lg:px-5 grid grid-cols-2 gap-3.5">
                            <x-fields.text-field name="shipping_country" label="Country" model="shipping_country"
                                required :error="$errors->first('shipping_country')" />

                            <x-fields.text-field name="shipping_state" label="State/Province" model="shipping_state"
                                :error="$errors->first('shipping_state')" />

                            <x-fields.text-field name="shipping_city" label="City" model="shipping_city" required
                                :error="$errors->first('shipping_city')" />

                            <x-fields.text-field name="shipping_postcode" label="ZIP/Postal Code"
                                model="shipping_postcode" :error="$errors->first('shipping_postcode')" />

                            <x-fields.text-field class="col-span-1 md:col-span-2" name="shipping_address"
                                label="Street Address" model="shipping_address" required :error="$errors->first('shipping_address')" />
                        </div>

                    </x-common.widget>

                    <!-- Payment Method -->
                    @php
                        $paymentMethods = [
                            [
                                'id' => 'store_pickup',
                                'name' => 'Cash On Store Pickup',
                                'description' => 'Pay with cash upon collecting product from our store.',
                                'image' => '/images/store-pickup.png',
                            ],
                            [
                                'id' => 'sslcommerz',
                                'name' => 'Online Payment',
                                'description' =>
                                    'Pay with your credit/debit card and all MFS services via SSLCommerz (2–3.5% charge).',
                                'image' => '/images/sslcommerce.png',
                            ],
                            [
                                'id' => 'bkash',
                                'name' => 'Bkash Mobile Banking',
                                'description' => 'Manual payment to our merchant number (1.5% charge).',
                                'image' => '/images/bkash.png',
                            ],
                            [
                                'id' => 'bank_transfer',
                                'name' => 'Bank Transfer',
                                'description' => 'Make your payment directly into our bank account via NPSB/BEFTN.',
                                'image' => '/images/bank-transfer.png',
                            ],
                            [
                                'id' => 'cod',
                                'name' => 'Cash On Delivery',
                                'description' => 'Pay with cash upon product delivery.',
                                'image' =>
                                    'https://images.vexels.com/media/users/3/199964/isolated/preview/ae782cab8ae7e722febb5869c09574cc-happy-delivery-boy-character.png',
                            ],
                        ];
                    @endphp

                    <x-common.widget class="py-5 space-y-5 border-0.25">
                        <x-slot name="title">
                            <h2 class="px-2.5 md:px-3.5 lg:px-5 h4">Payment Method</h2>
                        </x-slot>

                        <div class="px-2.5 md:px-3.5 lg:px-5">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                @foreach ($paymentMethods as $method)
                                    <div wire:key="payment-{{ $method['id'] }}" role="radio" tabindex="0"
                                        aria-checked="{{ $payment_method === $method['id'] ? 'true' : 'false' }}"
                                        wire:click="$set('payment_method','{{ $method['id'] }}')"
                                        wire:keydown.enter="$set('payment_method','{{ $method['id'] }}')"
                                        class="p-3.5 last:col-span-2 flex items-center gap-2.5 border-0.25 rounded-xs cursor-pointer hover:border-primary transition-all
                    {{ $payment_method === $method['id'] ? 'border-primary bg-primary/5' : '' }}">

                                        @if (!empty($method['image']))
                                            <img src="{{ $method['image'] }}" alt="{{ $method['name'] }}"
                                                class="w-14 h-12 object-contain flex-shrink-0">
                                        @endif

                                        <div class="space-y-2">
                                            <h4 class="h7 font-playfair">{{ $method['name'] }}</h4>
                                            <span class="des">{{ $method['description'] }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            @error('payment_method')
                                <div class="px-2.5 md:px-3.5 lg:px-5">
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
                                model="notes" rows="3" placeholder="e.g., Please leave at the front door" />
                        </div>
                    </x-common.widget>
                </div>

                <!-- Order Summary - Takes 1/3 columns on lg+ screens -->
                <div class="lg:col-span-1">
                    <livewire:pages.guest.checkout.summary :items="$items" :orderSummary="$orderSummary"
                        wire:key="order-summary-{{ count($items) }}" />
                </div>
            </div>

            <!-- Loading State -->
            <div wire:loading wire:target="checkout"
                class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white rounded-lg p-6 flex items-center gap-3">
                    <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-primary"></div>
                    <span class="font-medium">Processing your order...</span>
                </div>
            </div>
        @else
            <!-- Empty Cart -->
            <div class="grid place-items-center py-12">
                <x-common.widget class="py-12 text-center max-w-md mx-auto">
                    <div class="grid gap-4 justify-items-center">
                        <x-icons.bag class="size-20 text-gray-300" />
                        <div class="space-y-2">
                            <h3 class="h5 text-gray-900">Your cart is empty</h3>
                            <p class="text-gray-600">Looks like you haven't added any items to your cart yet.</p>
                        </div>
                        <a href="{{ route('home') }}" class="px-6 py-3 btn-primary mt-2">
                            Continue Shopping
                        </a>
                    </div>
                </x-common.widget>
            </div>
        @endif
    </div>
</section>
