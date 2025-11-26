<?php

use Livewire\Volt\Component;

new class extends Component {
    public $display = '';

    public $buttons = [
        ['label' => 'C', 'class' => 'py-3 rounded-sm font-semibold', 'style' => 'background:#fee2e2', 'span' => false],
        ['label' => '(', 'class' => 'py-3 rounded-sm border', 'span' => false],
        ['label' => ')', 'class' => 'py-3 rounded-sm border', 'span' => false],
        ['label' => '/', 'class' => 'py-3 rounded-sm text-white', 'style' => 'background:#3b82f6', 'span' => false],

        ['label' => '7', 'class' => 'py-3 rounded-sm border', 'span' => false],
        ['label' => '8', 'class' => 'py-3 rounded-sm border', 'span' => false],
        ['label' => '9', 'class' => 'py-3 rounded-sm border', 'span' => false],
        ['label' => '×', 'class' => 'py-3 rounded-sm text-white', 'style' => 'background:#3b82f6', 'span' => false],

        ['label' => '4', 'class' => 'py-3 rounded-sm border', 'span' => false],
        ['label' => '5', 'class' => 'py-3 rounded-sm border', 'span' => false],
        ['label' => '6', 'class' => 'py-3 rounded-sm border', 'span' => false],
        ['label' => '-', 'class' => 'py-3 rounded-sm text-white', 'style' => 'background:#3b82f6', 'span' => false],

        ['label' => '1', 'class' => 'py-3 rounded-sm border', 'span' => false],
        ['label' => '2', 'class' => 'py-3 rounded-sm border', 'span' => false],
        ['label' => '3', 'class' => 'py-3 rounded-sm border', 'span' => false],
        ['label' => '+', 'class' => 'py-3 rounded-sm text-white', 'style' => 'background:#3b82f6', 'span' => false],

        ['label' => '0', 'class' => 'py-3 rounded-sm border', 'span' => false],
        ['label' => '.', 'class' => 'py-3 rounded-sm border', 'span' => false],
        ['label' => '=', 'class' => 'py-3 rounded-sm text-white font-bold', 'style' => 'background:#10b981', 'span' => true],
        ['label' => '%', 'class' => 'py-3 rounded-sm border', 'span' => false],
    ];

    public function press($value)
    {
        if ($value === 'C') {
            $this->display = '';
            return;
        }

        if ($value === '=') {
            $this->calculate();
            return;
        }

        $this->display .= $value;
    }

    public function calculate()
    {
        try {
            $expression = str_replace(['×', '÷'], ['*', '/'], $this->display);
            $this->display = (string) eval("return {$expression};");
        } catch (\Throwable $e) {
            $this->display = 'Error';
        }
    }

    public function close()
    {
        $this->dispatch('closeCalculator')->to('pages.user.exam.header');
    }
}; ?>

<div x-data x-show="true" @click.outside="$wire.close()" x-transition:enter="transition transform duration-300"
    x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
    x-transition:leave="transition transform duration-300" x-transition:leave-start="translate-x-0"
    x-transition:leave-end="translate-x-full"
    class="fixed right-0 top-0 h-full w-4/5 lg:w-1/4 bg-background border-l shadow z-50 p-5 space-y-5">

    <div class="flex justify-between items-center">
        <h3 class="h5 font-semibold">Calculator</h3>
        <button wire:click="close" class="px-3 py-1 border rounded-full hover:bg-surface_alt">✕</button>
    </div>

    <input wire:model="display" readonly
        class="w-full bg-transparent px-5 py-3.5 border-0.25 border-border rounded-sm focus:ring-0 text-right text-xl"
        placeholder="0">

    <button x-data @click="navigator.clipboard.writeText($wire.display || '0')"
        class="w-full py-2 border rounded-sm hover:bg-surface_alt">
        Copy Result
    </button>

    <div class="grid grid-cols-4 gap-2.5">
        @foreach ($buttons as $btn)
            <button wire:click="press('{{ $btn['label'] }}')"
                class="{{ $btn['class'] }} {{ $btn['span'] ? 'col-span-2' : '' }}"
                @if (isset($btn['style'])) style="{{ $btn['style'] }}" @endif>
                {{ $btn['label'] }}
            </button>
        @endforeach
    </div>
</div>
