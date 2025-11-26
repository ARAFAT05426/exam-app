<section class="container py-8 space-y-5">

    {{-- Header Component --}}
    @if ($started)
        <livewire:pages.user.exam.partial.header :started="$started" :package="$package" :questions="$questions"
            :current="$current" />
    @endif

    {{-- Instructions Screen --}}
    @if (!$started && !$completed)
        <div class="prose max-w-none p-5 border rounded shadow">
            {!! $package->instructions !!}
        </div>

        <button wire:click="start" class="w-full btn-primary px-5 py-3.5">
            Start Exam
        </button>
    @endif

    {{-- Question View --}}
    @if ($started && !$completed)
        <div class="p-5 bg-background space-y-5 border rounded shadow">
            @if ($currentQuestion)
                {{-- Question Number & Points --}}
                <div class="flex justify-between items-center pb-3 border-b">
                    <h2 class="text-lg font-semibold">Question {{ $current + 1 }} of {{ count($questions) }}</h2>
                    <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-medium">
                        {{ $currentQuestion['points'] }} {{ Str::plural('point', $currentQuestion['points']) }}
                    </span>
                </div>

                {{-- Context --}}
                @if ($currentQuestion['context'])
                    <div class="prose max-w-none p-4 bg-gray-50 rounded">
                        {!! $currentQuestion['context'] !!}
                    </div>
                @endif

                {{-- Instructions --}}
                @if ($currentQuestion['instructions'])
                    <div class="prose max-w-none p-4 bg-blue-50 rounded border-l-4 border-blue-500">
                        {!! $currentQuestion['instructions'] !!}
                    </div>
                @endif

                {{-- Question Text --}}
                <div class="prose max-w-none">
                    <h3 class="text-xl font-semibold">{!! $currentQuestion['question_text'] !!}</h3>
                </div>

                {{-- Answer Input --}}
                <div class="space-y-3">
                    @if ($currentQuestion['type'] === 'multiple_choice')
                        @foreach ($currentQuestion['options'] as $opt)
                            <label
                                class="flex items-start gap-3 p-4 border rounded hover:bg-gray-50 cursor-pointer transition">
                                <input type="radio" wire:model.live="answers.{{ $currentQuestion['id'] }}"
                                    value="{{ $opt['value'] }}" class="mt-1">
                                <span class="flex-1">{{ $opt['label'] }}</span>
                            </label>
                        @endforeach
                    @else
                        <input type="text" wire:model.blur="answers.{{ $currentQuestion['id'] }}"
                            class="w-full border rounded px-4 py-3 focus:ring-2 focus:ring-blue-500"
                            placeholder="Enter your answer here...">
                    @endif
                </div>

                {{-- Hint --}}
                @if (!empty($currentQuestion['hint']))
                    <details class="p-4 bg-yellow-50 border-l-4 border-yellow-400 rounded">
                        <summary class="cursor-pointer font-medium text-yellow-800">💡 Need a hint?</summary>
                        <div class="mt-2 prose prose-sm">
                            {!! $currentQuestion['hint'] !!}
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
                            :class="@js($currentQuestion['flagged'] ?? false) ? 'bg-yellow-100 border-yellow-400' : ''">
                            {{ $currentQuestion['flagged'] ?? false ? '🚩 Flagged' : 'Flag Question' }}
                        </button>

                        @if ($current < count($questions) - 1)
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
                        <span>{{ count(array_filter($questions, fn($q) => !empty($q['user_answer']))) }} /
                            {{ count($questions) }} answered</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-blue-600 h-2 rounded-full transition-all"
                            style="width: {{ (count(array_filter($questions, fn($q) => !empty($q['user_answer']))) / count($questions)) * 100 }}%">
                        </div>
                    </div>
                </div>
            @else
                <p class="text-center text-gray-500 py-8">No questions available.</p>
            @endif
        </div>
    @endif

    {{-- Results Component --}}
    @if ($completed)
        <livewire:pages.user.exam.partial.result :results="$results" />
    @endif

</section>
