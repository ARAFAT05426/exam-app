<div class="bg-dark text-white">
    <div class=" container flex-between items-center py-2.5 gap-5 ">
        <x-common.application-logo href="{{ route('home') }}"
            class="max-w-16 sm:max-w-20 lg:max-w-24 xl:max-w-28 h-auto text-primary" />

        <livewire:header.partial.search-bar />

        <div class="flex items-center gap-5">
            @guest
                <a class="hidden md:inline-flex items-center gap-1.5" href={{ route('login') }}>
                    <svg class="mt-0.5 size-12" viewBox="0 0 24 24" fill="none">
                        <circle cx="12" cy="6" r="4" stroke="currentColor" stroke-width="1.5"></circle>
                        <path
                            d="M15 20.6151C14.0907 20.8619 13.0736 21 12 21C8.13401 21 5 19.2091 5 17C5 14.7909 8.13401 13 12 13C15.866 13 19 14.7909 19 17C19 17.3453 18.9234 17.6804 18.7795 18"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                    </svg>
                    <div class="-space-y-0.5">
                        <h6 class="h8">Account</h6>
                        <p class="des italic scale-90">Login</p>
                    </div>
                </a>
            @else
                <a href={{ route('dashboard.index') }} class="hidden md:inline h6">Hi,
                    {{ Str::limit(auth()->user()->name, 10, '...') }}</a>
            @endguest

            <livewire:count />
        </div>
    </div>
</div>
