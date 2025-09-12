<section class="py-8 md:py-12 xl:py-16" wire:init="initialize">
    <div class="relative container grid lg:grid-cols-4 gap-5">

        {{-- Single Filter System --}}
        <div>
            {{-- Mobile Filter Button --}}
            <div class="lg:hidden mb-4">
                <button @click="$store.filter.toggle()"
                    class="w-full flex items-center justify-between gap-2 px-4 py-2 bg-primary text-white rounded-sm hover:bg-primary/90 transition-colors">
                    <span>Filters</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z">
                        </path>
                    </svg>
                </button>
            </div>

            {{-- Unified Filter Container --}}
            <div class="lg:block fixed lg:static inset-0 lg:inset-auto z-50 lg:z-auto transition-all duration-300"
                :class="$store.filter.showFilters ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">

                {{-- Mobile Backdrop (hidden on desktop) --}}
                <div class="lg:hidden absolute inset-0 bg-black bg-opacity-50" @click="$store.filter.hide()"></div>

                {{-- Filter Panel --}}
                <div class="absolute left-0 top-0 h-full lg:h-auto w-4/5 lg:w-full max-w-sm lg:max-w-none bg-light lg:bg-light shadow-xl lg:shadow-none lg:border lg:rounded-sm transform lg:transform-none transition-transform duration-300 lg:transition-none lg:sticky lg:top-40"
                    :class="$store.filter.showFilters ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">

                    {{-- Mobile Header (hidden on desktop) --}}
                    <div class="lg:hidden flex items-center justify-between p-4 border-b">
                        <h3 class="text-lg font-semibold">Filters</h3>
                        <button @click="$store.filter.hide()" class="p-1 hover:bg-gray-100 rounded">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    {{-- Filter Content (shared between mobile and desktop) --}}
                    <div class="flex-1 lg:flex-none overflow-y-auto lg:overflow-visible p-4 lg:p-5 space-y-5"
                        style="height: calc(100vh - 120px); max-height: calc(100vh - 200px);">

                        @php
                            $filters = [
                                ['title' => 'Brands', 'items' => $brands, 'key' => 'brand', 'showLogo' => true],
                                [
                                    'title' => 'Categories',
                                    'items' => $categories,
                                    'key' => 'category',
                                    'showLogo' => false,
                                ],
                            ];
                        @endphp

                        {{-- Dynamic Filters --}}
                        @foreach ($filters as $filter)
                            <div class="space-y-3 lg:border-0 border rounded-sm lg:p-0 p-4">
                                <h4 class="h5 font-open_sans">{{ $filter['title'] }}</h4>
                                <hr>
                                <ul class="space-y-1.5">
                                    @foreach ($filter['items'] as $item)
                                        @php $isActive = $item['id'] === $this->{$filter['key']}; @endphp
                                        <li>
                                            <button
                                                wire:click="toggleFilter('{{ $filter['key'] }}', {{ $item['id'] }})"
                                                onclick="window.innerWidth < 1024 ? setTimeout(() => $store.filter.hide(), 100) : null"
                                                ondblclick="$wire.set('{{ $filter['key'] }}', null); window.innerWidth < 1024 ? setTimeout(() => $store.filter.hide(), 100) : null"
                                                class="flex items-center gap-2.5 w-full hover:text-primary transition-all {{ $isActive ? 'text-primary font-semibold' : '' }}">

                                                @if ($isActive)
                                                    <span class="-mt-1 size-2.5 bg-primary rounded-full border"></span>
                                                @endif

                                                @if ($filter['showLogo'] && $item['logo'])
                                                    <img src="{{ Storage::url($item['logo']) }}"
                                                        alt="{{ $item['name'] }}" class="w-6 h-6 object-contain">
                                                @endif

                                                <span class="flex-1 flex items-center gap-3.5 text-left">
                                                    {{ $item['name'] }}
                                                    <span class="text-sm tracking-[0.175em] font-open_sans opacity-75">
                                                        ⟬{{ $item['product_count'] }}⟭
                                                    </span>
                                                </span>
                                            </button>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach

                        {{-- Price Range Filter --}}
                        <div class="space-y-3 lg:border-0 border rounded-sm lg:p-0 p-4">
                            <h4 class="h5 font-open_sans">Price Range</h4>
                            <hr>
                            <div class="flex items-center gap-3.5">
                                <input type="number" wire:model.lazy="minPrice" min="0" step="0.01"
                                    placeholder="Min"
                                    class="w-full bg-transparent px-3.5 py-1.5 border rounded-sm focus:ring-0 focus:border-primary" />
                                <span class="des">—</span>
                                <input type="number" wire:model.lazy="maxPrice" min="0" step="0.01"
                                    placeholder="Max"
                                    class="w-full bg-transparent px-3.5 py-1.5 border rounded-sm focus:ring-0 focus:border-primary" />
                            </div>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div
                        class="p-4 lg:px-5 lg:pb-5 lg:pt-0 border-t lg:border-t-0 bg-white lg:bg-transparent space-y-2">
                        <button wire:click="resetFilters"
                            onclick="window.innerWidth < 1024 ? setTimeout(() => $store.filter.hide(), 100) : null"
                            class="w-full btn btn-danger py-2.5 transition-colors">
                            Reset Filters
                        </button>
                        <button @click="$store.filter.hide()"
                            class="lg:hidden w-full btn btn-primary py-2.5 transition-colors">
                            Apply Filters
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Products Grid --}}
        <div class="lg:col-span-3">
            @if (!$isLoaded)
                <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-3 gap-2.5 md:gap-5 animate-fade-in">
                    @foreach (range(1, 6) as $i)
                        <x-skeletons.product />
                    @endforeach
                </div>
            @else
                <div wire:loading.delay.short class="w-full">
                    <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-3 gap-2.5 md:gap-5">
                        @foreach (range(1, 6) as $i)
                            <x-skeletons.product />
                        @endforeach
                    </div>
                </div>

                <div wire:loading.remove.delay>
                    @if ($products->isNotEmpty())
                        <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-3 gap-2.5 md:gap-5">
                            @foreach ($products as $product)
                                <livewire:cards.item :product="$product" :wire:key="'product-'.$product->id" />
                            @endforeach
                        </div>

                        <div class="mt-10">
                            {{ $products->links('vendor.pagination.tailwind') }}
                        </div>
                    @else
                        <x-empty-state icon="shopping-bag" message="No products found." actionLabel="Reset Filters"
                            action="resetFilters" />
                    @endif
                </div>
            @endif
        </div>
    </div>
</section>
