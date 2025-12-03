<?php

use Livewire\Volt\Component;
use App\Models\ExamAnswer;

new class extends Component {
    public $questions;
    public $attempt;
    public $current;

    public function setQuestion(int $index): void
    {
        $this->dispatch('set-current', $index);
    }

    public function getAnswerStatus($questionId): string
    {
        $answer = ExamAnswer::where('exam_attempt_id', $this->attempt)->where('question_id', $questionId)->first();

        if ($answer?->flagged) {
            return 'bg-yellow-400 text-white';
        }

        if ($answer?->correct === true) {
            return 'bg-green-500 text-white';
        }

        if (!empty($answer?->user_answer)) {
            return 'bg-gray-400 text-white';
        }

        return 'bg-surface border-0.25';
    }
}; ?>

<div x-cloak x-show="question_drawer" x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
    x-transition:leave="transition ease-in duration-300" x-transition:leave-start="translate-x-0"
    x-transition:leave-end="translate-x-full" @click.outside="question_drawer = false"
    class="fixed inset-y-0 bottom-0 right-0 w-4/5 md:w-1/4 h-full bg-background p-5 space-y-5 border-l-0.25 z-8">
    <div class="mb-5 flex items-center justify-between">
        <h2 class="h5 font-bold">All Questions</h2>
        <button @click="questionDrawer = false"
            class="px-2.5 py-1 border-0.25 rounded-full hover:bg-gray-100 transition">
            ✕
        </button>
    </div>

    <hr class="my-3.5 border-opacity-50">

    <div class="grid grid-cols-4 gap-2.5">
        @foreach ($questions as $index => $question)
            <button wire:click="$dispatch('set-current', { index: {{ $index }} })"
                class="w-full p-3.5 flex-center {{ $this->getAnswerStatus($question->id) }} font-bold border-0.25 border-opacity-25">
                {{ $index + 1 }}
            </button>
        @endforeach
    </div>

    <div class="mt-5 grid grid-cols-2 gap-2.5">
        <div class="flex items-center gap-2">
            <div class="size-3.5 bg-green-500"></div>
            <span class="text-sm uppercase">Correct</span>
        </div>
        <div class="flex items-center gap-2">
            <div class="size-3.5 bg-yellow-400"></div>
            <span class="text-sm uppercase">Flagged</span>
        </div>
        <div class="flex items-center gap-2">
            <div class="size-3.5 bg-gray-400"></div>
            <span class="text-sm uppercase">Answered</span>
        </div>
        <div class="flex items-center gap-2">
            <div class="size-3.5 bg-surface border-0.25"></div>
            <span class="text-sm uppercase">Unanswered</span>
        </div>
    </div>
</div>
