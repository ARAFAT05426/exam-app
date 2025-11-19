<aside x-data x-cloak x-show="$store.cart.open" @keydown.escape.window="$store.cart.close()"
    class="fixed inset-0 z-50 flex justify-end">

    <!-- Overlay -->
    <div x-cloak aria-hidden="true" class="fixed inset-0 bg-black/35 backdrop-blur-lg" @click="$store.cart.close()"></div>

    <!-- Cart Panel -->
    <div role="dialog" aria-modal="true" aria-labelledby="cart-title"
        class="relative w-full max-w-md h-screenbg-bg-primary flex-col-between" x-show="$store.cart.open"
        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-300"
        x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full">

        <!-- Header -->
        <div x-cloak class="px-8 py-5 border-b sticky top-0bg-bg-primary z-10">
            <div class="flex justify-between items-center">
                <h2 id="cart-title" class="h4 font-montserrat">Your Cart</h2>
                <button @click="$store.cart.close()" aria-label="Close cart"
                    class="btn px-2.5 py-1.5 text-xs border-0.25 rounded-full">
                    ✕
                </button>
            </div>
        </div>

        <!-- Cart Items -->
        <div class="flex-1 overflow-y-auto px-8 py-5">

            <!-- Skeleton Loading -->
            <div wire:loading.delay class="space-y-5 w-full" aria-hidden="true">
                @for ($i = 0; $i < 3; $i++)
                    <div class="flex justify-between items-center py-5 border-b animate-pulse">
                        <div class="flex items-center gap-3.5">
                            <div class="flex flex-col gap-2.5">
                                <div class="w-5 h-4 bg-gray-300 rounded-xs"></div>
                                <div class="w-5 h-4 bg-gray-300 rounded-xs"></div>
                            </div>
                            <div class="w-16 h-14 bg-gray-300 rounded-xs"></div>
                            <div class="space-y-1">
                                <div class="w-32 h-4 bg-gray-300 rounded-xs"></div>
                                <div class="w-20 h-3 bg-gray-200 rounded-xs"></div>
                            </div>
                        </div>
                        <div class="size-8 bg-gray-300 rounded-sm"></div>
                    </div>
                @endfor
            </div>

            <!-- Real Items -->
            <div wire:loading.remove class="h-full">
                @if (count($items) === 0)
                    <div class="h-full flex-center flex-col gap-2.5" role="status" aria-live="polite">
                        <x-icons.bag class="size-16" aria-hidden="true" />
                        <p class=" text-center">Your cart is empty</p>
                    </div>
                @else
                    @foreach ($items as $item)
                        <div class="flex-between py-5 border-b last:border-b-0">
                            <div class="flex items-center gap-3.5">

                                <!-- Quantity Controls -->
                                <div class="flex flex-col gap-1">
                                    <button type="button" aria-label="Increase quantity of {{ $item['name'] }}"
                                        class="font-medium scale-110 cursor-pointer select-none"
                                        wire:click="updateQuantity({{ $item['product_id'] }}, {{ $item['quantity'] + 1 }})">
                                        ⇧
                                    </button>
                                    <button type="button" aria-label="Decrease quantity of {{ $item['name'] }}"
                                        class="font-medium scale-110 cursor-pointer select-none"
                                        wire:click="updateQuantity({{ $item['product_id'] }}, {{ max(1, $item['quantity'] - 1) }})">
                                        ⇩
                                    </button>
                                </div>

                                <!-- Product Image -->
                                <img src="{{ Storage::url($item['image']) }}"
                                    onerror="this.onerror=null; this.src='{{ asset('images/404-image.png') }}'"
                                    alt="{{ $item['name'] }}" class="w-16 h-14 object-cover rounded-sm">

                                <!-- Product Details -->
                                <div>
                                    <h3 class="h7 line-clamp-1 capitalize">
                                        {{ Str::limit($item['name'], 20) }}
                                    </h3>
                                    <p class="opacity-85">
                                        ৳ {{ number_format($item['price'], 2) }}
                                        <span class="tracking-wider">({{ $item['quantity'] }})</span>
                                    </p>
                                </div>
                            </div>

                            <!-- Remove Item -->
                            <button type="button" aria-label="Remove {{ $item['name'] }} from cart"
                                wire:click="removeItem({{ $item['product_id'] }})"
                                class="btn h-fit p-1.5 border-0.25 border-red-500 rounded-full text-red-500 hover:text-red-700">
                                <x-icons.trash class="size-4" aria-hidden="true" />
                            </button>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>

        <!-- Footer -->
        <div class="px-8 py-5 border-t sticky bottom-0 space-y-3.5bg-bg-primary">

            <!-- Skeleton while loading -->
            <div wire:loading.delay class="space-y-3.5 w-full animate-pulse" aria-hidden="true">
                <div class="flex justify-between">
                    <div class="w-20 h-5 bg-gray-300 rounded-xs"></div>
                    <div class="w-16 h-5 bg-gray-300 rounded-xs"></div>
                </div>
                <div class="flex gap-2.5">
                    <div class="flex-1 h-10 bg-gray-300 rounded-xs"></div>
                    <div class="flex-1 h-10 bg-gray-300 rounded-xs"></div>
                </div>
            </div>

            <!-- Real footer content -->
            <div wire:loading.remove>
                <div class="flex-between h4 font-montserrat">
                    <span class="font-bold">Total:</span>
                    <span class="font-bold">৳{{ number_format($total, 2) }}</span>
                </div>

                @if (count($items) > 0)
                    <div class="mt-1.5 flex gap-2.5">
                        <button wire:click="clearCart" type="button" class="flex-1 btn-danger py-2.5"
                            aria-label="Clear all items in cart">
                            Clear
                        </button>
                        <a href="{{ route('checkout.index') }}"
                            class="flex-1 btn font-semibold tracking-wider bg-primary-dark text-white hover:bg-primary-dark/90 py-2.5">
                            Checkout
                        </a>
                    </div>
                @endif
            </div>
        </div>

    </div>
</aside>
