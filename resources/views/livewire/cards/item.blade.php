<article
    class="group relative p-2.5 md:p-3.5 space-y-2.5 border-0.25 rounded-sm hover:shadow-sm transition-all duration-300 overflow-hidden">

    <!-- Product Image with Overlay Actions -->
    <div class="relative aspect-[5/4] overflow-hidden">
        <!-- Badges -->
        <div class="absolute top-1.5 md:top-2.5 left-1.5 md:left-2.5 flex flex-col gap-1.5 z-1">
            @if ($product->highlight && ($product->highlight === 'bestseller' || $discount == 0))
                <span
                    class="bg-gradient-to-r {{ $product->highlight === 'featured' ? 'from-purple-400 to-pink-400' : ($product->highlight === 'new' ? 'from-green-400 to-emerald-400' : 'from-orange-400 to-red-400') }} text-white text-center text-xxs md:text-xs font-bold px-1.5 md:px-2 py-0.5 md:py-1 shadow rounded-xs"
                    aria-label="{{ $product->highlight === 'featured' ? 'Featured product' : ($product->highlight === 'new' ? 'New product' : 'Bestseller product') }}">
                    {{ $product->highlight === 'featured' ? '⭐ Featured' : ($product->highlight === 'new' ? '🆕 New' : '🔥 Bestseller') }}
                </span>
            @endif

            @if ($discount > 0)
                <span
                    class="bg-red-500 text-white text-center text-xxs md:text-xs font-bold px-1.5 md:px-2 py-0.5 md:py-1 shadow rounded-xs"
                    aria-label="{{ number_format($discount, 0) }} percent discount">
                    -{{ number_format($discount, 0) }}% OFF
                </span>
            @endif
        </div>

        <div class="absolute top-1.5 md:top-2.5 right-1.5 md:right-2.5 flex flex-col gap-1 z-10">
            <!-- Wishlist -->
            @if ($in_wishlist)
                <button wire:click="remove_from_wishlist" aria-label="Remove {{ $product->name }} from wishlist"
                    title="Remove from wishlist" class="bg-white/75 backdrop-blur p-1.5 border rounded-sm shadow-sm">
                    <span aria-hidden="true">❤️</span>
                </button>
            @else
                <button wire:click="add_to_wishlist" aria-label="Add {{ $product->name }} to wishlist"
                    title="Add to wishlist"
                    class="bg-white/75 backdrop-blur p-1.5 border rounded-sm opacity-0 group-hover:opacity-100 transition-all duration-300">
                    <x-icons.heart class="size-5" aria-hidden="true" />
                </button>
            @endif

            <!-- Compare -->
            <button wire:click="add_to_compare" aria-label="Add {{ $product->name }} to compare list"
                title="Add to compare"
                class="bg-white/75 backdrop-blur p-1.5 border rounded-sm opacity-0 group-hover:opacity-100 transition-all duration-300">
                <x-icons.compare class="size-5" aria-hidden="true" />
            </button>
        </div>

        <!-- Product Image -->
        <figure class="w-full h-full">
            <img src="{{ $product->image }}" alt="{{ $product->name }}"
                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                loading="lazy">
        </figure>

        <div class="absolute inset-0 bg-gradient-to-t from-black/10 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300"
            aria-hidden="true">
        </div>
    </div>

    <!-- Product Info -->
    <div class="space-y-0.5 md:space-y-1.5">
        @if ($product->category)
            <div class="inline-flex items-center gap-0.5 des capitalize">
                <span class="inline scale-110" aria-hidden="true">▣</span>
                <span class="sr-only">Category:</span>
                {{ $product->category->name }}
            </div>
        @endif

        <h2 class="h6 font-medium line-clamp-1 capitalize">
            <a href="{{ route('products.show', $product->slug) }}" class="hover:text-primary transition-colors">
                {{ $product->name }}
            </a>
        </h2>

        <div class="flex gap-1.5 tracking-wide">
            <span class="h7 font-medium text-primary">
                <span class="sr-only">Current price:</span>
                <b aria-hidden="true">৳</b> {{ number_format($final_price, 2) }}
            </span>
            @if ($discount > 0)
                <span class="des font-medium line-through">
                    <span class="sr-only">Original price:</span>
                    ৳ {{ number_format($product->price, 2) }}
                </span>
            @endif
        </div>

        <div class="mt-2.5 flex flex-wrap md:flex-nowrap items-center justify-between">
            <div class="flex items-center gap-1.5">
                @if ($total_reviews > 0)
                    <div class="flex text-yellow-400" role="img"
                        aria-label="{{ $star_rating['filled'] + ($star_rating['half'] ? 0.5 : 0) }} out of 5 stars">
                        @for ($i = 0; $i < $star_rating['filled']; $i++)
                            <svg class="size-2.5 sm:size-3.5 md:size-5 fill-current" viewBox="0 0 20 20"
                                aria-hidden="true">
                                <path
                                    d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                            </svg>
                        @endfor

                        @if ($star_rating['half'])
                            <svg class="size-5" viewBox="0 0 20 20" aria-hidden="true">
                                <defs>
                                    <linearGradient id="half-star-{{ $product->id }}">
                                        <stop offset="50%" style="stop-color:#FBBF24;stop-opacity:1" />
                                        <stop offset="50%" style="stop-color:#E5E7EB;stop-opacity:1" />
                                    </linearGradient>
                                </defs>
                                <path fill="url(#half-star-{{ $product->id }})"
                                    d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                            </svg>
                        @endif

                        @for ($i = 0; $i < $star_rating['empty']; $i++)
                            <svg class="size-2.5 sm:size-3.5 md:size-5 fill-current text-gray-300" viewBox="0 0 20 20"
                                aria-hidden="true">
                                <path
                                    d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                            </svg>
                        @endfor
                    </div>
                    <span class="des">• {{ $total_reviews }}
                        {{ $total_reviews == 1 ? 'review' : 'reviews' }}</span>
                @else
                    <div class="flex items-center gap-1.5">
                        <div class="flex text-gray-300" role="img" aria-label="No ratings yet">
                            @for ($i = 1; $i <= 5; $i++)
                                <svg class="size-2.5 sm:size-3.5 md:size-5 fill-current" viewBox="0 0 20 20"
                                    aria-hidden="true">
                                    <path
                                        d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                </svg>
                            @endfor
                        </div>
                    </div>
                @endif
            </div>
            @if ($product->sales > 0)
                <span class="des">
                    <span class="sr-only">Number sold:</span>
                    {{ $product->sales }} sold
                </span>
            @endif
        </div>

        <div class="pt-1.5">
            <button wire:click="add_to_cart" wire:loading.attr="disabled"
                aria-label="Add {{ $product->name }} to shopping cart" class="w-full btn-primary py-1.5">
                <span wire:loading.remove wire:target="add_to_cart">
                    <span aria-hidden="true">🛒</span> Add To Cart
                </span>
                <span wire:loading wire:target="add_to_cart">
                    <span aria-hidden="true">⏳</span> Adding...
                </span>
            </button>
        </div>
    </div>
</article>
