<?php

use Livewire\Volt\Component;

new class extends Component {
    public $product;

    public array $features = [
        [
            'icon' => '<svg class="mt-0.5 size-10 opacity-75" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" /></svg>',
            'title' => 'Fast Shipping',
            'description' => 'Estimated 3–5 business days',
        ],
        [
            'icon' => '<svg class="mt-0.5 size-10 opacity-75" viewBox="0 0 24 24" fill="none"><path d="M20.91 11.12C20.91 16.01 17.36 20.59 12.51 21.93C12.18 22.02 11.82 22.02 11.49 21.93C6.63996 20.59 3.08997 16.01 3.08997 11.12V6.72997C3.08997 5.90997 3.70998 4.97998 4.47998 4.66998L10.05 2.39001C11.3 1.88001 12.71 1.88001 13.96 2.39001L19.53 4.66998C20.29 4.97998 20.92 5.90997 20.92 6.72997L20.91 11.12Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M12 12.5C13.1046 12.5 14 11.6046 14 10.5C14 9.39543 13.1046 8.5 12 8.5C10.8954 8.5 10 9.39543 10 10.5C10 11.6046 10.8954 12.5 12 12.5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M12 12.5V15.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg>',
            'title' => 'Secure Payment',
            'description' => 'All transactions are secure and encrypted',
        ],
    ];

    public function hasDiscount(): bool
    {
        return isset($this->product->discount) && $this->product->discount > 0;
    }

    public function currentPrice(): float
    {
        if (!$this->hasDiscount()) {
            return $this->product->price;
        }

        if ($this->product->discount_type === 'percent') {
            return round($this->product->price * (1 - $this->product->discount / 100), 2);
        }

        return round(max(0, $this->product->price - $this->product->discount), 2);
    }

    public function originalPrice(): float
    {
        return $this->product->price;
    }
}; ?>

<div class="space-y-5">
    <div class="space-y-1.5">
        <h1 class="h4 font-playfair capitalize">
            {{ $product->name }}
        </h1>

        <!-- Brand & Category -->
        <div class="flex flex-wrap md:flex-nowrap gap-2.5">
            @if ($product->category)
                <div class="flex items-center gap-2.5 des">
                    <span>Category :</span>
                    <a href="#" class="text-primary hover:underline">
                        {{ $product->category->name }}
                    </a>
                    |
                </div>
            @endif
            @if ($product->brand)
                <div class="flex items-center gap-2.5 des">
                    <span>Brand :</span>
                    <a href="#" class="text-primary hover:underline">
                        {{ $product->brand->name }}
                    </a>
                    |
                </div>
            @endif

            @if ($product->sku)
                <div class="flex items-center gap-2.5 des">
                    <span>SKU :</span>
                    <a href="#" class="text-primary hover:underline">
                        {{ $product->sku ?? 'N/A' }}
                    </a>
                </div>
            @endif
        </div>

        <!-- Stock Status -->
        @if ($product->stock > !0)
            <p class="text-red-600 font-medium">
                <svg class="-mt-1 inline size-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                        clip-rule="evenodd" />
                </svg>
                Out of stock
            </p>
        @endif
    </div>

    <!-- Price -->
    <div class="space-y-2.5">
        @if ($this->hasDiscount())
            <div class="flex items-start gap-3.5">
                <span class="h4">
                    ${{ number_format($this->currentPrice(), 2) }}
                </span>
                <span class="h7 line-through opacity-50">
                    ${{ number_format($this->originalPrice(), 2) }}
                </span>
            </div>
        @else
            <span class="h5">
                ${{ number_format($product->price, 2) }}
            </span>
        @endif
    </div>

    <!-- Short Description -->
    <div class="des prose max-w-none">
        {!! $product->short_description !!}
    </div>

    <!-- Add to Cart -->
    <livewire:add-to-cart class="w-full md:w-3/5 flex items-center gap-2.5" :product="$product" />

    <div class="space-y-2.5 pt-1.5">
        @foreach ($this->features as $feature)
            <div class="flex items-center gap-2.5">
                {!! $feature['icon'] !!}
                <div>
                    <h4 class="h7">{{ $feature['title'] }}</h4>
                    <p class="des">{{ $feature['description'] }}</p>
                </div>
            </div>
        @endforeach
    </div>

    <hr class="w-3/4">

    <div class="pt-1.5 space-y-2.5">
        <h4 class="h7">Share this product :</h4>

        @php
            $productUrl = route('products.show', $product->slug); // adjust route name/param
            $productName = urlencode($product->name);
            $encodedUrl = urlencode($productUrl);
        @endphp

        <div class="flex items-center gap-2.5">
            <!-- Twitter -->
            <a href="https://twitter.com/intent/tweet?url={{ $encodedUrl }}&text={{ $productName }}" target="_blank"
                rel="noopener" class="p-2 bg-gray-100 rounded-xs hover:bg-gray-200 transition-colors">
                <!-- Twitter icon -->
                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M24 4.557c-.883.392-1.832.656-2.828.775..." />
                </svg>
            </a>

            <!-- Instagram (no official share URL, so usually link to product page) -->
            <a href="{{ $productUrl }}" target="_blank" rel="noopener"
                class="p-2 bg-gray-100 rounded-xs hover:bg-gray-200 transition-colors">
                <!-- Instagram icon -->
                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="..." />
                </svg>
            </a>

            <!-- Facebook -->
            <a href="https://www.facebook.com/sharer/sharer.php?u={{ $encodedUrl }}" target="_blank" rel="noopener"
                class="p-2 bg-gray-100 rounded-xs hover:bg-gray-200 transition-colors">
                <!-- Facebook icon -->
                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="..." />
                </svg>
            </a>

            <!-- WhatsApp -->
            <a href="https://api.whatsapp.com/send?text={{ $productName }}%20{{ $encodedUrl }}" target="_blank"
                rel="noopener" class="p-2 bg-gray-100 rounded-xs hover:bg-gray-200 transition-colors">
                <!-- WhatsApp icon -->
                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 32 32">
                    <path d="..." />
                </svg>
            </a>
        </div>

    </div>

</div>
