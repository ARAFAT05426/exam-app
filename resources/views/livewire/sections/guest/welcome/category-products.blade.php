<?php

use App\Models\Product;
use App\Models\ProductCategory;
use function Livewire\Volt\{state, mount, action};

state([
    // Load active categories with product counts, limit 5, select only needed columns
    'categories' => fn() => ProductCategory::query()
        ->where('status', 'active')
        ->withCount('products')
        ->orderByDesc('products_count')
        ->limit(5)
        ->get(['id', 'name']),

    // Default selected category is first category's id, or null if none
    'selected' => fn() => $this->categories->first()?->id,

    // Load latest 8 products for selected category, select only needed columns
    'products' => fn() => $this->selected
        ? Product::where('product_category_id', $this->selected)
            ->active()
            ->latest()
            ->limit(8)
            ->get(['id', 'name', 'slug', 'price', 'image'])
        : collect(),
]);

// Category selection method to update selected and products reactively
$select = action(function ($categoryId) {
    $this->selected = $categoryId;

    // Update products for the newly selected category
    $this->products = Product::where('product_category_id', $this->selected)
        ->latest()
        ->limit(8)
        ->get(['id', 'name', 'slug', 'price', 'image']);
}); ?>

<section class="py-8 md:py-12 xl:py-16">
    <div class="container space-y-8">
        <x-sections.section-header title="Exclusive Products"
            actionItem="
                <a href='/products' class='inline-flex items-center gap-1.5 text-sm md:text-base font-medium hover:text-primary transition-colors'>
                    Explore more
                    <svg class='size-3.5' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'>
                        <path d='M5 12h14'/>
                        <path d='m12 5 7 7-7 7'/>
                    </svg>
                </a>" />

        {{-- Category Tabs --}}
        <div class="flex flex-wrap gap-2 md:gap-4 border-b border-gray-200 pb-2">
            @foreach ($this->categories as $category)
                <button wire:click="select({{ $category->id }})" @class([
                    'text-sm md:text-base font-medium px-2.5 py-0.5 transition-all relative',
                    'text-primary' => $this->selected == $category->id,
                    'hover:text-primary' => $this->selected != $category->id,
                ])>
                    {{ $category->name }}
                    @if ($this->selected == $category->id)
                        <span class="absolute left-0 bottom-0 w-full h-0.5 bg-primary -mb-2"></span>
                    @endif
                </button>
            @endforeach
        </div>

        {{-- Loading State --}}
        <div wire:loading wire:target="select" class="w-full">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-5">
                @foreach (range(1, 8) as $i)
                    <x-skeletons.product />
                @endforeach
            </div>
        </div>

        {{-- Products Grid --}}
        <div wire:loading.remove wire:target="select"
            class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-5">
            @forelse ($this->products as $product)
                <livewire:cards.product :product="$product" :wire:key="'product-'.$product->id" />
            @empty
                <div class="col-span-full min-h-80 flex items-center justify-center">
                    <p class="text-center opacity-75">No products found in this category.</p>
                </div>
            @endforelse
        </div>

        {{-- Mobile Explore Button --}}
        <div class="flex justify-center md:hidden pt-4">
            <a href="/products" class="px-6 py-2 bg-primary-500 text-white rounded-md hover:bg-primary-600 transition">
                Explore more products
            </a>
        </div>
    </div>
</section>
