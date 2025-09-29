<?php

use Livewire\Volt\Component;

new class extends Component {
    //
}; ?>
<div>
    @guest
        <a href="{{ route('login') }}" class="group hidden md:flex items-center gap-1.5 transition-all duration-300"
            aria-label="Login to Account">
            <x-icons.user class="mt-0.5 size-3.5 md:size-8" />
            <div class="text-left">
                <h6 class="font-medium transition-all">
                    Account
                </h6>
                <p class="text-xsm sm:text-xxs md:text-xs transition-all">
                    Login or Register
                </p>
            </div>
        </a>
    @else
        <a href="{{ route('dashboard.index') }}"
            class="group hidden md:flex items-center gap-2 px-3.5 py-2.5 rounded-sm border transition-all duration-300"
            aria-label="Go to Dashboard">
            <x-icons.user class="size-3.5 md:size-8" />
            <div class="text-left flex-1">
                <h6 class="text-xs font-montserrat font-medium transition-all">
                    Dashboard
                </h6>
                <p class="text-xxs transition-colors">
                    Hi, {{ Str::limit(auth()->user()->name, 12, '...') }}
                </p>
            </div>
            <span class="ml-0.5 group-hover:translate-x-0.5 transition-all">
                ⟩
            </span>
        </a>
    @endguest
</div>
