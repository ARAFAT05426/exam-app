@php
    $name = e($product->name ?? 'Product');
    $image = filter_var($product->image, FILTER_VALIDATE_URL) ? $product->image : asset('images/404-image.png');

    $final = $product->price;
    $original = $product->original_price ?? $product->price + $product->discount;
    $hasDiscount = $original > $final;
    $discount = $hasDiscount ? round((($original - $final) / $original) * 100) : 0;
@endphp

<div class="group h-full flex flex-col gap-3.5 overflow-hidden">
    {{-- Product Image --}}
    <div class="relative h-full max-h-60 overflow-hidden rounded-xs">
        <a href="#" class="h-full block">
            <img src="{{ $image }}" alt="{{ $name }}"
                class="w-full h-full object-cover group-hover:scale-110 transition-all duration-300" loading="lazy"
                onerror="this.onerror=null; this.src='{{ asset('images/404-image.png') }}';" />
        </a>

        {{-- Highlight Badge --}}
        @if (!empty($product->highlight) && $product->highlight !== 'new')
            <div
                class="absolute top-2.5 left-2.5 bg-primary text-white text-xs font-medium capitalize px-3 py-1 rounded-xs">
                {{ e($product->highlight) }}
            </div>
        @endif

        {{-- Stock Status Badge --}}
        @if ($product->status === 'out_of_stock')
            <div
                class="absolute top-2.5 right-2.5 bg-red-500 text-white text-xs font-medium capitalize px-3 py-1 rounded-xs">
                Sold Out
            </div>
        @endif

        {{-- Hover Actions --}}
        <div
            class="absolute left-0 bottom-0 translate-y-full w-full flex justify-center gap-2.5 pb-5 transition-all duration-300 group-hover:translate-y-0">
            <button x-data @click="$wire.dispatch('addToCart', {{ $product->id }})"
                class="btn bg-primary-dark hover:bg-opacity-95 text-white text-sm px-5 py-1.5 rounded-xs transition-all"
                aria-label="Add {{ $name }} to cart">
                Add To Cart
            </button>
        </div>
    </div>


    {{-- Product Info --}}
    <div class="space-y-2.5">
        <div class="space-y-0.5">
            <p class="text-sm font-semibold opacity-75">Boyfriend Shirts</p>
            <a href="#">
                <h3
                    class="h4 font-montserrat capitalize hover:text-primary group-hover:underline line-clamp-1 transition-all">
                    {{ $name }}
                </h3>
            </a>
        </div>

        {{-- Pricing --}}
        <div class="flex gap-1.5 h5">
            <span class="text-dark font-semibold">${{ number_format($final, 2) }}</span>

            @if ($hasDiscount)
                <span class="line-through text-sm opacity-75">${{ number_format($original, 2) }}</span>
                <span class="text-sm text-red-500 font-medium">{{ $discount }}% Off</span>
            @endif
        </div>
    </div>
</div>
