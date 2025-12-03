<?php

use Livewire\Volt\Component;
use App\Models\Package;

new class extends Component {
    public Package $package;

    public function mount(): void
    {
        // You could add any additional data loading here if needed
    }

    public function getFormattedPriceProperty()
    {
        if ($this->package->price > 0) {
            return '$' . number_format($this->package->price, 2);
        }
        return 'Free';
    }
}; ?>

<section class="p-5 md:p-8 bg-background space-y-5 shadow-3d">
    <h2 class="h5 font-medium">{{ $package->name }}</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5 md:gap-5">
        <div class="p-2.5 md:p-3.5 bg-surface border-0.25 border-opacity-35">
            <div class="flex gap-2.5">
                <svg class="size-12 md:size-16 opacity-75" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div class="mt-0.5">
                    <p class="md:text-lg">Duration</p>
                    <p class="h7 font-medium capitalize">{{ $package->duration }} MINUTES</p>
                </div>
            </div>
        </div>

        <div class="p-2.5 md:p-3.5 bg-surface border-0.25 border-opacity-35">
            <div class="flex gap-2.5">
                <svg class="size-12 md:size-16 opacity-75" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div class="mt-0.5">
                    <p class="md:text-lg">Passing Score</p>
                    <p class="h7 font-medium capitalize">{{ $package->passing_score ?? 'NOT APPLICABLE' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="prose prose-sm sm:prose-base md:prose-lg max-w-none">
        {!! $package->description !!}
    </div>

    <div class="prose prose-sm sm:prose-base md:prose-lg max-w-none">
        {!! $package->instructions !!}
    </div>

    <a href="{{ route('user.dashboard.exam', $package->slug) }}"
        class="w-full inline-block text-center btn-primary px-5 py-3.5 ">
        Start Exam
    </a>
</section>
