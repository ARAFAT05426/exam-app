<?php

use Livewire\Volt\Component;

new class extends Component {
    public string $question_text = '';
    public ?string $context = null;
    public ?string $instructions = null;
    public string $type = 'calculation';
    public array $options = [];
    public string $difficulty = 'medium';
    public int $points = 1;
    
    // Add a method to force re-render
    public function refresh(): void
    {
        // This method is called when the component is refreshed
    }
}; ?>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 p-5 md:p-8 border-0.25 shadow-3d">
    <!-- Left Content -->
    <div class="space-y-2.5 md:space-y-3.5">
        @if ($instructions)
        <div class="-mt-2.5 md:-mt-3.5 prose prose-sm sm:prose-base md:prose-lg max-w-none">
            <h4 class="font-semibold mb-2">Instructions:</h4>
            {!! $instructions !!}
        </div>
        @endif

        @if ($context)
        <div class="prose prose-sm sm:prose-base md:prose-lg max-w-none">
            <h4 class="font-semibold mb-2">Context:</h4>
            {!! $context !!}
        </div>
        @endif
    </div>

    <!-- Right Sticky Question Box -->
    <div class="space-y-2.5 md:space-y-3.5 sticky top-28 h-fit">
        <h2 class="mb-5 h6 font-medium gap-3.5">
            {{ $question_text ?: 'Your question text will appear here' }}
            <span class="px-2.5 py-1 text-xs font-semibold
                @if ($difficulty === 'easy') bg-green-100 text-green-700
                @elseif($difficulty === 'medium') bg-yellow-100 text-yellow-700
                @else bg-red-100 text-red-700 @endif">
                {{ ucfirst($difficulty) }}
            </span>
        </h2>

        <hr>

        @if ($type === 'multiple_choice')
        <div class="space-y-1.5 md:space-y-2.5">
            <label class="font-medium tracking-wide text-base lg:text-lg">Choose The Right Option</label>

            @if (empty($options))
            <p class="text-gray-500 italic">No options added yet</p>
            @else
            @foreach ($options as $opt)
            <label
                class="flex items-center gap-2.5 px-3.5 py-2 border-0.25 border-opacity-50 rounded-sm cursor-pointer hover:bg-surface">
                <input type="radio" name="preview_answer" value="{{ $opt }}" class="size-4 text-primary focus:ring-0"
                    disabled>
                <span class="capitalize md:text-lg font-medium">{{ $opt }}</span>
            </label>
            @endforeach
            @endif
        </div>
        @elseif($type === 'fill_in_the_blank')
        <div class="space-y-1.5 md:space-y-2.5">
            <label class="font-medium tracking-wide text-base lg:text-lg">Write your answer here.</label>
            <input type="text" class="w-full px-4 py-2 border-0.25 rounded" disabled placeholder="Your answer field">
        </div>
        @elseif($type === 'calculation')
        <div class="space-y-1.5 md:space-y-2.5">
            <label class="font-medium tracking-wide text-base lg:text-lg">Write your calculation here.</label>
            <textarea class="w-full px-4 py-2 border-0.25 rounded" rows="8" disabled
                placeholder="Your calculation field"></textarea>

            <label class="font-medium tracking-wide text-base lg:text-lg mt-4 block">Write your answer here.</label>
            <input type="text" class="w-full px-4 py-2 border-0.25 rounded" disabled placeholder="Your answer field">
        </div>
        @endif
    </div>
</div>