<?php

use Livewire\Volt\Component;

new class extends Component {
    public array $questions = [];
    public int $current = 0;

    public function mount(array $questions, int $current)
    {
        $this->questions = $questions;
        $this->current = $current;
    }

    public function selectQuestion($index)
    {
        $this->dispatch('setCurrent', index: $index)->to('pages.user.exam.index');
        $this->close();
    }

    public function close()
    {
        $this->dispatch('closeQuestions')->to('pages.user.exam.header');
    }
}; ?>

<div x-data x-show="true" @click.outside="$wire.close()" x-transition:enter="transition transform duration-300"
    x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
    x-transition:leave="transition transform duration-300" x-transition:leave-start="translate-x-0"
    x-transition:leave-end="translate-x-full"
    class="fixed right-0 top-0 h-full w-4/5 lg:w-1/4 bg-background border-l-0.25 shadow z-50 p-5 space-y-5 overflow-y-auto">

    <div class="flex justify-between items-center">
        <h3 class="h5 font-semibold">Questions Overview</h3>
        <button wire:click="close" class="px-3 py-1 border rounded-full hover:bg-surface_alt">✕</button>
    </div>

    <div class="grid grid-cols-4 gap-2.5">
        @foreach ($questions as $index => $q)
            <button wire:click="selectQuestion({{ $index }})"
                class="relative p-3.5 border rounded-sm hover:bg-surface cursor-pointer transition
                    {{ $current === $index ? 'bg-blue-100 border-blue-500' : '' }}
                    {{ $q['status'] === 'answered' ? 'bg-green-50 border-green-300' : '' }}
                    {{ $q['flagged'] ?? false ? 'border-yellow-400' : '' }}">
                <span class="font-semibold">{{ $loop->iteration }}</span>
                @if ($q['flagged'] ?? false)
                    <span class="absolute -top-1 -right-1 text-yellow-500">🚩</span>
                @endif
            </button>
        @endforeach
    </div>

    <div class="space-y-2 text-sm">
        <div class="flex items-center gap-2">
            <span class="w-4 h-4 bg-green-50 border border-green-300 rounded"></span>
            <span>Answered</span>
        </div>
        <div class="flex items-center gap-2">
            <span class="w-4 h-4 bg-blue-100 border border-blue-500 rounded"></span>
            <span>Current</span>
        </div>
        <div class="flex items-center gap-2">
            <span class="w-4 h-4 border rounded"></span>
            <span>Unanswered</span>
        </div>
    </div>
</div>
