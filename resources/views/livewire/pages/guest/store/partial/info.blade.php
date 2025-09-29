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
        <h1 class="h4 font-montserrat capitalize">
            {{ $product->name }}
        </h1>

        <!-- Brand & Category -->
        <div class="flex flex-wrap items-center gap-2.5">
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
    <livewire:add-to-cart class="w-full flex flex-wrap md:flex-nowrap items-center gap-2.5" :product="$product" />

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
            $encoded = urlencode($productUrl);
        @endphp

        <div class="flex items-center gap-2.5">
            <!-- Twitter -->
            <a href="https://twitter.com/intent/tweet?url={{ $encoded }}&text={{ $productName }}" target="_blank"
                rel="noopener" class="p-2.5 bg-gray-100 rounded-xs hover:bg-gray-200 transition-colors">
                <!-- Twitter icon -->
                <svg class="size-5" fill="currentColor" viewBox="0 0 31.812 26">
                    <path
                        d="M20.877,2.000 C22.519,2.000 24.382,2.652 25.426,3.738 C26.724,3.486 27.949,3.025 29.050,2.386 C28.625,3.687 27.718,4.779 26.540,5.469 C27.693,5.332 28.797,5.035 29.820,4.590 C29.054,5.707 28.087,6.690 26.971,7.477 C26.981,7.715 26.987,7.955 26.987,8.195 C26.987,15.562 21.445,24.000 10.939,24.000 C7.715,24.000 4.507,23.133 1.982,21.551 C2.428,21.605 2.883,21.631 3.343,21.631 C6.019,21.631 8.482,20.740 10.439,19.242 C7.937,19.199 5.827,17.586 5.103,15.373 C5.450,15.437 5.810,15.473 6.178,15.473 C6.696,15.473 7.203,15.406 7.681,15.277 C5.068,14.768 3.100,12.514 3.100,9.813 C3.100,9.787 3.100,9.764 3.100,9.740 C3.871,10.158 4.750,10.410 5.687,10.440 C4.154,9.437 3.147,7.734 3.147,5.799 C3.147,4.777 3.428,3.818 3.919,2.998 C6.735,6.367 10.945,8.588 15.693,8.822 C15.594,8.414 15.543,7.984 15.543,7.553 C15.543,4.473 17.721,2.000 20.877,2.000 M29.820,4.590 L29.825,4.590 M20.877,-0.000 C17.033,-0.000 14.060,2.753 13.614,6.552 C10.425,5.905 7.524,4.204 5.440,1.711 C5.061,1.257 4.503,0.998 3.919,0.998 C3.867,0.998 3.815,1.000 3.763,1.004 C3.123,1.055 2.547,1.413 2.216,1.966 C1.525,3.122 1.159,4.447 1.159,5.799 C1.159,6.700 1.321,7.579 1.625,8.400 C1.300,8.762 1.113,9.238 1.113,9.740 L1.113,9.813 C1.113,11.772 1.882,13.589 3.160,14.952 C3.087,15.294 3.103,15.655 3.215,15.998 C3.657,17.348 4.459,18.510 5.499,19.396 C4.800,19.552 4.079,19.631 3.343,19.631 C2.954,19.631 2.577,19.609 2.222,19.565 C2.141,19.556 2.061,19.551 1.981,19.551 C1.148,19.551 0.391,20.078 0.108,20.886 C-0.202,21.770 0.140,22.753 0.932,23.249 C3.764,25.023 7.318,26.000 10.939,26.000 C17.778,26.000 22.025,22.843 24.383,20.195 C27.243,16.984 28.907,12.718 28.972,8.455 C29.899,7.682 30.717,6.790 31.410,5.792 C31.661,5.458 31.810,5.041 31.810,4.590 C31.810,3.909 31.473,3.308 30.958,2.946 C31.181,2.176 30.925,1.342 30.303,0.833 C29.940,0.537 29.496,0.386 29.049,0.386 C28.708,0.386 28.365,0.474 28.056,0.654 C27.391,1.040 26.680,1.344 25.931,1.562 C24.555,0.592 22.688,-0.000 20.877,-0.000 L20.877,-0.000 Z">
                    </path>
                </svg>
            </a>

            <!-- Instagram (no official share URL, so usually link to product page) -->
            <a href="{{ $productUrl }}" target="_blank" rel="noopener"
                class="p-2.5 bg-gray-100 rounded-xs hover:bg-gray-200 transition-colors">
                <!-- Instagram icon -->
                <svg class="size-5" viewBox="0 0 24 24" fill="none">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M12 18C15.3137 18 18 15.3137 18 12C18 8.68629 15.3137 6 12 6C8.68629 6 6 8.68629 6 12C6 15.3137 8.68629 18 12 18ZM12 16C14.2091 16 16 14.2091 16 12C16 9.79086 14.2091 8 12 8C9.79086 8 8 9.79086 8 12C8 14.2091 9.79086 16 12 16Z"
                        fill="currentColor"></path>
                    <path
                        d="M18 5C17.4477 5 17 5.44772 17 6C17 6.55228 17.4477 7 18 7C18.5523 7 19 6.55228 19 6C19 5.44772 18.5523 5 18 5Z"
                        fill="currentColor"></path>
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M1.65396 4.27606C1 5.55953 1 7.23969 1 10.6V13.4C1 16.7603 1 18.4405 1.65396 19.7239C2.2292 20.8529 3.14708 21.7708 4.27606 22.346C5.55953 23 7.23969 23 10.6 23H13.4C16.7603 23 18.4405 23 19.7239 22.346C20.8529 21.7708 21.7708 20.8529 22.346 19.7239C23 18.4405 23 16.7603 23 13.4V10.6C23 7.23969 23 5.55953 22.346 4.27606C21.7708 3.14708 20.8529 2.2292 19.7239 1.65396C18.4405 1 16.7603 1 13.4 1H10.6C7.23969 1 5.55953 1 4.27606 1.65396C3.14708 2.2292 2.2292 3.14708 1.65396 4.27606ZM13.4 3H10.6C8.88684 3 7.72225 3.00156 6.82208 3.0751C5.94524 3.14674 5.49684 3.27659 5.18404 3.43597C4.43139 3.81947 3.81947 4.43139 3.43597 5.18404C3.27659 5.49684 3.14674 5.94524 3.0751 6.82208C3.00156 7.72225 3 8.88684 3 10.6V13.4C3 15.1132 3.00156 16.2777 3.0751 17.1779C3.14674 18.0548 3.27659 18.5032 3.43597 18.816C3.81947 19.5686 4.43139 20.1805 5.18404 20.564C5.49684 20.7234 5.94524 20.8533 6.82208 20.9249C7.72225 20.9984 8.88684 21 10.6 21H13.4C15.1132 21 16.2777 20.9984 17.1779 20.9249C18.0548 20.8533 18.5032 20.7234 18.816 20.564C19.5686 20.1805 20.1805 19.5686 20.564 18.816C20.7234 18.5032 20.8533 18.0548 20.9249 17.1779C20.9984 16.2777 21 15.1132 21 13.4V10.6C21 8.88684 20.9984 7.72225 20.9249 6.82208C20.8533 5.94524 20.7234 5.49684 20.564 5.18404C20.1805 4.43139 19.5686 3.81947 18.816 3.43597C18.5032 3.27659 18.0548 3.14674 17.1779 3.0751C16.2777 3.00156 15.1132 3 13.4 3Z"
                        fill="currentColor"></path>
                </svg>
            </a>

            <!-- Facebook -->
            <a href="https://www.facebook.com/sharer/sharer.php?u={{ $encoded }}" target="_blank" rel="noopener"
                class="p-2.5 bg-gray-100 rounded-xs hover:bg-gray-200 transition-colors">
                <!-- Facebook icon -->
                <svg class="size-5" fill="currentColor" viewBox="-337 273 123.5 256" xml:space="preserve">
                    <path
                        d="M-260.9,327.8c0-10.3,9.2-14,19.5-14c10.3,0,21.3,3.2,21.3,3.2l6.6-39.2c0,0-14-4.8-47.4-4.8c-20.5,0-32.4,7.8-41.1,19.3 c-8.2,10.9-8.5,28.4-8.5,39.7v25.7H-337V396h26.5v133h49.6V396h39.3l2.9-38.3h-42.2V327.8z">
                    </path>
                </svg>
            </a>

            <!-- WhatsApp -->
            <a href="https://api.whatsapp.com/send?text={{ $productName }}%20{{ $encoded }}" target="_blank"
                rel="noopener" class="p-2.5 bg-gray-100 rounded-xs hover:bg-gray-200 transition-colors">
                <!-- WhatsApp icon -->
                <svg class="size-5" viewBox="0 0 192 192" fill="none">
                    <path fill="currentColor" fill-rule="evenodd"
                        d="M96 16c-44.183 0-80 35.817-80 80 0 13.12 3.163 25.517 8.771 36.455l-8.608 36.155a6.002 6.002 0 0 0 7.227 7.227l36.155-8.608C70.483 172.837 82.88 176 96 176c44.183 0 80-35.817 80-80s-35.817-80-80-80ZM28 96c0-37.555 30.445-68 68-68s68 30.445 68 68-30.445 68-68 68c-11.884 0-23.04-3.043-32.747-8.389a6.003 6.003 0 0 0-4.284-.581l-28.874 6.875 6.875-28.874a6.001 6.001 0 0 0-.581-4.284C31.043 119.039 28 107.884 28 96Zm46.023 21.977c11.975 11.974 27.942 20.007 45.753 21.919 11.776 1.263 20.224-8.439 20.224-18.517v-6.996a18.956 18.956 0 0 0-13.509-18.157l-.557-.167-.57-.112-8.022-1.58a18.958 18.958 0 0 0-15.25 2.568 42.144 42.144 0 0 1-7.027-7.027 18.958 18.958 0 0 0 2.569-15.252l-1.582-8.021-.112-.57-.167-.557A18.955 18.955 0 0 0 77.618 52H70.62c-10.077 0-19.78 8.446-18.517 20.223 1.912 17.81 9.944 33.779 21.92 45.754Zm33.652-10.179a6.955 6.955 0 0 1 6.916-1.743l8.453 1.665a6.957 6.957 0 0 1 4.956 6.663v6.996c0 3.841-3.124 6.995-6.943 6.585a63.903 63.903 0 0 1-26.887-9.232 64.594 64.594 0 0 1-11.661-9.241 64.592 64.592 0 0 1-9.241-11.661 63.917 63.917 0 0 1-9.232-26.888C63.626 67.123 66.78 64 70.62 64h6.997a6.955 6.955 0 0 1 6.66 4.957l1.667 8.451a6.956 6.956 0 0 1-1.743 6.917l-1.12 1.12a5.935 5.935 0 0 0-1.545 2.669c-.372 1.403-.204 2.921.603 4.223a54.119 54.119 0 0 0 7.745 9.777 54.102 54.102 0 0 0 9.778 7.746c1.302.806 2.819.975 4.223.603a5.94 5.94 0 0 0 2.669-1.545l1.12-1.12Z"
                        clip-rule="evenodd"></path>
                </svg>
            </a>
        </div>

    </div>

</div>
