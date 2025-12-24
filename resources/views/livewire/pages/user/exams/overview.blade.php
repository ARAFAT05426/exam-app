<?php

use Livewire\Volt\Component;
use App\Models\Package;

new class extends Component {
    public Package $package;

    public function mount(): void
    {
        $this->package->loadCount('questions');
    }

    public function getFormattedPriceProperty(): string
    {
        return $this->package->price > 0
            ? '$' . number_format($this->package->price, 2)
            : 'Free';
    }
};?>

<section class="p-5 md:p-8 bg-background space-y-5 shadow-3d">
    <h2 class="h5 font-medium">{{ $package->name }}</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5 md:gap-5">

        <!-- Duration -->
        <div class="p-2.5 md:p-3.5 bg-surface border-0.25 border-opacity-35">
            <div class="flex gap-2.5">
                <svg class="size-12 md:size-16 opacity-75" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div class="mt-0.5">
                    <p class="md:text-lg">Tijdsduur</p>
                    <p class="h7 font-medium">
                        {{ $package->duration ? $package->duration . ' minuten' : 'no minuten' }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Questions Count -->
        <div class="p-2.5 md:p-3.5 bg-surface border-0.25 border-opacity-35">
            <div class="flex gap-2.5">
                <svg class="size-12 md:size-16 opacity-75" viewBox="0 0 24 24" fill="none">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M10.5 11.25H16.5V12.75H10.5V11.25Z"
                        fill="currentColor">
                    </path>
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M10.5 7.5H16.5V9H10.5V7.5Z" fill="currentColor">
                    </path>
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M10.5 15H16.5V16.5H10.5V15Z" fill="currentColor">
                    </path>
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M7.5 7.5H9V9H7.5V7.5Z" fill="currentColor"></path>
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M7.5 11.25H9V12.75H7.5V11.25Z" fill="currentColor">
                    </path>
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M7.5 15H9V16.5H7.5V15Z" fill="currentColor"></path>
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M3.75 4.5L4.5 3.75H19.5L20.25 4.5V19.5L19.5 20.25H4.5L3.75 19.5V4.5ZM5.25 5.25V18.75H18.75V5.25H5.25Z"
                        fill="currentColor"></path>
                </svg>
                <div class="mt-0.5">
                    <p class="md:text-lg">Aantal vragen</p>
                    <p class="h7 font-medium">
                        {{ $package->questions_count }}
                    </p>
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
        class="w-full inline-block text-center btn-primary px-5 py-3.5">
        Start examen
    </a>
</section>