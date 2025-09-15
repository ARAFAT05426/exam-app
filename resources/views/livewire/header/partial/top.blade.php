<?php
// Top Header Component (responsive)
use Livewire\Volt\Component;

new class extends Component {
    //
}; ?>

<section class="container flex items-center justify-between py-1.5 md:py-2.5">
    <div class="flex items-center gap-1">
        <x-icons.location class="-mt-0.5 size-3.5 md:size-5" />
        <span class="des truncate">{{ $site_setting->address ?? 'Address not set' }}</span>
    </div>

    <div class="flex items-center gap-1.5">
        <div class="flex items-center gap-2.5">
            <div class="flex items-center gap-1.5">
                <x-icons.track class="-mt-0.5 size-3.5 md:size-5" />
                <a href="{{ route('track-order') }}" class="des whitespace-nowrap">Track Order</a>
            </div>
        </div>

        <!-- Vertical Divider -->
        <div class="h-3.5 w-px border-r"></div>

        <div class="flex items-center gap-2.5">
            <div class="flex items-center gap-0.5">
                <span class="des truncate">ENG</span>
                <x-icons.down class="-mt-0.5 size-2.5 md:size-3.5 rotate-90" />
            </div>
        </div>
    </div>
</section>
