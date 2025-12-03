<?php

use Livewire\Volt\Component;

new class extends Component {
    public $package;
    public $remaining_time;
    public $finished;
    public $flagged;

    public function mount($package, $remaining_time, $finished, $flagged)
    {
        $this->package = $package;
        $this->remaining_time = $remaining_time;
        $this->finished = $finished;
        $this->flagged = $flagged;
    }
}; ?>

<section x-data="{
    remaining: @js($remaining_time),
    updateInterval: null,

    init() {
        if (@js($package->duration) && this.remaining !== null && this.remaining > 0) {
            this.startTimer();
        }
    },

    startTimer() {
        this.updateInterval = setInterval(() => {
            if (this.remaining > 0) {
                this.remaining--;
            } else {
                clearInterval(this.updateInterval);
                $wire.finish();
            }
        }, 1000);
    },

    formatTime() {
        const h = Math.floor(this.remaining / 3600);
        const m = Math.floor((this.remaining % 3600) / 60);
        const s = this.remaining % 60;

        if (h > 0) {
            return `${h}:${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`;
        }
        return `${m}:${String(s).padStart(2,'0')}`;
    }
}" @if ($package->duration && !$finished)
    x-on:beforeunload.window="clearInterval(updateInterval)"
    @endif
    >
    <div class="container">
        {{-- Header --}}
        <div class="flex flex-wrap lg:flex-nowrap items-center justify-between gap-3.5 p-5 md:p-8 border-0.25 shadow-3d">
            <h3 class="h6 font-bold tracking-wider">{{ $package->name }}</h3>

            <div class="w-full md:w-fit flex items-center gap-3.5 md:gap-5">
                @if ($package->duration && !$finished)
                    <div class="flex items-center gap-2.5 px-3.5 py-1.5 border-0.25 rounded" x-show="remaining > 0">
                        <svg class="size-6" viewBox="0 0 24 24" fill="none">
                            <path d="M12 8V12L14.5 14.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                            </path>
                            <path
                                d="M7 3.33782C8.47087 2.48697 10.1786 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12C2 10.1786 2.48697 8.47087 3.33782 7"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                        </svg>
                        <span class="h7 font-semibold" x-text="formatTime()"></span>
                    </div>
                @endif

                @if (!$finished)
                    <button wire:click="$dispatch('flag-question')" title="Flag Question">
                        <svg class="size-5 md:size-8" :class="{ 'text-yellow-500': @js($flagged) }"
                            viewBox="0 0 24 24" fill="none">
                            <path
                                d="M3 11.0975V16.0909C3 19.1875 3 20.7358 3.73411 21.4123C4.08422 21.735 4.52615 21.9377 4.99692 21.9915C5.98402 22.1045 7.13675 21.0849 9.44216 19.0458C10.4612 18.1445 10.9708 17.6938 11.5603 17.5751C11.8506 17.5166 12.1494 17.5166 12.4397 17.5751C13.0292 17.6938 13.5388 18.1445 14.5578 19.0458C16.8633 21.0849 18.016 22.1045 19.0031 21.9915C19.4739 21.9377 19.9158 21.735 20.2659 21.4123C21 20.7358 21 19.1875 21 16.0909V11.0975C21 6.80891 21 4.6646 19.682 3.3323C18.364 2 16.2426 2 12 2C7.75736 2 5.63604 2 4.31802 3.3323C3.5108 4.14827 3.19796 5.26881 3.07672 7"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                            <path d="M15 6H9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                        </svg>
                    </button>

                    <button @click="calculator_drawer = true" title="Calculator">
                        <svg class="size-5 md:size-8" viewBox="0 0 24 24" fill="none">
                            <path
                                d="M22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C21.5093 4.43821 21.8356 5.80655 21.9449 8"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                            <path
                                d="M18 8.5H14M18 14.5H14M18 17.5H14M10 8.5H8M8 8.5L6 8.5M8 8.5L8 6.5M8 8.5L8 10.5M9.5 14.5L8 16M8 16L6.5 17.5M8 16L6.5 14.5M8 16L9.5 17.5"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                        </svg>
                    </button>

                    <button @click="question_drawer = true" title="All Questions">
                        <svg class="size-5 md:size-8" viewBox="0 0 24 24" fill="none">
                            <path d="M8 12H9M16 12H12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
                            </path>
                            <path d="M16 8H15M12 8H8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
                            </path>
                            <path d="M8 16H13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                            <path
                                d="M3 14V10C3 6.22876 3 4.34315 4.17157 3.17157C5.34315 2 7.22876 2 11 2H13C16.7712 2 18.6569 2 19.8284 3.17157C20.4816 3.82476 20.7706 4.69989 20.8985 6M21 10V14C21 17.7712 21 19.6569 19.8284 20.8284C18.6569 22 16.7712 22 13 22H11C7.22876 22 5.34315 22 4.17157 20.8284C3.51839 20.1752 3.22937 19.3001 3.10149 18"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                        </svg>
                    </button>
                @endif

                <a href="{{ route('user.dashboard.exams') }}" title="Exit Exam">
                    <x-icons.log-out class="size-5 md:size-8" />
                </a>
            </div>
        </div>
    </div>
</section>
