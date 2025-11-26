<?php

use Livewire\Volt\Component;

new class extends Component {
    public array $results = [];

    public function mount(array $results)
    {
        $this->results = $results;
    }
}; ?>

<div class="p-8 bg-background space-y-6 border rounded shadow-lg">
    <div class="text-center">
        <h2 class="text-3xl font-bold mb-2">
            {{ $results['passed'] ? '🎉 Congratulations!' : '📝 Exam Completed' }}
        </h2>
        <p class="text-gray-600">
            {{ $results['passed'] ? 'You have passed the exam!' : 'Keep practicing, you can do better!' }}
        </p>
    </div>

    <div class="grid md:grid-cols-2 gap-6">
        <div class="p-6 bg-blue-50 rounded-lg border border-blue-200">
            <div class="text-sm text-blue-600 font-medium mb-1">Your Score</div>
            <div class="text-4xl font-bold text-blue-900">{{ $results['percentage'] }}%</div>
        </div>

        <div class="p-6 bg-gray-50 rounded-lg border">
            <div class="text-sm text-gray-600 font-medium mb-1">Points Earned</div>
            <div class="text-4xl font-bold">
                {{ $results['earned_points'] }}
                <span class="text-xl text-gray-500">/ {{ $results['total_points'] }}</span>
            </div>
        </div>
    </div>

    <div class="flex gap-4 justify-center pt-4">
        <a href="{{ route('user.dashboard.index') }}" class="btn-secondary px-6 py-3">
            Back to Dashboard
        </a>
        @if (!$results['passed'])
            <button wire:click="$refresh" class="btn-primary px-6 py-3">
                Review Answers
            </button>
        @endif
    </div>
</div>
