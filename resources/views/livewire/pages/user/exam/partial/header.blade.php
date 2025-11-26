<?php

use Livewire\Volt\Component;
use App\Models\Package;

new class extends Component {
    public Package $package;
    public array $questions = [];
    public int $current = 0;

    public $showCalculator = false;
    public $showQuestions = false;
    public $showExitConfirmation = false;

    public function mount(Package $package, array $questions, int $current)
    {
        $this->package = $package;
        $this->questions = $questions;
        $this->current = $current;
    }

    public function toggleCalculator()
    {
        $this->showCalculator = !$this->showCalculator;
    }

    public function toggleQuestions()
    {
        $this->showQuestions = !$this->showQuestions;
    }

    public function markQuestion()
    {
        $this->dispatch('markQuestion')->to('pages.user.exam.partial.index');
    }

    public function setCurrent($index)
    {
        $this->dispatch('setCurrent', index: $index)->to('pages.user.exam.partial.index');
        $this->showQuestions = false;
    }

    public function confirmExit()
    {
        $this->showExitConfirmation = true;
    }

    public function cancelExit()
    {
        $this->showExitConfirmation = false;
    }
}; ?>

<div>
    {{-- TOP BAR --}}
    <div class="px-5 py-3.5 border-0.25 rounded-sm shadow-3d">
        <div class="flex-between flex-wrap lg:flex-nowrap gap-5">
            <h1 class="h6 font-semibold">{{ $package->name }}</h1>

            <div class="flex flex-wrap-reverse md:flex-nowrap items-center gap-3.5">
                {{-- ICON BUTTONS --}}
                <div class="flex items-center gap-1.5 md:gap-3.5">

                    {{-- Calculator --}}
                    <button wire:click="toggleCalculator"
                        class="relative group p-1.5 rounded-md hover:bg-surface hover:border-border" title="Calculator">
                        <svg class="size-4 md:size-6" viewBox="0 0 24 24" fill="none">
                            <path
                                d="M22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C21.5093 4.43821 21.8356 5.80655 21.9449 8"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                            <path
                                d="M18 8.5H14M18 14.5H14M18 17.5H14M10 8.5H8M8 8.5L6 8.5M8 8.5L8 6.5M8 8.5L8 10.5M9.5 14.5L8 16M8 16L6.5 17.5M8 16L6.5 14.5M8 16L9.5 17.5"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                        </svg>
                    </button>

                    {{-- Mark Question --}}
                    <button wire:click="markQuestion"
                        class="relative group p-1.5 rounded-md hover:bg-surface hover:border-border"
                        :class="@js($questions[$current]['flagged'] ?? false) ? 'text-yellow-500' : ''" title="Mark Question">
                        <svg class="size-4 md:size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            :fill="@js($questions[$current]['flagged'] ?? false) ? 'currentColor' : 'none'">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                        </svg>
                    </button>

                    {{-- Overview / Questions --}}
                    <button wire:click="toggleQuestions"
                        class="relative group p-1.5 rounded-md hover:bg-surface hover:border-border" title="Overview">
                        <svg class="size-4 md:size-6" viewBox="0 0 24 24" fill="none">
                            <path d="M6 15.8L7.14286 17L10 14" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M6 8.8L7.14286 10L10 7" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M13 9L18 9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                            <path d="M13 16L18 16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
                            </path>
                            <path
                                d="M22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C21.5093 4.43821 21.8356 5.80655 21.9449 8"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                        </svg>
                    </button>

                    {{-- Exit --}}
                    <button wire:click="confirmExit"
                        class="relative group p-1.5 rounded-md hover:bg-surface hover:border-border" title="Exit">
                        <svg class="size-4 md:size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Calculator Sidebar --}}
    @if ($showCalculator)
        <livewire:pages.user.exam.partial.calculator wire:key="calculator" />
    @endif

    {{-- Questions Overview Sidebar --}}
    @if ($showQuestions)
        <livewire:pages.user.exam.partial.questions :questions="$questions" :current="$current" wire:key="questions-overview" />
    @endif

    {{-- EXIT CONFIRMATION MODAL --}}
    @if ($showExitConfirmation)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
            wire:click.self="cancelExit">
            <div class="bg-background border rounded-lg p-6 max-w-md w-full mx-4">
                <h3 class="text-xl font-bold mb-4">Exit Exam?</h3>
                <p class="mb-6">Are you sure you want to exit? Your progress will be saved.</p>
                <div class="flex gap-3 justify-end">
                    <button wire:click="cancelExit" class="px-4 py-2 border rounded hover:bg-surface">
                        Cancel
                    </button>
                    <a href="{{ route('user.dashboard.index') }}"
                        class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">
                        Exit Exam
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
