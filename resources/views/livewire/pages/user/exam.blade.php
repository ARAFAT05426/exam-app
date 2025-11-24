<section class="container py-8 sm:py-10 md:py-12 xl:py-16 space-y-5" x-data="{ timer: @entangle('timer'), started: @entangle('started') }" x-init="if (started && timer > 0) {
    setInterval(() => {
        if (timer > 0) timer--;
    }, 1000)
}">
    <!-- Exam Info -->
    <div class="p-5 md:p-8 bg-background space-y-2.5 md:space-y-3.5 shadow-3d">
        <h2 class="h4 font-semibold">{{ $package->name }}</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="p-5 bg-blue-50 shadow-3d">
                <h3 class="h5 font-bold">{{ count($questions) }}</h3>
                <p>Total Questions</p>
            </div>
            <div class="p-5 bg-green-50 shadow-3d">
                <h3 class="h5 font-bold">{{ collect($questions)->sum('points') }}</h3>
                <p>Total Points</p>
            </div>
            <div class="p-5 bg-orange-50 shadow-3d">
                <h3 class="h5 font-bold">{{ $package->duration }} min</h3>
                <p>Estimated Time</p>
            </div>
        </div>
        <div class="prose max-w-none">{!! $package->instructions !!}</div>
    </div>

    <!-- Start Button -->
    <button x-show="!started" wire:click="startExam" class="w-full btn-primary px-5 py-3.5">Start Exam</button>

    <!-- Timer -->
    <div x-show="started && timer > 0" class="text-right font-bold text-lg">
        Time Remaining: <span x-text="Math.floor(timer / 60) + ':' + String(timer % 60).padStart(2,'0')"></span>
    </div>

    <!-- Question Display -->
    <div x-show="started" class="p-5 bg-background shadow-3d space-y-4">
        @if (count($questions) > 0)
            @php $q = $questions[$current]; @endphp
            <h3 class="font-bold">Question {{ $current + 1 }}:</h3>
            <p>{{ $q['question_text'] }}</p>

            <!-- Different input for question types -->
            @if ($q['type'] == 'multiple_choice')
                @foreach ($q['options'] ?? [] as $option)
                    <label class="block">
                        <input type="radio" wire:model="answers.{{ $q['id'] }}" value="{{ $option['value'] }}">
                        {{ $option['label'] }}
                    </label>
                @endforeach
            @elseif($q['type'] == 'checkbox')
                @foreach ($q['options'] ?? [] as $option)
                    <label class="block">
                        <input type="checkbox" wire:model="answers.{{ $q['id'] }}.{{ $option['value'] }}"
                            value="{{ $option['value'] }}">
                        {{ $option['label'] }}
                    </label>
                @endforeach
            @elseif($q['type'] == 'fill_in_the_blank' || $q['type'] == 'calculation')
                <input type="text" wire:model="answers.{{ $q['id'] }}" class="w-full border rounded px-3 py-2">
            @endif

            <!-- Navigation -->
            <div class="flex justify-between mt-4">
                <button wire:click="prevQuestion" :disabled="{{ $current == 0 ? 'true' : 'false' }}"
                    class="btn-secondary px-4 py-2">Previous</button>
                <button wire:click="nextQuestion" :disabled="{{ $current == count($questions) - 1 ? 'true' : 'false' }}"
                    class="btn-primary px-4 py-2">Next</button>
            </div>
        @endif
    </div>
</section>
