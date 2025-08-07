<section class="py-8 md:py-12 xl:py-16" wire:init="initialize">
    <div class="container">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            {{-- Sidebar Filters --}}
            <aside class="h-fit space-y-5">
                {{-- Categories Filter --}}
                <div class="p-5 space-y-3 border-0.25 rounded-sm">
                    <h4 class="h5 font-playfair">Categories</h4>
                    <hr>
                    <ul class="space-y-1">
                        @foreach ($categories as $category)
                            @php
                                // Check if current category or any of its children is active
                                $active = $category['id'] == $this->category;
                                $has_active_child = false;

                                if (!empty($category['children'])) {
                                    $has_active_child = collect($category['children'])->contains('id', $this->category);
                                }

                                $highlight = $active || $has_active_child;
                            @endphp

                            <li x-data="{ expanded: {{ $highlight ? 'true' : 'false' }} }">
                                <div class="flex-between">
                                    <button wire:click="toggleCategory({{ $category['id'] }})"
                                        ondblclick="$wire.set('category', null)"
                                        class="flex items-center gap-1.5 hover:text-primary transition-all {{ $highlight ? 'text-primary font-semibold' : '' }}">

                                        @if ($highlight)
                                            <span class="-mt-1 size-2.5 bg-primary rounded-full border-0.25"></span>
                                        @endif

                                        <span class="flex items-center gap-3.5">
                                            {{ $category['name'] }}
                                            <span
                                                class="text-sm tracking-[0.175em] font-playfair opacity-75">⟬{{ $category['product_count'] }}⟭
                                            </span>
                                        </span>
                                    </button>

                                    @if (!empty($category['children']))
                                        <button @click="expanded = !expanded" class="mr-1 des hover:text-primary">
                                            <span x-show="!expanded">
                                                <svg class="size-3.5" viewBox="0 0 24 24" fill="none">
                                                    <path d="M4 12H20M12 4V20" stroke="currentColor" stroke-width="2"
                                                        stroke-linecap="round" stroke-linejoin="round"></path>
                                                </svg>
                                            </span>
                                            <span x-show="expanded">
                                                <svg class="size-3.5" viewBox="0 0 24 24" fill="none">
                                                    <path
                                                        d="M2 12C2 11.4477 2.44772 11 3 11H21C21.5523 11 22 11.4477 22 12C22 12.5523 21.5523 13 21 13H3C2.44772 13 2 12.5523 2 12Z"
                                                        fill="currentColor"></path>
                                                </svg>
                                            </span>
                                        </button>
                                    @else
                                        <span class="w-4 mr-1"></span>
                                    @endif
                                </div>

                                {{-- Children --}}
                                @if (!empty($category['children']))
                                    <ul x-show="expanded"
                                        class="ml-1.5 pt-1.5 text-sm space-y-2.5 border-l-0.25 border-dashed"
                                        x-collapse>
                                        @foreach ($category['children'] as $child)
                                            <li>
                                                <button wire:click="toggleCategory({{ $child['id'] }})"
                                                    ondblclick="$wire.set('category', null)"
                                                    class="relative flex items-center gap-2.5 pl-3.5 before:-mt-0.5 before:absolute before:inset-y-1/2 before:left-0 before:h-px before:w-3 before:border-t before:border-dashed transition-all duration-500
                                    {{ $child['id'] == $this->category ? 'text-primary font-semibold' : '' }}">
                                                    <span>{{ $child['name'] }}</span>
                                                </button>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Brands Filter --}}
                <div class="p-5 space-y-3 border-0.25 rounded-sm">
                    <h4 class="h5 font-playfair">Brands</h4>
                    <hr>
                    <ul class="space-y-2.5">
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
                                        <img src="{{ $brand['logo'] }}" alt="{{ $brand['name'] }}"
                                            class="w-6 h-6 object-contain">
                                    @endif

                                    {{-- Brand Name --}}
                                    <span class="flex-1 flex items-center gap-3.5">{{ $brand['name'] }}
                                        <span
                                            class="text-sm tracking-[0.175em] font-playfair opacity-75">⟬{{ $brand['product_count'] }}⟭</span>
                                    </span>
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Price Range Filter --}}
                <div class="p-5 space-y-3 border-0.25 rounded-sm">
                    <h4 class="h5 font-playfair">Price Range</h4>
                    <hr class="">
                    <div class="flex items-center gap-3.5">
                        <input type="number" wire:model.lazy="minPrice" min="0" step="0.01" placeholder="Min"
                            class="w-full bg-transparent px-3.5 py-1.5 border-0.25 rounded-sm focus:ring-0 focus:border-primary" />
                        <span class="text-gray-400">-</span>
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
