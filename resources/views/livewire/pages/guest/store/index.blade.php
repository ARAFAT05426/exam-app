<section class="py-8 md:py-12 xl:py-16" wire:init="initialize">
    <div class="container">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-3.5 md:gap-5">

            {{-- Mobile Filter Toggle Button --}}
            <div class="lg:hidden order-1 mb-3.5">
                <button @click="$store.filter.toggle()"
                    class="w-full flex items-center justify-between gap-3 px-4 py-3 bg-primary text-white rounded-xs hover:bg-primary/90 transition-all duration-200">
                    <span class="inline-flex items-center gap-2.5 font-medium">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.707A1 1 0 013 7V4z">
                            </path>
                        </svg>
                        <span>Filters</span>
                    </span>
                    <svg class="w-4 h-4 transform transition-transform duration-200"
                        :class="$store.filter.showFilters ? 'rotate-180' : ''" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
            </div>

            {{-- Mobile Filter Overlay --}}
            <div class="lg:hidden fixed inset-0 z-50 transition-opacity duration-300" x-show="$store.filter.showFilters"
                x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" style="display: none;">

                {{-- Backdrop --}}
                <div class="absolute inset-0 bg-black/50 backdrop-blur" @click="$store.filter.hide()"></div>

                {{-- Slide-out Panel --}}
                <div class="absolute left-0 top-0 h-full w-full max-w-sm bg-light shadow-xl transform transition-transform duration-300 flex flex-col"
                    x-show="$store.filter.showFilters" x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
                    x-transition:leave="ease-in duration-200" x-transition:leave-start="translate-x-0"
                    x-transition:leave-end="-translate-x-full">

                    {{-- Panel Header --}}
                    <div class="flex items-center justify-between p-3.5 md:p-5 border-b bg-gray-50/80">
                        <h3 class="text-lg md:text-xl font-semibold text-gray-900">Filters</h3>
                        <button @click="$store.filter.hide()"
                            class="px-2.5 py-1.5 hover:bg-gray-200 rounded-full transition-all">
                            ✕
                        </button>
                    </div>

                    {{-- Filter Content --}}
                    <div class="flex-1 overflow-y-auto p-3.5 md:p-5 space-y-6">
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

                        @foreach ($filters as $filter)
                            <div class="p-3.5 md:p-5 border-0.25 rounded-xs space-y-3.5">
                                <h4 class="h5 font-montserrat">
                                    {{ $filter['title'] }}</h4>
                                <hr class="">
                                <ul class="space-y-0.5">
                                    @foreach ($filter['items'] as $item)
                                        @php $isActive = $item['id'] == $this->{$filter['key']}; @endphp
                                        <li>
                                            <button
                                                wire:click="toggleFilter('{{ $filter['key'] }}', {{ $item['id'] }})"
                                                onclick="setTimeout(() => $store.filter.hide(), 150)"
                                                class="flex items-center gap-3 w-full transition-all duration-300">

                                                @if ($isActive)
                                                    <span
                                                        class="w-2.5 h-2.5 bg-primary rounded-full flex-shrink-0"></span>
                                                @endif

                                                @if ($filter['showLogo'] && $item['logo'])
                                                    <img src="{{ Storage::url($item['logo']) }}"
                                                        alt="{{ $item['name'] }}"
                                                        class="w-6 h-6 md:w-7 md:h-7 object-contain flex-shrink-0">
                                                @endif

                                                <div class="flex-1 flex items-center justify-between text-left min-w-0">
                                                    <span
                                                        class="truncate text-sm md:text-base {{ $isActive ? 'font-semibold text-primary' : '' }}">
                                                        {{ $item['name'] }}
                                                    </span>
                                                    <span
                                                        class="text-xs md:text-sm tracking-wide font-montserrat opacity-75 bg-gray-100 px-2.5 py-1 rounded-full flex-shrink-0 ml-2">
                                                        {{ $item['product_count'] }}
                                                    </span>
                                                </div>
                                            </button>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach

                        {{-- Price Range Filter --}}
                        <div class="p-3.5 md:p-5 border-0.25 rounded-xs space-y-3.5">
                            <h4 class="h5 font-montserrat">Price Range</h4>
                            <hr class="">
                            <div class="flex flex-col md:flex-row items-center gap-3">
                                <input type="number" wire:model.lazy="minPrice" min="0" step="0.01"
                                    placeholder="Min Price"
                                    class="w-full px-3.5 py-2.5 text-sm md:text-base border-0.25 rounded-xs outline-none focus:ring-0" />
                                <span class="des font-medium hidden md:block">—</span>
                                <input type="number" wire:model.lazy="maxPrice" min="0" step="0.01"
                                    placeholder="Max Price"
                                    class="w-full px-3.5 py-2.5 text-sm md:text-base border-0.25 rounded-xs outline-none focus:ring-0" />
                            </div>
                        </div>
                    </div>

                    {{-- Panel Footer --}}
                    <div class="p-3.5 md:p-5 border-t-0.25 space-y-2.5">
                        <button wire:click="resetFilters" onclick="setTimeout(() => $store.filter.hide(), 150)"
                            class="w-full btn btn-danger py-3 text-sm md:text-base font-medium rounded-xs transition-all duration-200">
                            Reset All Filters
                        </button>
                        <button @click="$store.filter.hide()"
                            class="w-full btn btn-primary py-3 text-sm md:text-base font-medium rounded-xs transition-all duration-200">
                            Apply Filters
                        </button>
                    </div>
                </div>
            </div>

            {{-- Desktop Filters Sidebar --}}
            <aside class="hidden lg:block lg:col-span-1 order-2 lg:order-1">
                <div class="sticky top-24 space-y-5">
                    @foreach ($filters as $filter)
                        <div class="p-3.5 md:p-5 border-0.25 rounded-xs hover:shadow-sm transition-shadow duration-200">
                            <h4 class="h5 font-montserrat mb-3.5">{{ $filter['title'] }}
                            </h4>
                            <hr class="mb-3.5">
                            <ul class="space-y-1">
                                @foreach ($filter['items'] as $item)
                                    @php $isActive = $item['id'] == $this->{$filter['key']}; @endphp
                                    <li>
                                        <button wire:click="toggleFilter('{{ $filter['key'] }}', {{ $item['id'] }})"
                                            class="flex items-center gap-2.5 w-full transition-all duration-300">

                                            @if ($isActive)
                                                <span class="w-2.5 h-2.5 bg-primary rounded-full flex-shrink-0"></span>
                                            @endif

                                            @if ($filter['showLogo'] && $item['logo'])
                                                <img src="{{ Storage::url($item['logo']) }}" alt="{{ $item['name'] }}"
                                                    class="w-7 h-7 object-contain flex-shrink-0">
                                            @endif

                                            <div class="flex-1 flex items-center justify-between text-left min-w-0">
                                                <span
                                                    class="truncate {{ $isActive ? 'font-semibold text-primary' : '' }}">
                                                    {{ $item['name'] }}
                                                </span>
                                                <span
                                                    class="text-sm tracking-wide font-montserrat opacity-75 bg-gray-100 px-2.5 py-1 rounded-full flex-shrink-0 ml-2">
                                                    {{ $item['product_count'] }}
                                                </span>
                                            </div>
                                        </button>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach

                    {{-- Desktop Price Range --}}
                    <div class="p-3.5 md:p-5 border rounded-xs hover:shadow-sm transition-shadow duration-200">
                        <h4 class="h5 font-montserrat mb-3.5">Price Range</h4>
                        <hr class="mb-3.5">
                        <div class="flex items-center gap-3">
                            <input type="number" wire:model.lazy="minPrice" min="0" step="0.01"
                                placeholder="Min"
                                class="w-full px-3.5 py-2.5 border-0.25 rounded-xs outline-none focus:ring-0 transition-all" />
                            <span class="des font-medium">—</span>
                            <input type="number" wire:model.lazy="maxPrice" min="0" step="0.01"
                                placeholder="Max"
                                class="w-full px-3.5 py-2.5 border-0.25 rounded-xs outline-none focus:ring-0 transition-all" />
                        </div>
                    </div>

                    <button wire:click="resetFilters"
                        class="w-full btn btn-outline btn-danger py-3 font-medium rounded-lg transition-all duration-200 hover:shadow-md">
                        Reset All Filters
                    </button>
                </div>
            </aside>

            {{-- Products Grid --}}
            <div class="lg:col-span-3 order-1 lg:order-2">
                @if (!$isLoaded)
                    {{-- Initial Loading Skeletons --}}
                    <div
                        class="grid grid-cols-1 xs:grid-cols-2 md:grid-cols-2 lg:grid-cols-2 xl:grid-cols-3 gap-2.5 md:gap-5 animate-fade-in">
                        @foreach (range(1, 6) as $i)
                            <x-skeletons.product />
                        @endforeach
                    </div>
                @else
                    {{-- Loading State --}}
                    <div wire:loading.delay.short class="w-full">
                        <div
                            class="grid grid-cols-1 xs:grid-cols-2 md:grid-cols-2 lg:grid-cols-2 xl:grid-cols-3 gap-2.5 md:gap-5">
                            @foreach (range(1, 6) as $i)
                                <x-skeletons.product />
                            @endforeach
                        </div>
                    </div>

                    {{-- Products Content --}}
                    <div wire:loading.remove.delay>
                        @if ($products->isNotEmpty())
                            <div
                                class="grid grid-cols-1 xs:grid-cols-2 md:grid-cols-2 lg:grid-cols-2 xl:grid-cols-3 gap-2.5 md:gap-5">
                                @foreach ($products as $product)
                                    <livewire:cards.item :product="$product" :wire:key="'product-'.$product->id" />
                                @endforeach
                            </div>

                            {{-- Pagination --}}
                            <div class="mt-8 md:mt-10 lg:mt-12">
                                {{ $products->links('vendor.pagination.tailwind') }}
                            </div>
                        @else
                            {{-- Empty State --}}
                            <div class="py-12 md:py-16 lg:py-20">
                                <x-empty-state icon="shopping-bag" message="No products found matching your criteria."
                                    actionLabel="Reset All Filters" action="resetFilters" />
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
