<?php

namespace App\Livewire\Volt\User\Exam;

use Livewire\Volt\Component;
use Livewire\Attributes\On;

new class extends Component {
    public $question;
    public $current;
    public $total;
    public $answered;
    public $answers;

    #[On('prevQuestion')]
    public function prevQuestion()
    {
        $this->dispatch('navigate-question', direction: 'prev');
    }

    #[On('nextQuestion')]
    public function nextQuestion()
    {
        $this->dispatch('navigate-question', direction: 'next');
    }

    #[On('markQuestion')]
    public function markQuestion()
    {
        $this->dispatch('toggle-flag');
    }

    #[On('submitExam')]
    public function submitExam()
    {
        $this->dispatch('submit-exam');
    }
}; ?>

<div class="p-5 bg-background space-y-5 border rounded shadow">
    @if ($question)
        {{-- Question Number & Points --}}
        <div class="flex justify-between items-center pb-3 border-b">
            <h2 class="text-lg font-semibold">Question {{ $current + 1 }} of {{ $total }}</h2>
            <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-medium">
                {{ $question['points'] }} {{ Str::plural('point', $question['points']) }}
            </span>
        </div>

        {{-- Context --}}
        @if ($question['context'])
            <div class="prose max-w-none p-4 bg-gray-50 rounded">
                {!! $question['context'] !!}
            </div>
        @endif

        {{-- Instructions --}}
        @if ($question['instructions'])
            <div class="prose max-w-none p-4 bg-blue-50 rounded border-l-4 border-blue-500">
                {!! $question['instructions'] !!}
            </div>
        @endif

        {{-- Question Text --}}
        <div class="prose max-w-none">
            <h3 class="text-xl font-semibold">{!! $question['question_text'] !!}</h3>
        </div>

        {{-- Answer Input --}}
        <div class="space-y-3">
            @if ($question['type'] === 'multiple_choice')
                @foreach ($question['options'] as $opt)
                    <label class="flex items-start gap-3 p-4 border rounded hover:bg-gray-50 cursor-pointer transition">
                        <input type="radio" wire:model.live="answers.{{ $question['id'] }}"
                            value="{{ $opt['value'] }}" class="mt-1">
                        <span class="flex-1">{{ $opt['label'] }}</span>
                    </label>
                @endforeach
            @else
                <input type="text" wire:model.blur="answers.{{ $question['id'] }}"
                    class="w-full border rounded px-4 py-3 focus:ring-2 focus:ring-blue-500"
                    placeholder="Enter your answer here...">
            @endif
        </div>

        {{-- Hint --}}
        @if (!empty($question['hint']))
            <details class="p-4 bg-yellow-50 border-l-4 border-yellow-400 rounded">
                <summary class="cursor-pointer font-medium text-yellow-800">💡 Need a hint?</summary>
                <div class="mt-2 prose prose-sm">
                    {!! $question['hint'] !!}
                </div>
            </details>
        @endif

        {{-- Navigation --}}
        <div class="flex justify-between items-center pt-5 border-t">
            <button wire:click="prevQuestion" @disabled($current === 0)
                class="btn-secondary px-6 py-2 disabled:opacity-50 disabled:cursor-not-allowed">
                ← Previous
            </button>

            <div class="flex items-center gap-3">
                <button wire:click="markQuestion" class="px-4 py-2 border rounded hover:bg-yellow-50"
                    :class="@js($question['flagged'] ?? false) ? 'bg-yellow-100 border-yellow-400' : ''">
                    {{ $question['flagged'] ?? false ? '🚩 Flagged' : 'Flag Question' }}
                </button>

                @if ($current < $total - 1)
                    <button wire:click="nextQuestion" class="btn-primary px-6 py-2">
                        Next →
                    </button>
                @else
                    <button wire:click="submitExam"
                        wire:confirm="Are you sure you want to submit? You cannot change your answers after submission."
                        class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">
                        Submit Exam
                    </button>
                @endif
            </div>
        </div>

        {{-- Progress Bar --}}
        <div class="pt-3">
            <div class="flex justify-between text-sm text-gray-600 mb-1">
                <span>Progress</span>
                <span>{{ $answered }} / {{ $total }} answered</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="bg-blue-600 h-2 rounded-full transition-all"
                    style="width: {{ ($answered / $total) * 100 }}%">
                </div>
            </div>
        </div>
    @else
        <p class="text-center text-gray-500 py-8">No questions available.</p>
    @endif
</div>
