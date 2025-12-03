<?php

use Livewire\Volt\Component;

new class extends Component {
    public $current_question;
    public $user_answer;
    public $work_shown;
    public $current;
    public $total_questions;

    public function mount($current_question, $user_answer, $work_shown, $current, $total_questions)
    {
        $this->current_question = $current_question;
        $this->user_answer = $user_answer;
        $this->work_shown = $work_shown;
        $this->current = $current;
        $this->total_questions = $total_questions;
    }
}; ?>

<div class="mt-5">
    <div class="space-y-3.5 md:space-y-5 lg:space-y-8">
        {{-- Question Content --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 p-5 md:p-8 border-0.25 shadow-3d">
            <div class="space-y-2.5 md:space-y-3.5">
                <div class="-mt-2.5 md:-mt-3.5 prose prose-sm sm:prose-base md:prose-lg max-w-none">
                    {!! $current_question->instructions !!}
                </div>
                <div class="prose prose-sm sm:prose-base md:prose-lg max-w-none">
                    {!! $current_question->context !!}
                </div>
            </div>

            <div class="space-y-2.5 md:space-y-3.5">
                <h2 class="mb-5 h6 font-medium">
                    {{ $current_question->question_text }}
                </h2>

                <hr>

                {{-- MULTIPLE CHOICE --}}
                @if ($current_question->type === 'multiple_choice')
                    <div class="space-y-1.5 md:space-y-2.5">
                        <label class="font-medium tracking-wide text-base lg:text-lg">Choose The Right
                            Option</label>
                        @foreach ($current_question->options as $opt)
                            <label
                                class="flex items-center gap-2.5 px-3.5 py-2 border-0.25 border-opacity-50 rounded-sm cursor-pointer hover:bg-surface">
                                <input type="radio" wire:model.live="user_answer" value="{{ $opt }}"
                                    class="size-4 text-primary">
                                <span class="capitalize md:text-lg font-medium">{{ $opt }}</span>
                            </label>
                        @endforeach
                    </div>
                @endif

                {{-- FILL IN THE BLANK --}}
                @if ($current_question->type === 'fill_in_the_blank')
                    <x-fields.text-field name="user_answer" label="Write your answer here." model="user_answer"
                        :required="true" :error="$errors->first('user_answer')" />
                @endif

                {{-- CALCULATION --}}
                @if ($current_question->type === 'calculation')
                    <x-fields.textarea-field name="work_shown" label="Write your calculation here." model="work_shown"
                        rows="8" :required="false" :error="$errors->first('work_shown')" />

                    <x-fields.text-field name="user_answer" label="Write your answer here." model="user_answer"
                        :required="true" :error="$errors->first('user_answer')" />
                @endif
            </div>
        </div>

        {{-- Navigation --}}
        <div class="mt-5 flex flex-wrap items-center justify-between gap-2.5">
            <button wire:click="$parent.prev" class="flex items-center gap-2.5 btn px-5 py-2.5 bg-gray-200 font-medium"
                @disabled($current == 0)>
                <span class="inline-block scale-125">⇦</span>
                <span class="hidden md:inline-block">PREVIOUS</span>
            </button>

            <div class="text-base md:text-lg font-semibold">
                QUESTION {{ $current + 1 }} OF {{ $total_questions }}
            </div>

            @if ($current == $total_questions - 1)
                <button wire:click="$parent.finish"
                    class="flex items-center gap-2.5 btn px-5 py-2.5 bg-primary text-white font-medium">
                    <span class="hidden md:inline-block">SUBMIT</span>
                    <span class="inline-block scale-125">⇨</span>
                </button>
            @else
                <button wire:click="$dispatch('next-questions')" @disabled($current == 0)
                    class="flex items-center gap-2.5 btn px-5 py-2.5 bg-primary text-white font-medium">
                    <span class="hidden md:inline-block">NEXT</span>
                    <span class="inline-block scale-125">⇨</span>
                </button>
            @endif
        </div>
    </div>
</div>
