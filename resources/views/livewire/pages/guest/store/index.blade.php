<section class="py-8 md:py-12 xl:py-16" wire:init="initialize">
    <div class="relative container">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            {{-- Sidebar Filters --}}
            <aside class="static md:sticky top-40 h-fit space-y-5">

                {{-- Brands Filter --}}
                <div class="p-5 space-y-3 border-0.25 rounded-sm">
                    <h4 class="h5 font-open_Sans">Brands</h4>
                    <hr>
                    <ul class="space-y-1.5">
                        @foreach ($brands as $brand)
                            @php
                                $isActive = $brand['id'] === $this->brand;
                            @endphp
                            <li>
                                <button wire:click="toggleBrand({{ $brand['id'] }})"
                                    ondblclick="$wire.set('brand', null)"
                                    class="flex items-center gap-2.5 w-full hover:text-primary transition-all {{ $isActive ? 'text-primary font-semibold' : '' }}">

                                    {{-- Active Dot --}}
                                    @if ($isActive)
                                        <span class="-mt-1 size-2.5 bg-primary rounded-full border-0.25"></span>
                                    @else
                                    @endif

                                    {{-- Brand Logo --}}
                                    @if ($brand['logo'])
                                        <img src="{{ Storage::url($brand['logo']) }}" alt="{{ $brand['name'] }}"
                                            class="w-6 h-6 object-contain">
                                    @endif

                                    {{-- Brand Name --}}
                                    <span class="flex-1 flex items-center gap-3.5 text-left">{{ $brand['name'] }}
                                        <span
                                            class="text-sm tracking-[0.175em] font-open_Sans opacity-75">⟬{{ $brand['product_count'] }}⟭</span>
                                    </span>
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Categories Filter --}}
                <div class="p-5 space-y-3 border-0.25 rounded-sm">
                    <h4 class="h5 font-open_Sans">Categories</h4>
                    <hr>
                    <ul class="space-y-1">
                        @foreach ($categories as $category)
                            @php
                                $highlight = $category['id'] == $this->category;
                            @endphp

                            <li>
                                <button wire:click="toggleCategory({{ $category['id'] }})"
                                    ondblclick="$wire.set('category', null)"
                                    class="flex items-center gap-1.5 hover:text-primary transition-all {{ $highlight ? 'text-primary font-semibold' : '' }}">

                                    @if ($highlight)
                                        <span class="-mt-1 size-2.5 bg-primary rounded-full border-0.25"></span>
                                    @endif

                                    <span class="flex items-center gap-3.5 text-left">
                                        {{ $category['name'] }}
                                        <span class="text-sm tracking-[0.175em] font-open_Sans opacity-75">
                                            ⟬{{ $category['product_count'] }}⟭
                                        </span>
                                    </span>
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Price Range Filter --}}
                <div class="p-5 space-y-3 border-0.25 rounded-sm">
                    <h4 class="h5 font-open_Sans">Price Range</h4>
                    <hr class="">
                    <div class="flex items-center gap-3.5">
                        <input type="number" wire:model.lazy="minPrice" min="0" step="0.01" placeholder="Min"
                            class="w-full bg-transparent px-3.5 py-1.5 border-0.25 rounded-sm focus:ring-0 focus:border-primary" />
                        <span class="des">—</span>
                        <input type="number" wire:model.lazy="maxPrice" min="0" step="0.01" placeholder="Max"
                            class="w-full bg-transparent px-3.5 py-1.5 border-0.25 rounded-sm focus:ring-0 focus:border-primary" />
                    </div>
                </div>

                <button wire:click="resetFilters" class="w-full btn btn-danger py-2.5 transition-colors">
                    Reset Filters
                </button>
            </aside>

            {{-- Products Grid --}}
            <div class="lg:col-span-3">
                @if (!$isLoaded)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 animate-fade-in">
                        @foreach (range(1, 6) as $i)
                            <x-skeletons.product />
                        @endforeach
                    </div>
                @else
                    <div wire:loading.delay.short class="w-full">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                            @foreach (range(1, 6) as $i)
                                <x-skeletons.product />
                            @endforeach
                        </div>
                    </div>

                    <div wire:loading.remove.delay>
                        @if ($products->isNotEmpty())
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-8">
                                @foreach ($products as $product)
                                    <livewire:cards.product :product="$product" :wire:key="'product-' . $product->id" />
                                @endforeach
                            </div>

                            <div class="mt-10">
                                {{ $products->links('vendor.pagination.tailwind') }}
                            </div>
                        @else
                            <x-empty-state icon="shopping-bag" message="No products found matching your criteria."
                                actionLabel="Reset Filters" action="resetFilters" />
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
