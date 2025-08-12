<?php

use Livewire\Volt\Component;
use Illuminate\Support\Collection;

new class extends Component {
    public $product;

    public string $activeTab = 'description';

    public function tabs(): array
    {
        return [
            'description' => [
                'label' => 'Description',
                'visible' => true,
            ],
            'specifications' => [
                'label' => 'Specifications',
                'visible' => true,
            ],
            'dimensions' => [
                'label' => 'Dimensions',
                'visible' => !empty($this->getAttributes()),
            ],
        ];
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    public function getAttributes(): Collection
    {
        $attributes = $this->product->attributes ? (is_string($this->product->attributes) ? json_decode($this->product->attributes, true) : $this->product->attributes) : [];
        return collect($attributes);
    }
}; ?>

<div class="">
    <!-- Tab Navigation -->
    <div class="border-b-0.25">
        <nav class="flex gap-5">
            @foreach ($this->tabs() as $tabKey => $tab)
                @if ($tab['visible'])
                    <button wire:click="setTab('{{ $tabKey }}')"
                        class="h7 font-playfair py-1.5 border-b-2 transition-all {{ $activeTab === $tabKey ? 'font-semibold text-primary border-primary' : 'border-transparent' }}">
                        {{ $tab['label'] }}
                    </button>
                @endif
            @endforeach
        </nav>
    </div>

    <!-- Tab Content -->
    <div class="py-3.5">
        @if ($activeTab === 'description')
            <div class="prose max-w-none">
                <p class="des leading-relaxed">
                    {!! $product->description ?: $product->short_description ?: 'No description available.' !!}
                </p>
            </div>
        @endif

        @if ($activeTab === 'specifications')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @foreach ($this->getAttributes() as $key => $value)
                    <div class="flex justify-between py-1.5 border-b-0.25">
                        <span class="font-medium capitalize">{{ str_replace('_', ' ', $key) }}</span>
                        <span class=" des">{{ is_array($value) ? implode(', ', $value) : $value }}</span>
                    </div>
                @endforeach
            </div>
        @endif

        @if ($activeTab === 'dimensions' && !empty($this->getAttributes()))
            @if ($product->weight || $product->length || $product->width || $product->height)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    @if ($product->weight)
                        <div class="flex justify-between py-2 border-b">
                            <span class="font-medium">Weight</span>
                            <span class="des">{{ $product->weight }} kg</span>
                        </div>
                    @endif

                    @if ($product->length)
                        <div class="flex justify-between py-2 border-b">
                            <span class="font-medium">Length</span>
                            <span class="des">{{ $product->length }} cm</span>
                        </div>
                    @endif

                    @if ($product->width)
                        <div class="flex justify-between py-2 border-b">
                            <span class="font-medium">Width</span>
                            <span class="des">{{ $product->width }} cm</span>
                        </div>
                    @endif

                    @if ($product->height)
                        <div class="flex justify-between py-2 border-b">
                            <span class="font-medium">Height</span>
                            <span class="des">{{ $product->height }} cm</span>
                        </div>
                    @endif
                </div>
            @endif
        @endif
    </div>
</div>
