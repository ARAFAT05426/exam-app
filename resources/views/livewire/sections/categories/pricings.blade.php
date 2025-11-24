<?php

use Livewire\Volt\Component;
use App\Models\Category;
use App\Models\Package;
use Illuminate\Database\Eloquent\Collection;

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
     * Mapping of billing interval values to human-readable labels.
     */
    public array $intervals = [
        'one_time' => 'One Time',
        'monthly' => 'Monthly',
        'yearly' => 'Yearly',
    ];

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
            <h2 class="h2 font-bold capitalize">{{ $category->name }}
                Plans</h2>
            <p class="text-base md:text-lg font-semibold">
                {{ $category->description ?? 'Choose the perfect plan for your needs.' }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-8">
            @forelse($packages as $index => $package)
                <div class="w-full">
                    <div
                        class="relative h-full flex flex-col p-5 md:p-8 space-y-3.5 md:space-y-5 rounded-xl shadow-3d overflow-hidden
                        {{ $index === 1 ? 'border-2.5 border-primary shadow-xl' : 'border-0.25 shadow' }}">

                        @if ($index === 1)
                            <div
                                class="absolute top-0 right-0 px-3.5 py-1.5 bg-primary text-white text-sm md:text-base font-bold rounded-bl">
                                Popular
                            </div>
                        @endif

                        <div>
                            <span class="block h5 font-bold capitalize">{{ $package->name }}</span>
                        </div>

                        <div class="flex items-end -space-x-1.5">
                            <h3 class="h3 font-bold">
                                {{ $site_setting->currency_symbol }}{{ number_format($package->price, 2) }}/</h3>
                            <span class="text-base md:text-lg font-medium uppercase opacity-85">One Time</span>
                        </div>
                        <p class="text-base md:text-lg">
                            {{ $package->description }}
                        </p>

                        <div class="flex-grow pt-1.5 md:pt-2.5 space-y-1.5 md:space-y-2.5">
                            @if ($package->features && !empty($package->features))
                                @foreach ($package->features as $feature)
                                    <p class="flex gap-1.5 text-base md:text-lg font-semibold">
                                        <span class="flex-shrink-0">
                                            <svg class="mt-1.5 size-6 text-primary" viewBox="0 0 20 20"
                                                fill="currentColor">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </span>
                                        <span>{{ $feature }}</span>
                                    </p>
                                @endforeach
                            @else
                                <p class="flex items-center gap-1.5 text-base md:text-lg font-semibold">
                                    <span class="flex-shrink-0">
                                        <svg class="mt-1.5 size-6 text-primary" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                    <span>All features included</span>
                                </p>
                            @endif
                        </div>

                        <a href="javascript:void(0)" class="w-full mt-auto btn-primary p-2.5 md:p-3.5 rounded-xl">
                            Choose {{ $package->name }}
                        </a>

                        <div>
                            <span class="absolute top-0 left-0 -z-1">
                                <svg width="294" height="190" viewBox="0 0 294 190" fill="none">
                                    <path
                                        d="M199.25 163.88C109.57 215.656 -5.10297 184.93 -56.8797 95.2499C-108.656 5.57007 -77.9297 -109.103 11.7501 -160.88C101.43 -212.656 216.103 -181.93 267.88 -92.25C319.657 -2.57014 288.93 112.103 199.25 163.88Z"
                                        fill="url(#paint0_linear_100_168)"></path>
                                    <defs>
                                        <linearGradient id="paint0_linear_100_168" x1="-53.0679" y1="-96.4761"
                                            x2="331.837" y2="237.372" gradientUnits="userSpaceOnUse">
                                            <stop stop-color="#E4F2FE"></stop>
                                            <stop offset="1" stop-color="#E4F2FE" stop-opacity="0"></stop>
                                        </linearGradient>
                                    </defs>
                                </svg>
                            </span>
                            <span class="absolute top-0 right-0 -z-1">
                                <svg width="138" height="104" viewBox="0 0 138 104" fill="none">
                                    <path
                                        d="M161 23.5C161 67.9589 124.959 104 80.5 104C36.0411 104 0 67.9589 0 23.5C0 -20.9589 36.0411 -57 80.5 -57C124.959 -57 161 -20.9589 161 23.5Z"
                                        fill="url(#paint0_linear_100_167)"></path>
                                    <defs>
                                        <linearGradient id="paint0_linear_100_167" x1="149.5" y1="72.5"
                                            x2="-51.5" y2="-35" gradientUnits="userSpaceOnUse">
                                            <stop stop-color="#FFEEFE"></stop>
                                            <stop offset="1" stop-color="#FFEEFE" stop-opacity="0"></stop>
                                        </linearGradient>
                                    </defs>
                                </svg>
                            </span>
                            <span class="absolute top-0 right-32 -z-1">
                                <svg width="63" height="30" viewBox="0 0 63 30" fill="none">
                                    <circle cx="7.21563" cy="10.1013" r="1.14106"
                                        transform="rotate(-118.771 7.21563 10.1013)" fill="#8B5CF6"></circle>
                                    <circle cx="24.8191" cy="0.43515" r="1.14106"
                                        transform="rotate(-118.771 24.8191 0.43515)" fill="#8B5CF6"></circle>
                                    <circle cx="16.7716" cy="27.5037" r="1.14106"
                                        transform="rotate(-118.771 16.7716 27.5037)" fill="#8B5CF6"></circle>
                                    <circle cx="2.38256" cy="1.2995" r="1.14106"
                                        transform="rotate(-118.771 2.38256 1.2995)" fill="#8B5CF6"></circle>
                                    <circle cx="25.5737" cy="22.6717" r="1.14106"
                                        transform="rotate(-118.771 25.5737 22.6717)" fill="#8B5CF6"></circle>
                                    <circle cx="34.3754" cy="17.8386" r="1.14106"
                                        transform="rotate(-118.771 34.3754 17.8386)" fill="#8B5CF6"></circle>
                                    <circle cx="43.1771" cy="13.0056" r="1.14106"
                                        transform="rotate(-118.771 43.1771 13.0056)" fill="#8B5CF6"></circle>
                                    <circle cx="51.9788" cy="8.17249" r="1.14106"
                                        transform="rotate(-118.771 51.9788 8.17249)" fill="#8B5CF6"></circle>
                                    <circle cx="60.5805" cy="3.44925" r="1.14106"
                                        transform="rotate(-118.771 60.5805 3.44925)" fill="#8B5CF6"></circle>
                                    <circle cx="11.9389" cy="18.7029" r="1.14106"
                                        transform="rotate(-118.771 11.9389 18.7029)" fill="#8B5CF6"></circle>
                                    <circle cx="20.7405" cy="13.8698" r="1.14106"
                                        transform="rotate(-118.771 20.7405 13.8698)" fill="#8B5CF6"></circle>
                                    <circle cx="29.5423" cy="9.0368" r="1.14106"
                                        transform="rotate(-118.771 29.5423 9.0368)" fill="#8B5CF6"></circle>
                                    <circle cx="38.344" cy="4.2038" r="1.14106"
                                        transform="rotate(-118.771 38.344 4.2038)" fill="#8B5CF6"></circle>
                                    <circle cx="47.1458" cy="-0.62915" r="1.14106"
                                        transform="rotate(-118.771 47.1458 -0.62915)" fill="#8B5CF6"></circle>
                                </svg>
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full w-full">
                    <div class="text-center py-12">
                        <p class="text-base sm:text-lg opacity-85">There are currently no packages available in this
                            category.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>
