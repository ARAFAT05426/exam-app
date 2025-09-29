<section class="py-8 md:py-12 xl:py-16" wire:init="load">
    <div class="container">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            {{-- Sidebar Filters --}}
            <aside class="h-fit space-y-5">
                {{-- Categories --}}
                <div class="p-5 space-y-3 border-0.25 rounded-xs">
                    <h4 class="h5 font-montserrat">Categories</h4>
                    <hr>
                    <ul class="-space-y-0.5">
                        <li>
                            <button wire:click="resetFilters" class="text-sm hover:text-primary font-medium">
                                All Categories
                            </button>
                        </li>
                        @foreach ($categories as $cat)
                            <li>
                                <button wire:click="$set('category', {{ $cat['id'] }})"
                                    class="text-sm hover:text-primary {{ $cat['id'] == $category ? 'text-primary font-bold' : '' }}">
                                    {{ $cat['name'] }}
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Price Range --}}
                <div class="p-5 space-y-3 border-0.25 rounded-xs">
                    <h4 class="h5 font-montserrat">Price Range</h4>
                    <hr>
                    <div class="flex items-center gap-3.5">
                        <input type="number" wire:model.lazy="min" min="0" step="0.01" placeholder="Min"
                            class="w-full bg-transparent px-3.5 py-1.5 border-0.25 rounded-xs focus:ring-0" />
                        <span>-</span>
                        <input type="number" wire:model.lazy="max" min="0" step="0.01" placeholder="Max"
                            class="w-full bg-transparent px-3.5 py-1.5 border-0.25 rounded-xs focus:ring-0" />
                    </div>
                </div>

                <button wire:click="resetFilters" class="w-full btn-danger py-2.5">
                    Reset Filters
                </button>
            </aside>

            {{-- Products --}}
            <div class="lg:col-span-3">
                @if (!$loaded)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 animate-fade-in">
                        @foreach (range(1, $count) as $i)
                            <x-skeletons.product />
                        @endforeach
                    </div>
                @else
                    <div wire:loading.delay.short class="w-full">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                            @foreach (range(1, $count) as $i)
                                <x-skeletons.product />
                            @endforeach
                        </div>
                    </div>

                    <div wire:loading.remove.delay>
                        @if ($this->products->isNotEmpty())
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-8">
                                @foreach ($this->products as $product)
                                    <livewire:cards.product :product="$product" :wire:key="'product-'.$product->id" />
                                @endforeach
                            </div>

                            <div class="mt-10">
                                {{ $this->products->links('vendor.pagination.tailwind') }}
                            </div>
                        @else
                            <x-empty-state message="No products found." />
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
