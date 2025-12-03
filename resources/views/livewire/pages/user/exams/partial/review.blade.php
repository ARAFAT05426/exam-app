<?php

use Livewire\Volt\Component;

new class extends Component {
    public $review_data;
    public $review_index;

    public function mount($review_data, $review_index)
    {
        $this->review_data = $review_data;
        $this->review_index = $review_index;
    }
}; ?>

@php
    $review = $review_data[$review_index];
@endphp

<div class="mt-5 space-y-5">
    {{-- Status Bar --}}
    <div
        class="flex items-center justify-between p-4 md:p-5 border-0.25 shadow-3d {{ $review['is_correct'] ? 'bg-green-50' : 'bg-red-50' }}">
        <div class="flex items-center gap-3">
            @if ($review['is_correct'])
                <svg class="w-7 h-7 md:w-8 md:h-8 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                        clip-rule="evenodd"></path>
                </svg>
                <span class="text-green-600 font-bold text-base md:text-lg">CORRECT</span>
            @else
                <svg class="w-7 h-7 md:w-8 md:h-8 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                        clip-rule="evenodd"></path>
                </svg>
                <span class="text-red-600 font-bold text-base md:text-lg">INCORRECT</span>
            @endif
        </div>

        <div class="text-right">
            <p class="text-xs md:text-sm text-gray-600">Points</p>
            <p class="text-lg md:text-xl font-bold">{{ $review['points'] }} /
                {{ $review['max_points'] }}</p>
        </div>
    </div>

    {{-- Question Content --}}
    <div class="p-5 md:p-8 border-0.25 shadow-3d space-y-5">
        {{-- Context & Instructions --}}
        @if ($review['instructions'] || $review['context'])
            <div class="space-y-3 pb-5 border-b">
                @if ($review['instructions'])
                    <div class="prose prose-sm md:prose-base max-w-none">
                        {!! $review['instructions'] !!}
                    </div>
                @endif
                @if ($review['context'])
                    <div class="prose prose-sm md:prose-base max-w-none">
                        {!! $review['context'] !!}
                    </div>
                @endif
            </div>
        @endif

        {{-- Question Text --}}
        <h3 class="text-base md:text-lg lg:text-xl font-bold text-gray-800">
            {{ $review['question_text'] }}
        </h3>

        {{-- Answer Comparison --}}
        <div class="grid md:grid-cols-2 gap-4 md:gap-6">
            {{-- Your Answer --}}
            <div class="space-y-2">
                <h4 class="font-semibold text-gray-700 text-sm md:text-base flex items-center gap-2">
                    <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                        </path>
                    </svg>
                    Your Answer
                </h4>
                <div
                    class="p-3 md:p-4 rounded-lg {{ $review['is_correct'] ? 'bg-green-50 border-2 border-green-300' : 'bg-red-50 border-2 border-red-300' }}">
                    @if ($review['work_shown'])
                        <p class="text-xs text-gray-600 mb-2">Work Shown:</p>
                        <div class="mb-3 p-2 bg-white rounded text-xs md:text-sm whitespace-pre-wrap font-mono">
                            {{ $review['work_shown'] }}</div>
                    @endif
                    <p
                        class="font-medium text-sm md:text-base {{ $review['is_correct'] ? 'text-green-700' : 'text-red-700' }}">
                        {{ $review['user_answer'] ?: 'No answer provided' }}
                    </p>
                </div>
            </div>

            {{-- Correct Answer --}}
            <div class="space-y-2">
                <h4 class="font-semibold text-gray-700 text-sm md:text-base flex items-center gap-2">
                    <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Correct Answer{{ count($review['correct_answers']) > 1 ? 's' : '' }}
                </h4>
                <div class="p-3 md:p-4 bg-green-50 border-2 border-green-300 rounded-lg space-y-1">
                    @foreach ($review['correct_answers'] as $answer)
                        <p class="font-medium text-sm md:text-base text-green-700">{{ $answer }}
                        </p>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Explanation --}}
        @if ($review['explanation'])
            <div class="mt-5 p-4 bg-blue-50 border-l-4 border-blue-400 rounded">
                <h4 class="font-semibold text-blue-800 mb-2 text-sm md:text-base flex items-center gap-2">
                    <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Explanation
                </h4>
                <div class="prose prose-sm max-w-none text-gray-700">
                    {!! $review['explanation'] !!}
                </div>
            </div>
        @endif
    </div>

    {{-- Navigation --}}
    <div class="flex items-center justify-between p-4 border-0.25 shadow-3d">
        <button wire:click="$dispatch('prev-review')" @disabled($review_index == 0)
            class="btn px-4 md:px-5 py-2 md:py-2.5 bg-gray-200 font-medium disabled:opacity-50 disabled:cursor-not-allowed text-sm md:text-base">
            ⇦ PREV
        </button>

        <div class="text-center">
            <p class="text-xs md:text-sm text-gray-600">Question</p>
            <p class="font-bold text-sm md:text-base">{{ $review_index + 1 }} /
                {{ $review_data->count() }}</p>
        </div>

        @if ($review_index + 1 == $review_data->count())
            <button wire:click="$dispatch('exit-review')"
                class="btn px-4 md:px-5 py-2 md:py-2.5 bg-primary text-white font-medium text-sm md:text-base">
                EXIT REVIEW
            </button>
        @else
            <button wire:click="$dispatch('next-review')"
                class="btn px-4 md:px-5 py-2 md:py-2.5 bg-primary text-white font-medium text-sm md:text-base">
                NEXT ⇨
            </button>
        @endif
    </div>
</div>
