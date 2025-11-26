<?php

namespace App\Livewire\Volt\User\Exam;

use Livewire\Volt\Component;

new class extends Component {
    public $remaining;

    public function mount($remaining)
    {
        $this->remaining = $remaining;
    }
}; ?>

<div class="flex items-center gap-1.5" x-data="examTimer({{ $remaining }})" x-init="startTimer()">
    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 9 0018 0z" />
    </svg>
    <span class="text-sm md:text-base font-semibold uppercase" :class="timeRemaining < 5 ? 'text-red-600' : ''">
        Remaining: <span x-text="formatTime(timeRemaining)"></span>
    </span>
</div>

<script>
    function examTimer(initialMinutes) {
        return {
            timeRemaining: initialMinutes,
            interval: null,

            startTimer() {
                if (this.timeRemaining <= 0) return;

                this.interval = setInterval(() => {
                    this.timeRemaining--;

                    if (this.timeRemaining <= 0) {
                        clearInterval(this.interval);
                        @this.call('submitExam');
                    }
                }, 60000);
            },

            formatTime(minutes) {
                return `${minutes} minute${minutes !== 1 ? 's' : ''}`;
            }
        }
    }
</script>
