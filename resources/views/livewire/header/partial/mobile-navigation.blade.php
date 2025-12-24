<?php
use Livewire\Volt\Component;

new class extends Component {
    public array $items = [];

    public function mount(array $items): void
    {
        $this->items = $items;
    }

    private function current(string $url): bool
    {
        return url()->current() === $url;
    }
}; ?>

{{-- Simple, clean approach like your example --}}
<div class="lg:hidden" x-show="open" x-cloak>
    <!-- Overlay -->
    <div @click="open = false" x-cloak x-show="open" x-transition:enter="transition-opacity ease-out duration-300"
        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-in duration-200" x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0" class="fixed inset-0 h-screen bg-black/50 backdrop-blur z-8"
        role="presentation">
    </div>

    <!-- Slide-in Drawer -->
    <dialog role="dialog" aria-modal="true" x-show="open" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="transform -translate-x-full" x-transition:enter-end="transform translate-x-0"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="transform translate-x-0"
        x-transition:leave-end="transform -translate-x-full"
        class="fixed top-0 left-0 h-screen w-4/5 max-w-sm flex flex-col bg-light shadow-xl z-10">

        <!-- Header -->
        <div class="flex items-center justify-between px-5 py-3.5 border-b">
            <a href="{{ route('home') }}">
                <x-common.application-logo class="h-12 sm:h-14 md:h-16 lg:h-20 w-auto text-primary shrink-0" />
            </a>
            <button @click="open = false" class="px-2.5 py-1 border-0.25 rounded-full hover:bg-surface transition"
                aria-label="Close menu">
                <span class="scale-75">
                    ✕
                </span>
            </button>
        </div>

        <!-- Navigation Links -->
        <div class="flex-1 flex flex-col custom-scroll overflow-y-auto">
            <nav class="flex flex-col">
                @foreach ($items as $item)
                <a href="{{ $item['url'] }}" wire:click="closeMenu"
                    class="px-5 py-2 {{ $this->current($item['url']) ? 'font-medium bg-primary text-white' : 'hover:bg-primary hover:text-white' }}">
                    {{ $item['name'] }}
                </a>
                @endforeach
            </nav>

            {{-- Auth Button --}}
            @auth
            @if(auth()->user()->role === 'admin')
            <a href="{{ route('admin.index') }}" class="hidden lg:inline-block btn-primary px-8 py-3.5 rounded-sm">
                Mijn profiel
            </a>
            @else
            <a href="{{ route('user.dashboard.index') }}"
                class="hidden lg:inline-block btn-primary px-8 py-3.5 rounded-sm">
                Mijn profiel
            </a>
            @endif
            @else
            <a href="{{ route('login') }}" class="hidden lg:inline-block btn-primary px-8 py-3.5 rounded-sm">
                Inloggen
            </a>
            @endauth
        </div>

        <div class="px-5 py-3.5 border-t">
            <a href="tel:{{ $site_setting->phone }}"
                class="group flex items-center gap-2.5 transition-all duration-300">
                <x-icons.phone class="mt-0.5 size-8 group-hover:text-primary transition" aria-hidden="true" />
                <div class="text-left">
                    <h6 class="font-medium group-hover:text-primary transition">24/7 Support</h6>
                    <p class="text-xs text-opacity-75 transition">Get Free Quote</p>
                </div>
            </a>
        </div>
    </dialog>

    <!-- Lock Scroll When Menu is Open -->
    <div x-show="open" x-init="$watch('open', value => document.body.style.overflow = value ? 'hidden' : '')">
    </div>
</div>