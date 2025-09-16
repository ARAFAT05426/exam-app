<?php

use Livewire\Volt\Component;

new class extends Component {
    public array $items = [];

    public function mount(): void
    {
        $this->items = require resource_path('views/items/nav-items.php');
    }

    private function current(string $url): bool
    {
        return url()->current() === $url;
    }
}; ?>

<section class="container hidden md:flex items-center justify-between py-1.5 md:py-2.5">
    <div class="flex items-center gap-3.5">
        <button class="flex items-center gap-2.5 px-3.5 md:px-5 py-1.5 md:py-2.5 border-0.25">
            Browse Category
            <x-icons.down class="size-3.5 md:size-5 rotate-90" />
        </button>
        <div class="flex items-center gap-3.5">
            @foreach ($items as $item)
                <a href="{{ $item['url'] }}"
                    class="text-sm md:text-base {{ $this->current($item['url']) ? 'font-medium text-primary' : 'hover:text-primary' }}">
                    {{ $item['name'] }}
                </a>
            @endforeach
        </div>
    </div>

    <a href="{{ route('login') }}" class="group hidden md:flex items-center gap-1.5 transition-all duration-300"
        aria-label="Login to Account">
        <x-icons.phone class="mt-0.5 size-3.5 md:size-8 group-hover:text-primary transition-all" />
        <div class="text-left">
            <h6 class="font-medium group-hover:text-primary transition-all">
                24/7 Support
            </h6>
            <p class="text-xsm sm:text-xxs md:text-xs transition-all">
                Login or Register
            </p>
        </div>
    </a>
</section>
