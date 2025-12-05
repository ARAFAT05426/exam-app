<div x-data="{ question_drawer: false, calculator_drawer: false }" class="py-8 sm:py-10 md:py-12 xl:py-16">

    {{-- HEADER --}}
    <section x-data="{
        remaining: @js($remaining_time),
        updateInterval: null,
        init() {
            if (@js($package->duration) && this.remaining !== null && this.remaining > 0) {
                this.updateInterval = setInterval(() => {
                    if (this.remaining > 0) {
                        this.remaining--;
                    } else {
                        clearInterval(this.updateInterval);
                        $wire.finish();
                    }
                }, 1000);
            }
        },
        formatTime() {
            const h = Math.floor(this.remaining / 3600);
            const m = Math.floor((this.remaining % 3600) / 60);
            const s = this.remaining % 60;
            return h > 0 ? `${h}:${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}` : `${m}:${String(s).padStart(2,'0')}`;
        }
    }" @if ($package->duration && !$finished)
        x-on:beforeunload.window="clearInterval(updateInterval)"
        @endif>
        <div class="container">
            <div
                class="flex flex-wrap lg:flex-nowrap items-center justify-between gap-3.5 p-5 md:p-8 border-0.25 shadow-3d">
                <h3 class="h6 font-bold tracking-wider">{{ $package->name }}</h3>

                <div class="w-full md:w-fit flex items-center gap-3.5 md:gap-5">
                    @if ($package->duration && !$finished)
                        <div class="flex items-center gap-2.5 px-3.5 py-1.5 border-0.25 rounded" x-show="remaining > 0">
                            <svg class="size-6" viewBox="0 0 24 24" fill="none">
                                <path d="M12 8V12L14.5 14.5" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                                <path
                                    d="M7 3.33782C8.47087 2.48697 10.1786 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12C2 10.1786 2.48697 8.47087 3.33782 7"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                            </svg>
                            <span class="h7 font-semibold" x-text="formatTime()"></span>
                        </div>
                    @endif

                    @unless ($finished)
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
                                <path d="M8 12H9M16 12H12" stroke="currentColor" stroke-width="1.5"
                                    stroke-linecap="round" />
                                <path d="M16 8H15M12 8H8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                                <path d="M8 16H13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                                <path
                                    d="M3 14V10C3 6.22876 3 4.34315 4.17157 3.17157C5.34315 2 7.22876 2 11 2H13C16.7712 2 18.6569 2 19.8284 3.17157C20.4816 3.82476 20.7706 4.69989 20.8985 6M21 10V14C21 17.7712 21 19.6569 19.8284 20.8284C18.6569 22 16.7712 22 13 22H11C7.22876 22 5.34315 22 4.17157 20.8284C3.51839 20.1752 3.22937 19.3001 3.10149 18"
                                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                            </svg>
                        </button>
                    @endunless

                    <a href="{{ route('user.dashboard.exams') }}" title="Exit Exam">
                        <x-icons.log-out class="size-5 md:size-8" />
                    </a>
                </div>
            </div>
        </div>
    </section>

    <div class="container">
        @if ($finished)
            @if (!$show_review)
                {{-- RESULTS --}}
                <div class="mt-5 p-5 md:p-8 text-center border-0.25 shadow-3d">
                    <div
                        class="inline-flex items-center justify-center w-20 h-20 mb-4 rounded-full {{ $attempt->passed ? 'bg-green-100' : 'bg-red-100' }}">
                        <svg class="w-10 h-10 {{ $attempt->passed ? 'text-green-600' : 'text-red-600' }}"
                            fill="currentColor" viewBox="0 0 20 20">
                            @if ($attempt->passed)
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            @else
                                <path fill-rule="evenodd"
                                    d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                    clip-rule="evenodd" />
                            @endif
                        </svg>
                    </div>

                    <p
                        class="my-2.5 h5 {{ $attempt->passed ? 'text-green-500' : 'text-red-500' }} font-semibold uppercase">
                        {{ $attempt->passed ? '🎉 You Passed! 🎉' : 'You Failed' }}
                    </p>
                    <p class="md:text-lg font-semibold mb-2">SCORED {{ $attempt->earned_points }} OUT OF
                        {{ $attempt->total_points }}</p>
                    <h2 class="h4 font-bold mb-6">Exam Completed</h2>

                    <div class="flex flex-wrap gap-3 justify-center mt-6">
                        <button wire:click="startReview"
                            class="btn px-6 py-2.5 bg-primary text-white font-medium">REVIEW ANSWERS</button>
                        <button wire:click="$set('show_review_form', true)"
                            class="btn px-6 py-2.5 bg-blue-600 text-white font-medium">LEAVE A REVIEW</button>
                    </div>
                </div>

                {{-- REVIEW FORM MODAL --}}
                @if ($show_review_form)
                    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
                        <div class="bg-background rounded-lg p-6 md:p-8 max-w-lg w-full">
                            <div class="flex items-center justify-between mb-5">
                                <h3 class="h5 font-bold">Leave a Review</h3>
                                <button wire:click="$set('show_review_form', false)" class="text-2xl">&times;</button>
                            </div>

                            <form wire:submit.prevent="submitReview" class="space-y-5">
                                <div>
                                    <label class="block font-medium mb-2">Rating</label>
                                    <div class="flex gap-2">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <button type="button" wire:click="$set('rating', {{ $i }})"
                                                class="text-3xl transition">
                                                <span
                                                    class="{{ $rating >= $i ? 'text-yellow-400' : 'text-gray-300' }}">★</span>
                                            </button>
                                        @endfor
                                    </div>
                                </div>

                                <div>
                                    <label class="block font-medium mb-2">Your Review</label>
                                    <textarea wire:model="comment" rows="5"
                                        class="w-full px-4 py-2 border-0.25 rounded focus:outline-none focus:ring-2 focus:ring-primary"
                                        placeholder="Share your experience with this exam..."></textarea>
                                    @error('comment')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="flex gap-3">
                                    <button type="submit"
                                        class="flex-1 btn px-6 py-2.5 bg-primary text-white font-medium">SUBMIT
                                        REVIEW</button>
                                    <button type="button" wire:click="$set('show_review_form', false)"
                                        class="flex-1 btn px-6 py-2.5 bg-gray-200 font-medium">CANCEL</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif
            @else
                {{-- REVIEW MODE --}}
                @php $review = $review_data[$review_index]; @endphp
                <div class="mt-5 space-y-5">
                    <div class="p-5 md:p-8 border-0.25 shadow-3d space-y-5">
                        @if ($review['instructions'] || $review['context'])
                            <div class="space-y-3 pb-5 border-b">
                                @if ($review['instructions'])
                                    <div class="prose prose-sm md:prose-base max-w-none">{!! $review['instructions'] !!}</div>
                                @endif
                                @if ($review['context'])
                                    <div class="prose prose-sm md:prose-base max-w-none">{!! $review['context'] !!}</div>
                                @endif
                            </div>
                        @endif

                        <div class="flex items-center justify-center md:justify-between">
                            <h3 class="h6 font-semibold">{{ $review['question_text'] }}</h3>
                            <p class="h7 font-semibold text-right">{{ $review['points'] }} /
                                {{ $review['max_points'] }}</p>
                        </div>

                        <div class="grid md:grid-cols-2 gap-2.5 md:gap-5">
                            <div class="space-y-2.5">
                                <h4 class="flex items-center gap-2.5 font-semibold">
                                    <svg class="size-5 md:size-8" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    Your Answer
                                </h4>
                                <div
                                    class="p-2.5 md:p-5 {{ $review['is_correct'] ? 'bg-green-50 border-1.5 border-green-300' : 'bg-red-50 border-1.5 border-red-300' }}">
                                    @if ($review['work_shown'])
                                        <p class="mb-2.5">Your Calculation:</p>
                                        <div class="mb-3.5 p-2.5 bg-background whitespace-pre-wrap">
                                            {{ $review['work_shown'] }}</div>
                                    @endif
                                    <p
                                        class="font-medium {{ $review['is_correct'] ? 'text-green-700' : 'text-red-700' }}">
                                        {{ $review['user_answer'] ?: 'No answer provided' }}
                                    </p>
                                </div>
                            </div>

                            <div class="space-y-2.5">
                                <h4 class="flex items-center gap-2.5 font-semibold">
                                    <svg class="size-5 md:size-8" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Correct Answer{{ count($review['correct_answers']) > 1 ? 's' : '' }}
                                </h4>
                                <div class="p-2.5 md:p-5 bg-green-50 border-2 border-green-300">
                                    @if ($review['calculation'])
                                        <p class="mb-2.5">Correct Calculation:</p>
                                        <div class="mb-3.5 p-2.5 bg-background whitespace-pre-wrap">
                                            {!! $review['calculation'] !!}</div>
                                    @endif
                                    @foreach ($review['correct_answers'] as $answer)
                                        <p class="font-medium text-green-700">{{ $answer }}</p>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        @if ($review['explanation'])
                            <div class="mt-5 p-3.5 bg-blue-50 border-l-4 border-blue-400">
                                <h4 class="font-semibold text-blue-800 mb-2 flex items-center gap-2">
                                    <svg class="size-5 md:size-8" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Feedback & Explanation
                                </h4>
                                <div class="prose prose-sm max-w-none">{!! $review['explanation'] !!}</div>
                            </div>
                        @endif
                    </div>

                    <div class="flex items-center justify-between p-4 border-0.25 shadow-3d">
                        <button wire:click="prevReview" @disabled($review_index == 0)
                            class="btn px-4 md:px-5 py-2 md:py-2.5 bg-gray-200 font-medium disabled:opacity-50 disabled:cursor-not-allowed">⇦
                            PREV</button>
                        <div class="text-center">
                            <p class="text-xs md:text-sm">Question</p>
                            <p class="font-bold">{{ $review_index + 1 }} / {{ $review_data->count() }}</p>
                        </div>
                        @if ($review_index + 1 == $review_data->count())
                            <button wire:click="exitReview"
                                class="btn px-4 md:px-5 py-2 md:py-2.5 bg-primary text-white font-medium">EXIT
                                REVIEW</button>
                        @else
                            <button wire:click="nextReview"
                                class="btn px-4 md:px-5 py-2 md:py-2.5 bg-primary text-white font-medium">NEXT
                                ⇨</button>
                        @endif
                    </div>
                </div>
            @endif
        @else
            {{-- QUESTION MODE --}}
            <div class="mt-5 space-y-3.5 md:space-y-5 lg:space-y-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 p-5 md:p-8 border-0.25 shadow-3d">

                    <!-- Left Content -->
                    <div class="space-y-2.5 md:space-y-3.5">
                        <div class="-mt-2.5 md:-mt-3.5 prose prose-sm sm:prose-base md:prose-lg max-w-none">
                            {!! $current_question->instructions !!}
                        </div>

                        <div class="prose prose-sm sm:prose-base md:prose-lg max-w-none">
                            {!! $current_question->context !!}
                        </div>
                    </div>

                    <!-- Right Sticky Question Box -->
                    <div class="space-y-2.5 md:space-y-3.5 sticky top-28 h-fit">

                        <h2 class="mb-5 h6 font-medium gap-3.5">
                            {{ $current_question->question_text }}
                            <span
                                class="px-2.5 py-1 text-xs font-semibold
                @if ($current_question->difficulty === 'easy') bg-green-100 text-green-700
                @elseif($current_question->difficulty === 'medium') bg-yellow-100 text-yellow-700
                @else bg-red-100 text-red-700 @endif">
                                {{ ucfirst($current_question->difficulty) }}
                            </span>
                        </h2>

                        <hr>

                        @if ($current_question->type === 'multiple_choice')
                            <div class="space-y-1.5 md:space-y-2.5">
                                <label class="font-medium tracking-wide text-base lg:text-lg">Choose The Right
                                    Option</label>

                                @foreach ($current_question->options as $opt)
                                    <label
                                        class="flex items-center gap-2.5 px-3.5 py-2 border-0.25 border-opacity-50 rounded-sm cursor-pointer hover:bg-surface">
                                        <input type="radio" wire:model.live="user_answer"
                                            value="{{ $opt }}" class="size-4 text-primary focus:ring-0">
                                        <span class="capitalize md:text-lg font-medium">{{ $opt }}</span>
                                    </label>
                                @endforeach
                            </div>
                        @elseif($current_question->type === 'fill_in_the_blank')
                            <x-fields.text-field name="user_answer" label="Write your answer here."
                                model="user_answer" :autofocus="true" :required="true" :error="$errors->first('user_answer')" />
                        @elseif($current_question->type === 'calculation')
                            <x-fields.textarea-field name="work_shown" label="Write your calculation here."
                                model="work_shown" rows="8" :required="false" :error="$errors->first('work_shown')" />

                            <x-fields.text-field name="user_answer" label="Write your answer here."
                                model="user_answer" :autofocus="true" :required="true" :error="$errors->first('user_answer')" />
                        @endif

                    </div>

                </div>

                <div class="flex flex-wrap items-center justify-between gap-2.5">
                    <button wire:click="prev" @disabled($current == 0)
                        class="flex items-center gap-2.5 btn px-5 py-2.5 bg-gray-200 font-medium">
                        <span class="inline-block scale-125">⇦</span>
                        <span class="hidden md:inline-block">PREVIOUS</span>
                    </button>
                    <div class="text-base md:text-lg font-semibold">QUESTION {{ $current + 1 }} OF
                        {{ $questions->count() }}</div>
                    @if ($current == $questions->count() - 1)
                        <button wire:click="finish"
                            class="flex items-center gap-2.5 btn px-5 py-2.5 bg-primary text-white font-medium">
                            <span class="hidden md:inline-block">SUBMIT</span>
                            <span class="inline-block scale-125">⇨</span>
                        </button>
                    @else
                        <button wire:click="next"
                            class="flex items-center gap-2.5 btn px-5 py-2.5 bg-primary text-white font-medium">
                            <span class="hidden md:inline-block">NEXT</span>
                            <span class="inline-block scale-125">⇨</span>
                        </button>
                    @endif
                </div>
            </div>
        @endif
    </div>

    {{-- QUESTION DRAWER --}}
    <div x-cloak x-show="question_drawer" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-300" x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full" @click.outside="question_drawer = false"
        class="fixed inset-y-0 bottom-0 right-0 w-4/5 md:w-1/4 h-full bg-background p-5 space-y-5 border-l-0.25 z-8">
        <div class="mb-5 flex items-center justify-between">
            <h2 class="h5 font-bold">All Questions</h2>
            <button @click="question_drawer = false"
                class="px-2.5 py-1 border-0.25 rounded-full hover:bg-gray-100 transition">✕</button>
        </div>
        <hr class="my-3.5 border-opacity-50">

        <div class="grid grid-cols-4 gap-2.5">
            @foreach ($questions as $index => $question)
                @php
                    $answer = $attempt->answers()->where('question_id', $question->id)->first();
                    $status = $answer?->flagged
                        ? 'bg-yellow-400 text-white'
                        : ($answer?->correct === true
                            ? 'bg-green-500 text-white'
                            : (!empty($answer?->user_answer)
                                ? 'bg-gray-400 text-white'
                                : 'bg-surface border-0.25'));
                @endphp
                <button wire:click="setQuestion({{ $index }})"
                    class="w-full p-3.5 flex-center {{ $status }} font-bold border-0.25 border-opacity-25">{{ $index + 1 }}</button>
            @endforeach
        </div>

        <div class="mt-5 grid grid-cols-2 gap-2.5">
            <div class="flex items-center gap-2">
                <div class="size-3.5 bg-green-500"></div><span class="text-sm uppercase">Correct</span>
            </div>
            <div class="flex items-center gap-2">
                <div class="size-3.5 bg-yellow-400"></div><span class="text-sm uppercase">Flagged</span>
            </div>
            <div class="flex items-center gap-2">
                <div class="size-3.5 bg-gray-400"></div><span class="text-sm uppercase">Answered</span>
            </div>
            <div class="flex items-center gap-2">
                <div class="size-3.5 bg-surface border-0.25"></div><span class="text-sm uppercase">Unanswered</span>
            </div>
        </div>
    </div>

    {{-- CALCULATOR DRAWER --}}
    <livewire:pages.user.exams.partial.calculator wire:key="calculator-drawer" />
</div>
