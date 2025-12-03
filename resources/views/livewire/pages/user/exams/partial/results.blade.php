<?php

use Livewire\Volt\Component;

new class extends Component {
    public $attempt;
    public $show_review;

    public function mount($attempt, $show_review)
    {
        $this->attempt = $attempt;
        $this->show_review = $show_review;
    }
}; ?>

<div class="mt-5 p-5 md:p-8 text-center border-0.25 shadow-3d">
    <div
        class="inline-flex items-center justify-center w-20 h-20 mb-4 rounded-full {{ $attempt->passed ? 'bg-green-100' : 'bg-red-100' }}">
        @if ($attempt->passed)
            <svg class="w-10 h-10 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                    clip-rule="evenodd"></path>
            </svg>
        @else
            <svg class="w-10 h-10 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                    d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                    clip-rule="evenodd"></path>
            </svg>
        @endif
    </div>

    <p class="my-2.5 h5 {{ $attempt->passed ? 'text-green-500' : 'text-red-500' }} font-semibold uppercase">
        {{ $attempt->passed ? '🎉 You Passed! 🎉' : 'You Failed' }}
    </p>

    <p class="md:text-lg font-semibold mb-2">SCORED {{ $attempt->earned_points }} OUT OF
        {{ $attempt->total_points }}</p>
    <h2 class="h4 font-bold mb-6">Exam Completed</h2>

    <div class="flex flex-wrap gap-3 justify-center mt-6">
        <button wire:click="$parent.startReview" class="btn px-6 py-2.5 bg-primary text-white font-medium">
            REVIEW ANSWERS
        </button>
        <a href="{{ route('user.dashboard.exams') }}" class="btn px-6 py-2.5 bg-gray-200 font-medium">
            BACK TO DASHBOARD
        </a>
    </div>
</div>
