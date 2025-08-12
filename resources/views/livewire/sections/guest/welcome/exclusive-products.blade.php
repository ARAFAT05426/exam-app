<?php

use Livewire\Volt\Component;
use App\Models\Product;

new class extends Component {
    public $products = []; // Initialize as empty array

    public function load()
    {
        $this->products = Product::active()->inStock()->limit(6)->get();
    }
};
?>

<section wire:init="load" class="py-8 md:py-12 xl:py-16">
    <div class="container space-y-8">
        <x-sections.section-header class="mb-8" title="Exclusive Products"
            actionItem="<a href='/products' class='inline-flex items-center gap-1.5 text-sm md:text-base font-medium hover:text-primary transition-colors'>
                            Explore more
                            <svg class='size-3.5' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'>
                                <path d='M5 12h14'/>
                                <path d='m12 5 7 7-7 7'/>
                            </svg>
                        </a>" />

        {{-- Skeleton Loading Placeholder --}}
        <div wire:loading class="w-full">
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5 w-full">
                @for ($i = 0; $i < 6; $i++)
                    <x-skeletons.product />
                @endfor
            </div>
        </div>
        {{-- products --}}
        <div wire:loading.remove class="contents">
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                @forelse ($products as $product)
                    <livewire:cards.product :product="$product" :wire:key="'product-'.$product->id" />
                @empty
                    <div class="col-span-full min-h-80 flex-center">
                        <p class="text-center opacity-75">No products found.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="flex justify-center md:hidden">
            <a href="/products" class="px-6 py-2 bg-primary-500 text-white rounded-md hover:bg-primary-600 transition">
                Explore more products
            </a>
        </div>
    </div>
</section>
