<?php

use Illuminate\Database\Eloquent\Collection;
use Livewire\Volt\Component;
use App\Models\Category;
use App\Models\Package;

new class extends Component {
    /**
     * The category model passed from the view.
     */
    public Category $category;

    /**
     * The collection of packages for this category.
     */
    public Collection $packages;

    /**
     * Mount method to fetch packages for the category.
     */
    public function mount(Category $category): void
    {
        $this->packages = $category->packages()->active()->orderBy('order')->get();
    }
}; ?>

<section class="py-6 sm:py-8 md:py-10 lg:py-12 xl:py-16">
    <div class="container space-y-5 md:space-y-8 xl:space-y-14">
        <div class="text-center space-y-3.5 md:space-y-5">
            <h2 class="h2 font-bold capitalize">{{ $category->name }} Plans</h2>
            <p class="text-base md:text-lg font-semibold">
                {{ $category->description ?? 'Choose the perfect plan for your needs.' }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-8">
            @forelse($packages as $index => $package)
                <div>
                    <livewire:cards.pricing :package="$package" :index="$index" :key="'package-' . $package->id" />
                </div>
            @empty
                <div class="col-span-full w-full">
                    <div class="text-center py-12">
                        <p class="text-base sm:text-lg opacity-85">
                            There are currently no packages available in this category.
                        </p>
                    </div>
                </div>
            @endforelse
        </div>

    </div>
</section>
