<?php
// Top Header Component (responsive)
use Livewire\Volt\Component;

new class extends Component {
    //
}; ?>

<div class="bg-red-500 text-white">
    <div class="container py-1.5">
        <!-- Desktop Version -->
        <div class="hidden md:flex items-center justify-between">
            <div class="flex items-center gap-1.5">
                <svg class="-mt-0.5 w-4 h-4 lg:w-5 lg:h-5" viewBox="0 0 24 24" fill="none">
                    <path
                        d="M12 21C15.5 17.4 19 14.1764 19 10.2C19 6.22355 15.866 3 12 3C8.13401 3 5 6.22355 5 10.2C5 14.1764 8.5 17.4 12 21Z"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path
                        d="M12 12C13.1046 12 14 11.1046 14 10C14 8.89543 13.1046 8 12 8C10.8954 8 10 8.89543 10 10C10 11.1046 10.8954 12 12 12Z"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                <span class="text-sm lg:text-base truncate">{{ $site_setting->address ?? 'Address not set' }}</span>
            </div>

            <div class="flex items-center gap-2.5">
                <div class="flex items-center gap-1.5">
                    <x-icons.track class="w-4 h-4 lg:w-5 lg:h-5" />
                    <a href="{{ route('track-order') }}" class="text-sm lg:text-base whitespace-nowrap">Track Order</a>
                </div>
            </div>
        </div>

        <!-- Mobile Version -->
        <div class="flex md:hidden items-center justify-between text-sm">
            <div class="flex items-center gap-1 flex-1 min-w-0">
                <svg class="w-4 h-4 flex-shrink-0" viewBox="0 0 24 24" fill="none">
                    <path
                        d="M12 21C15.5 17.4 19 14.1764 19 10.2C19 6.22355 15.866 3 12 3C8.13401 3 5 6.22355 5 10.2C5 14.1764 8.5 17.4 12 21Z"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path
                        d="M12 12C13.1046 12 14 11.1046 14 10C14 8.89543 13.1046 8 12 8C10.8954 8 10 8.89543 10 10C10 11.1046 10.8954 12 12 12Z"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                <span class="truncate">{{ Str::limit($site_setting->address ?? 'Address not set', 25) }}</span>
            </div>

            <a href="{{ route('track-order') }}" class="flex items-center gap-1 flex-shrink-0 ml-2">
                <x-icons.track class="w-4 h-4" />
                <span>Track</span>
            </a>
        </div>
    </div>
</div>
