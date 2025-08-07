<?php

use Livewire\Volt\Component;
use App\Services\CartService;

new class extends Component {
    protected $listeners = ['update_count' => '$refresh'];

    public function getCountProperty(): int
    {
        return app(CartService::class)->count();
    }
};
?>

<div>
    @if ($this->count > 0)
        <span
            class="absolute -top-2 -right-2 bg-primary text-white text-xs rounded-full w-5 h-5 flex items-center justify-center"
            aria-label="{{ $this->count }} items in cart">
            {{ $this->count }}
        </span>
    @endif
</div>
