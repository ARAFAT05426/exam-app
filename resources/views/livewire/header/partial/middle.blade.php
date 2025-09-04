<?php
// Middle Header Component (responsive)
use Livewire\Volt\Component;

new class extends Component {
    //
}; ?>

<div class="bg-dark text-white">
    <div class="container py-2.5">
        <div class="flex items-center justify-between gap-3 lg:gap-5">
            <!-- Logo -->
            <div class="flex-shrink-0">
                <x-common.application-logo href="{{ route('home') }}"
                    class="w-12 h-auto sm:w-16 md:w-20 lg:w-24 xl:w-28 text-primary" />
            </div>

            <!-- Search Bar -->
            <div class="flex-1 max-w-md lg:max-w-lg xl:max-w-xl mx-2.5 lg:mx-5">
                <livewire:header.partial.search-bar />
            </div>

            <!-- User Actions -->
            <div class="flex items-center gap-2 sm:gap-3 lg:gap-5">
                @guest
                    <!-- Desktop Account Link -->
                    <a class="hidden lg:flex items-center gap-1.5" href="{{ route('login') }}">
                        <svg class="w-8 h-8 xl:w-12 xl:h-12" viewBox="0 0 24 24" fill="none">
                            <circle cx="12" cy="6" r="4" stroke="currentColor" stroke-width="1.5"></circle>
                            <path
                                d="M15 20.6151C14.0907 20.8619 13.0736 21 12 21C8.13401 21 5 19.2091 5 17C5 14.7909 8.13401 13 12 13C15.866 13 19 14.7909 19 17C19 17.3453 18.9234 17.6804 18.7795 18"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                        </svg>
                        <div class="text-left">
                            <h6 class="text-sm xl:text-base font-semibold">Account</h6>
                            <p class="text-xs opacity-75 italic">Login</p>
                        </div>
                    </a>

                    <!-- Mobile/Tablet Account Link -->
                    <a class="lg:hidden p-2" href="{{ route('login') }}" title="Account">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none">
                            <circle cx="12" cy="6" r="4" stroke="currentColor" stroke-width="1.5"></circle>
                            <path
                                d="M15 20.6151C14.0907 20.8619 13.0736 21 12 21C8.13401 21 5 19.2091 5 17C5 14.7909 8.13401 13 12 13C15.866 13 19 14.7909 19 17C19 17.3453 18.9234 17.6804 18.7795 18"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                        </svg>
                    </a>
                @else
                    <!-- Desktop User Greeting -->
                    <a href="{{ route('dashboard.index') }}"
                        class="hidden md:block text-sm lg:text-base font-semibold truncate max-w-24 lg:max-w-32">
                        Hi, {{ Str::limit(auth()->user()->name, 10, '...') }}
                    </a>

                    <!-- Mobile User Icon -->
                    <a href="{{ route('dashboard.index') }}" class="md:hidden p-2" title="Dashboard">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none">
                            <circle cx="12" cy="6" r="4" stroke="currentColor" stroke-width="1.5"></circle>
                            <path
                                d="M15 20.6151C14.0907 20.8619 13.0736 21 12 21C8.13401 21 5 19.2091 5 17C5 14.7909 8.13401 13 12 13C15.866 13 19 14.7909 19 17C19 17.3453 18.9234 17.6804 18.7795 18"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                        </svg>
                    </a>
                @endguest

                <!-- Cart/Count -->
                <div class="flex-shrink-0">
                    <livewire:count />
                </div>
            </div>
        </div>
    </div>
</div>
