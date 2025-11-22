<?php
use Livewire\Volt\Component;
use App\Models\ProductBrand;

new class extends Component {
    public array $items = [];
    public array $categories = [];

    public function mount(): void
    {
        $this->items = require resource_path('views/items/nav-items.php');
    }

    private function current(string $url): bool
    {
        return url()->current() === $url;
    }
}; ?>

<section x-data="{ open: false, scrolled: false }" x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 100 })" class="relative">
    <!-- Add a spacer that will maintain the header height when it becomes fixed -->
    <div x-show="scrolled" class="h-20"></div>

    <header class="w-full bg-light transition-all duration-300 z-50"
        :class="{ 'fixed inset-x-0 top-0 bg-bg-primary/75 backdrop-blur shadow-md': scrolled }">
        <nav class="container flex items-center justify-between gap-3.5 py-1.5 transition-all duration-300">
            <a href="{{ route('home') }}" class="logo-link">
                <x-common.application-logo class="h-14 sm:h-16 md:h-20 lg:h-24 w-auto p-1 text-primary shrink-0" />
            </a>

            <div class="flex items-center gap-5 lg:gap-8">
                <ul class="hidden lg:flex items-center gap-3.5 lg:gap-5">
                    @foreach ($items as $item)
                        <li class="uppercase">
                            <a href="{{ $item['url'] }}"
                                class="{{ $this->current($item['url']) ? 'font-bold text-primary' : 'font-semibold hover:text-primary' }}">{{ $item['name'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <a href="{{ route('home') }}" class="hidden lg:inline-block btn-primary px-8 py-3.5 rounded-sm">
                Get Started
            </a>

            <button class="lg:hidden px-2 py-px border rounded-xs" @click="open = !open">
                ☰
            </button>
        </nav>

        <hr>

        <div x-show="open" x-cloak>
            <livewire:header.partial.mobile-navigation :items="$items" />
        </div>
    </header>
</section>
