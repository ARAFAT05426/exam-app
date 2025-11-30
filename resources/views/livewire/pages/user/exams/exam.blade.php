<section x-data="{
    question_drawer: false,
    calculator_drawer: false,
    remaining: @js($remaining_time),
    updateInterval: null,

    init() {
        if (this.remaining !== null && this.remaining > 0) {
            this.startTimer();
        } else if (this.remaining === 0) {
            $wire.finish();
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
    class="py-8 sm:py-10 md:py-12 xl:py-16"
    >
    <div class="container">
        {{-- Header --}}
        <div class="flex flex-wrap lg:flex-nowrap items-center justify-between gap-3.5 p-5 md:p-8 border-0.25 shadow-3d">
            <h3 class="h6 font-bold tracking-wider">{{ $package->name }}</h3>

            <div class="w-full md:w-fit flex items-center gap-3.5 md:gap-5">
                @if ($package->duration && !$finished)
                    <div class="flex items-center gap-2.5" x-show="remaining > 0">
                        <svg class="size-5 md:size-8" viewBox="0 0 24 24" fill="none">
                            <path d="M12 8V12L14.5 14.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round">
                            </path>
                            <path
                                d="M7 3.33782C8.47087 2.48697 10.1786 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12C2 10.1786 2.48697 8.47087 3.33782 7"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                        </svg>
                        <span class="h6 font-bold" x-text="formatTime()"></span>
                    </div>
                @endif

                <button wire:click="flag" title="Flag Question">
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
                        <path
                            d="M18.18 8.03933L18.6435 7.57589C19.4113 6.80804 20.6563 6.80804 21.4241 7.57589C22.192 8.34374 22.192 9.58868 21.4241 10.3565L20.9607 10.82M18.18 8.03933C18.18 8.03933 18.238 9.02414 19.1069 9.89309C19.9759 10.762 20.9607 10.82 20.9607 10.82M18.18 8.03933L13.9194 12.2999C13.6308 12.5885 13.4865 12.7328 13.3624 12.8919C13.2161 13.0796 13.0906 13.2827 12.9882 13.4975C12.9014 13.6797 12.8368 13.8732 12.7078 14.2604L12.2946 15.5L12.1609 15.901M20.9607 10.82L16.7001 15.0806C16.4115 15.3692 16.2672 15.5135 16.1081 15.6376C15.9204 15.7839 15.7173 15.9094 15.5025 16.0118C15.3203 16.0986 15.1268 16.1632 14.7396 16.2922L13.5 16.7054L13.099 16.8391M13.099 16.8391L12.6979 16.9728C12.5074 17.0363 12.2973 16.9867 12.1553 16.8447C12.0133 16.7027 11.9637 16.4926 12.0272 16.3021L12.1609 15.901M13.099 16.8391L12.1609 15.901"
                            stroke="currentColor" stroke-width="1.5" />
                        <path d="M8 13H10.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                        <path d="M8 9H14.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                        <path d="M8 17H9.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                        <path
                            d="M19.8284 3.17157C18.6569 2 16.7712 2 13 2H11C7.22876 2 5.34315 2 4.17157 3.17157C3 4.34315 3 6.22876 3 10V14C3 17.7712 3 19.6569 4.17157 20.8284C5.34315 22 7.22876 22 11 22H13C16.7712 22 18.6569 22 19.8284 20.8284C20.7715 19.8853 20.9554 18.4796 20.9913 16"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                    </svg>
                </button>

                <a href="{{ route('user.dashboard.exams') }}" title="Exit Exam">
                    <x-icons.log-out class="size-5 md:size-8" />
                </a>
            </div>
        </div>

        @if ($finished)
            {{-- Results View --}}
            <div class="p-5 md:p-8 text-center border-0.25 shadow-3d">
                {{-- Icon and Status --}}
                <div
                    class="inline-flex items-center justify-center w-20 h-20 mb-4 rounded-full {{ $attempt->passed ? 'bg-green-100' : 'bg-red-100' }}">
                    @if ($attempt->passed)
                        <svg class="w-10 h-10 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                clip-rule="evenodd"></path>
                        </svg>
                    @else
                        <svg class="w-10 h-10 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                clip-rule="evenodd"></path>
                        </svg>
                    @endif
                </div>
                <p class="my-2.5 h5 {{ $attempt->passed ? 'text-green-500' : 'text-red-500' }} font-semibold uppercase">
                    {{ $attempt->passed ? '🎉 You Passed! 🎉' : ' You Failed' }}
                </p>
                <p class="md:text-lg font-semibold">SCORED {{ $attempt->earned_points }} OUT OF
                    {{ $attempt->total_points }}
                </p>
                <h2 class="h4 font-bold">Exam Completed</h2>
                <a href="{{ route('user.dashboard.exams') }}"
                    class="inline-block mt-5 btn-primary px-8 py-3.5 tracking-wider text-base font-medium">
                    CONTINUE
                </a>
                <button wire:click="retry"
                    class="px-8 py-3.5 bg-blue-600 text-white rounded font-semibold hover:bg-blue-700 transition">
                    RETRY EXAM
                </button>
            </div>
        @else
            {{-- Drawers --}}
            <livewire:pages.user.exams.partial.calculator wire:key="calculator-drawer" />

            <livewire:pages.user.exams.partial.questions :questions="$questions" :attempt="$attempt->id" :current="$current"
                wire:key="question-drawer" />

            <div class="space-y-3.5 md:space-y-5 lg:space-y-8">
                {{-- Question Content --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 p-5 md:p-8 border-0.25 shadow-3d">

                    <div class="space-y-3.5 md:space-y-5 lg:space-y-8">
                        <div>{!! $current_question->instructions !!}</div>
                    </div>

                    <div class="space-y-2.5 md:space-y-3.5">
                        <div>{!! $current_question->context !!}</div>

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
                                        <input type="radio" wire:model="user_answer" value="{{ $opt }}"
                                            class="size-4 text-primary">
                                        <span class="capitalize md:text-lg font-medium">{{ $opt }}</span>
                                    </label>
                                @endforeach
                            </div>
                        @endif

                        {{-- FILL IN THE BLANK --}}
                        @if ($current_question->type === 'fill_in_the_blank')
                            <x-fields.text-field name="user_answer" label="Write your answer here."
                                model="user_answer" :required="true" :error="$errors->first('user_answer')" />
                        @endif

                        {{-- CALCULATION --}}
                        @if ($current_question->type === 'calculation')
                            <x-fields.textarea-field name="work_shown" label="Write your calculation here."
                                model="work_shown" rows="8" :required="false" :error="$errors->first('work_shown')" />

                            <x-fields.text-field name="user_answer" label="Write your answer here."
                                model="user_answer" :required="true" :error="$errors->first('user_answer')" />
                        @endif

                    </div>
                </div>

                {{-- Navigation --}}
                <div class="mt-5 flex flex-wrap items-center justify-between gap-2.5">

                    <button wire:click="prev"
                        class="flex items-center gap-2.5 btn px-5 py-2.5 bg-gray-200 font-medium"
                        @disabled($current == 0)>
                        <span class="inline-block scale-125">⇦</span> <span
                            class="hidden md:inline-block">PREVIOUS</span>
                    </button>

                    <div class="text-base md:text-lg font-semibold">
                        QUESTION {{ $current + 1 }} OF {{ $questions->count() }}
                    </div>

                    @if ($current + 1 == $questions->count())
                        <button wire:click="finish" class="btn px-5 py-2.5 bg-green-600 text-white font-medium">
                            FINISH EXAM
                        </button>
                    @else
                        <button wire:click="next"
                            class="flex items-center gap-2.5 btn px-5 py-2.5 bg-primary text-white font-medium">
                            <span class="hidden md:inline-block">NEXT</span> <span
                                class="inline-block scale-125">⇨</span>
                        </button>
                    @endif

                </div>
            </div>
        @endif
    </div>
</section>
