<section x-data="{ started: @entangle('started') }" class="container py-8 space-y-5">

    <livewire:pages.user.exam.partial.top-bar :package="$package" />

    <!-- Instructions -->
    <div x-show="!started" x-cloak class="prose max-w-none">
        {!! $package->instructions !!}
    </div>

    <!-- Start Button -->
    <button x-show="!started" x-cloak wire:click="start" class="w-full btn-primary px-5 py-3.5">
        Start Exam
    </button>

    <!-- Questions -->
    <div x-show="started" x-cloak class="p-5 bg-background space-y-5 border rounded shadow">
        @if (count($questions) > 0)
            @php $q = $questions[$current]; @endphp
            <div class="space-y-5">
                <div class="prose max-w-none">{!! $q['context'] !!}</div>
                <div class="prose max-w-none">{!! $q['instructions'] !!}</div>
            </div>

            <h3 class="h7 font-semibold">{{ $q['question_text'] }}</h3>
            <div>
                @if ($q['type'] === 'multiple_choice')
                    @foreach ($q['options'] ?? [] as $option)
                        <label class="block">
                            <input type="radio" wire:model="answers.{{ $q['id'] }}"
                                value="{{ $option['value'] }}">
                            {{ $option['label'] }}
                        </label>
                    @endforeach
                @else
                    <input type="text" wire:model="answers.{{ $q['id'] }}"
                        class="w-full border rounded px-3 py-2">
                @endif
            </div>

            <div class="flex justify-between mt-5">
                <button wire:click="prevQuestion" @disabled($current === 0) class="btn-secondary px-4 py-2">
                    Previous
                </button>

                @if ($current < count($questions) - 1)
                    <button wire:click="nextQuestion" class="btn-primary px-4 py-2">
                        Next
                    </button>
                @else
                    <button wire:click="submitExam" class="btn-success px-4 py-2">
                        Submit Exam
                    </button>
                @endif
            </div>
        @else
            <p>No questions available.</p>
        @endif
    </div>

    <!-- Results -->
    @if ($completed)
        <div class="p-5 bg-background space-y-5 border rounded shadow">
            <h2 class="text-xl font-bold mb-4">Exam Results</h2>
            <p><strong>Total Points:</strong> {{ $results['summary']['total_points'] }}</p>
            <p><strong>Earned Points:</strong> {{ $results['summary']['earned_points'] }}</p>
            <p><strong>Percentage:</strong> {{ $results['summary']['percentage'] }}%</p>
            <p><strong>Status:</strong> {{ $results['summary']['passed'] ? 'Passed' : 'Failed' }}</p>
        </div>
    @endif

</section>
