<div x-data="{
    question_drawer: false,
    review_drawer: false,
    calculator_drawer: false,
    show_unanswered_modal: false,
    unanswered_count: 0,
    total_questions: 0,
    appendCalculation(result) {
        const currentWork = this.$wire.work_shown || '';
        const newValue = currentWork + (currentWork ? '\n' : '') + result;
        this.$wire.set('work_shown', newValue);
    }
}" x-on:calculator-result.window="appendCalculation($event.detail)"
    x-on:show-unanswered-warning.window="show_unanswered_modal = true; unanswered_count = $event.detail.count; total_questions = $event.detail.total"
    class="py-8 sm:py-10 md:py-12 xl:py-16">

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
                        $wire.confirmFinish();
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

                <div class="h-3 bg-surface rounded-full border-0.25 overflow-hidden" style="width: 10rem;">
                    <div class="bg-primary h-3 rounded-full transition-all duration-300"
                        style="width: {{ (($current + 1) / $questions->count()) * 100 }}%">
                    </div>
                </div>

                <div class="w-full md:w-fit flex items-center gap-3.5 md:gap-5">
                    @if ($package->duration && !$finished)
                    <div class="flex items-center gap-2.5 px-3.5 py-1.5 border-0.25 rounded" x-show="remaining > 0">
                        <svg class="size-6" viewBox="0 0 24 24" fill="none">
                            <path d="M12 8V12L14.5 14.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path
                                d="M7 3.33782C8.47087 2.48697 10.1786 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12C2 10.1786 2.48697 8.47087 3.33782 7"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                        </svg>
                        <span class="h7 font-semibold" x-text="formatTime()"></span>
                    </div>
                    @endif

                    @unless ($finished)
                    <button wire:click="flag" title="Vraag markeren">
                        <svg class="size-5 md:size-8" :class="{ 'text-yellow-500': @js($flagged) }" viewBox="0 0 24 24"
                            fill="none">
                            <path
                                d="M3 11.0975V16.0909C3 19.1875 3 20.7358 3.73411 21.4123C4.08422 21.735 4.52615 21.9377 4.99692 21.9915C5.98402 22.1045 7.13675 21.0849 9.44216 19.0458C10.4612 18.1445 10.9708 17.6938 11.5603 17.5751C11.8506 17.5166 12.1494 17.5166 12.4397 17.5751C13.0292 17.6938 13.5388 18.1445 14.5578 19.0458C16.8633 21.0849 18.016 22.1045 19.0031 21.9915C19.4739 21.9377 19.9158 21.735 20.2659 21.4123C21 20.7358 21 19.1875 21 16.0909V11.0975C21 6.80891 21 4.6646 19.682 3.3323C18.364 2 16.2426 2 12 2C7.75736 2 5.63604 2 4.31802 3.3323C3.5108 4.14827 3.19796 5.26881 3.07672 7"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                            <path d="M15 6H9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                        </svg>
                    </button>

                    <button @click="calculator_drawer = true" title="Rekenmachine">
                        <svg class="size-5 md:size-8" viewBox="0 0 24 24" fill="none">
                            <path
                                d="M22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C21.5093 4.43821 21.8356 5.80655 21.9449 8"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                            <path
                                d="M18 8.5H14M18 14.5H14M18 17.5H14M10 8.5H8M8 8.5L6 8.5M8 8.5L8 6.5M8 8.5L8 10.5M9.5 14.5L8 16M8 16L6.5 17.5M8 16L6.5 14.5M8 16L9.5 17.5"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                        </svg>
                    </button>

                    <button @click="question_drawer = true" title="Vragenoverzicht">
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
                    @else
                    <button @click="review_drawer = true" title="Vragenoverzicht">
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

                    <a href="{{ route('user.dashboard.exams') }}" title="Examen verlaten">
                        <x-icons.log-out class="size-5 md:size-8" />
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- UNANSWERED QUESTIONS WARNING MODAL --}}
    <div x-cloak x-show="show_unanswered_modal"
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4"
        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100">
        <div class="bg-background rounded-lg p-6 md:p-8 max-w-md w-full mx-auto"
            @click.outside="show_unanswered_modal = false" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100">
            <div class="flex items-center justify-center mb-4">
                <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center">
                    <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
            </div>

            <h3 class="text-xl font-bold text-center mb-3">Onbeantwoorde vragen</h3>

            <p class="text-center mb-6">
                Je hebt enkele vragen niet beantwoord.
                <br><br>

                Onbeantwoorde vragen worden als fout gerekend. Wil je het examen toch indienen?
            </p>

            <div class="flex gap-3">
                <button @click="show_unanswered_modal = false"
                    class="flex-1 btn px-6 py-2.5 bg-gray-200 font-medium hover:bg-gray-300 transition">
                    ANNULEREN
                </button>
                <button wire:click="confirmFinish" @click="show_unanswered_modal = false"
                    class="flex-1 btn px-6 py-2.5 bg-primary text-white font-medium hover:bg-primary-dark transition">
                    TOCH INDIENEN
                </button>
            </div>
        </div>
    </div>

    <div class="container">
        @if ($finished)
        @if (!$show_review)
        {{-- RESULTS --}}
        <div class="mt-5 p-5 md:p-8 text-center border-0.25 shadow-3d">
            @php
            $rawScore = $attempt->total_points > 0
            ? ($attempt->earned_points / $attempt->total_points) * 9 + 1
            : 0;
            $scoreRounded = round($rawScore, 1);
            $score = number_format($scoreRounded, 1, ',', '');
            $passed = $scoreRounded >= 5.5;
            @endphp

            <h2 class="h4 font-bold mb-6">Examen voltooid</h2>

            <div
                class="inline-flex items-center justify-center w-20 h-20 mb-4 rounded-full {{ $passed ? 'bg-green-100' : 'bg-red-100' }}">
                <svg class="w-10 h-10 {{ $passed ? 'text-green-600' : 'text-red-600' }}" fill="currentColor"
                    viewBox="0 0 20 20">
                    @if ($passed)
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

            <p class="my-2.5 h5 {{ $passed ? 'text-green-500' : 'text-red-500' }} font-semibold uppercase">
                {{ $passed ? '🎉 Geslaagd! 🎉' : 'Gezakt ' }}
            </p>

            <p class="md:text-lg font-semibold mb-2">
                Cijfer: {{ $score }}
            </p>
            <div class="flex flex-wrap gap-3 justify-center mt-6">
                <button wire:click="startReview" class="btn px-6 py-2.5 bg-primary text-white font-medium">ANTWOORDEN
                    BEKIJKEN</button>
                <button wire:click="$set('show_review_form', true)"
                    class="btn px-6 py-2.5 bg-blue-600 text-white font-medium">LAAT EEN REVIEW ACHTER
                </button>
            </div>
        </div>

        {{-- REVIEW FORM MODAL --}}
        @if ($show_review_form)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
            <div class="bg-background rounded-lg p-6 md:p-8 max-w-lg w-full">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="h5 font-bold">Laat een review achter</h3>
                    <button wire:click="$set('show_review_form', false)" class="text-2xl">&times;</button>
                </div>

                <form wire:submit.prevent="submitReview" class="space-y-5">
                    <div>
                        <label class="block font-medium mb-2">Beoordeling</label>
                        <div class="flex gap-2">
                            @for ($i = 1; $i <= 5; $i++) <button type="button" wire:click="$set('rating', {{ $i }})"
                                class="text-3xl transition">
                                <span class="{{ $rating >= $i ? 'text-yellow-400' : 'text-gray-300' }}">★</span>
                                </button>
                                @endfor
                        </div>
                    </div>

                    <div>
                        <label class="block font-medium mb-2">Jouw beoordeling</label>
                        <textarea wire:model="comment" rows="5"
                            class="w-full px-4 py-2 border-0.25 rounded focus:outline-none focus: focus:"
                            placeholder="Deel jouw ervaring..."></textarea>
                        @error('comment')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-3">
                        <button type="submit" class="flex-1 btn px-6 py-2.5 bg-primary text-white font-medium">
                            VERZENDEN
                        </button>

                        <button type="button" wire:click="$set('show_review_form', false)"
                            class="flex-1 btn px-6 py-2.5 bg-gray-200 font-medium">ANNULEREN</button>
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
                <div class="pb-5 grid grid-cols-2 gap-3.5 border-b">
                    @if ($review['instructions'])
                    <div class="prose prose-sm md:prose-base max-w-none">{!! $review['instructions'] !!}</div>
                    @endif
                    @if ($review['context'])
                    <div class="prose prose-sm md:prose-base max-w-none">{!! $review['context'] !!}</div>
                    @endif
                </div>
                @endif

                <h3 class="h6 font-semibold">{{ $review['question_text'] }}</h3>

                <div class="grid md:grid-cols-2 gap-2.5 md:gap-5">
                    <div class="space-y-2.5">
                        <h4 class="flex items-center gap-2.5 font-semibold">
                            <svg class="size-5 md:size-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Jouw antwoord
                        </h4>
                        <div
                            class="p-2.5 md:p-5 {{ $review['is_correct'] ? 'bg-green-50 border-1.5 border-green-300' : 'bg-red-50 border-1.5 border-red-300' }}">
                            @if ($review['work_shown'])
                            <p class="mb-2.5">Jouw berekening:</p>
                            <div class="mb-3.5 p-2.5 bg-background whitespace-pre-wrap">
                                {{ $review['work_shown'] }}</div>
                            @endif
                            <p class="font-medium {{ $review['is_correct'] ? 'text-green-700' : 'text-red-700' }}">
                                {{ $review['user_answer'] ?: 'Geen antwoord gegeven.' }}
                            </p>
                        </div>
                    </div>

                    <div class="space-y-2.5">
                        <h4 class="flex items-center gap-2.5 font-semibold">
                            <svg class="size-5 md:size-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Het juiste antwoord
                        </h4>
                        <div class="p-2.5 md:p-5 bg-green-50 border-2 border-green-300">
                            @if ($review['calculation'])
                            <p class="mb-2.5">Correct antwoord:</p>
                            <div class="mb-3.5 p-2.5 bg-background whitespace-pre-wrap">
                                {!! $review['calculation'] !!}</div>
                            @endif
                            @foreach ($review['correct_answers'] as $answer)
                            <p class="font-medium text-green-700">{{ $answer }}</p>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between p-4 border-0.25 shadow-3d">
                <button wire:click="prevReview" @disabled($review_index==0)
                    class="btn px-4 md:px-5 py-2 md:py-2.5 bg-gray-200 font-medium disabled:opacity-50 disabled:cursor-not-allowed">⇦
                    VORIGE</button>
                <div class="text-center">
                    <p class="text-xs md:text-sm">Vraag</p>
                    <p class="font-bold">{{ $review_index + 1 }} / {{ $review_data->count() }}</p>
                </div>
                @if ($review_index + 1 == $review_data->count())
                <button wire:click="exitReview"
                    class="btn px-4 md:px-5 py-2 md:py-2.5 bg-primary text-white font-medium">AFSLUITEN</button>
                @else
                <button wire:click="nextReview"
                    class="btn px-4 md:px-5 py-2 md:py-2.5 bg-primary text-white font-medium">VOLGENDE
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
                </div>

                <!-- Right Sticky Question Box -->
                <div class="space-y-2.5 md:space-y-3.5 sticky top-28 h-fit">

                    <div class="prose prose-sm sm:prose-base md:prose-lg max-w-none">
                        {!! $current_question->context !!}
                    </div>

                    <h2 class="mb-5 text-lg font-semibold gap-3.5">
                        {{ $current_question->question_text }}
                    </h2>

                    <hr>

                    @if ($current_question->type === 'multiple_choice')
                    <div class="space-y-1.5 md:space-y-2.5">
                        @foreach ($current_question->options as $opt)
                        <label
                            class="flex items-center gap-2.5 px-3.5 py-2 border-0.25 border-opacity-50 rounded-sm cursor-pointer hover:bg-surface">
                            <input type="radio" wire:model.live="user_answer" value="{{ $opt }}"
                                class="size-4 text-primary focus:">
                            <span class="capitalize md:text-lg font-medium">{{ $opt }}</span>
                        </label>
                        @endforeach
                    </div>
                    @elseif($current_question->type === 'fill_in_the_blank')
                    <x-fields.numeric-field name="user_answer" label="Antwoord" model="user_answer"
                        placeholder="Alleen getallen invoeren" step="any" :autofocus="true" :required="true"
                        :error="$errors->first('user_answer')" />
                    @elseif($current_question->type === 'calculation')
                    <x-fields.textarea-field name="work_shown" label="Berekening" model="work_shown"
                        placeholder="Schrijf hier jouw berekening" rows="8" :required="false"
                        :error="$errors->first('work_shown')" />

                    <x-fields.numeric-field name="user_answer" label="Antwoord" model="user_answer"
                        placeholder="Alleen getallen invoeren" step="any" :autofocus="true" :required="true"
                        :error="$errors->first('user_answer')" />
                    @endif

                </div>

            </div>

            <div class="flex flex-wrap items-center justify-between gap-2.5">
                <button wire:click="prev" @disabled($current==0)
                    class="flex items-center gap-2.5 btn px-5 py-2.5 bg-gray-200 font-medium disabled:opacity-50 disabled:cursor-not-allowed">
                    <span class="inline-block scale-125">⇦</span>
                    <span class="hidden md:inline-block">VORIGE</span>
                </button>
                <div class="text-base md:text-lg font-semibold">VRAAG {{ $current + 1 }} VAN
                    {{ $questions->count() }}</div>
                @if ($current == $questions->count() - 1)
                @php
                $answeredCount = $attempt->answers()->whereNotNull('user_answer')->where('user_answer', '!=',
                '')->count();
                $unansweredCount = $questions->count() - $answeredCount;
                @endphp
                <button wire:click="finish"
                    class="flex items-center gap-2.5 btn px-5 py-2.5 {{ $unansweredCount > 0 ? 'bg-yellow-500 hover:bg-yellow-600' : 'bg-primary' }} text-white font-medium relative">
                    {{-- @if($unansweredCount > 0)
                    <span
                        class="absolute -top-2 -right-2 bg-red-500 text-white text-xs font-bold rounded-full w-6 h-6 flex items-center justify-center">
                        {{ $unansweredCount }}
                    </span>
                    @endif --}}
                    <span class="hidden md:inline-block">INDIENEN</span>
                    <span class="inline-block scale-125">⇨</span>
                </button>

                @else
                <button wire:click="next"
                    class="flex items-center gap-2.5 btn px-5 py-2.5 bg-primary text-white font-medium">
                    <span class="hidden md:inline-block">VOLGENDE</span>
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
        class="fixed inset-y-0 bottom-0 right-0 w-4/5 md:w-1/4 h-full bg-background p-5 space-y-5 border-l-0.25 z-50 overflow-y-auto">
        <div class="mb-5 flex items-center justify-between">
            <h2 class="h5 font-bold">Vragenoverzicht</h2>
            <button @click="question_drawer = false"
                class="px-2.5 py-1 border-0.25 rounded-full hover:bg-gray-100 transition">✕</button>
        </div>
        <hr class="my-3.5 border-opacity-50">

        <div class="grid grid-cols-4 gap-2.5">
            @foreach ($questions as $index => $question)
            @php
            $answer = $attempt->answers()->where('question_id', $question->id)->first();

            $isFlagged = $answer?->flagged;
            $isAnswered = !empty($answer?->user_answer);

            if ($isFlagged && $isAnswered) {
            // Marked + Answered (Review Mode)
            $borderColor = '#3B82F6';
            $textColor = '#92400E';
            $bgColor = '#FEF3C7'; // yellowish
            } elseif ($isFlagged) {
            // Only Marked
            $borderColor = '#E5E7EB';
            $textColor = '#B45309';
            $bgColor = '#FEF3C7';
            } elseif ($isAnswered) {
            // Only Answered (BLUE)
            $borderColor = '#3B82F6';
            $textColor = '#1D4ED8';
            $bgColor = '#FFFFFF';
            } else {
            // Unanswered
            $borderColor = '#E5E7EB';
            $textColor = '#6B7280';
            $bgColor = '#FFFFFF';
            }
            @endphp

            <button wire:click="setQuestion({{ $index }})" @click="question_drawer = false"
                class="w-full p-3.5 flex-center font-bold transition hover:opacity-80"
                style="border: 4px solid {{ $borderColor }}; color: {{ $textColor }}; background: {{ $bgColor }};">
                {{ $index + 1 }}
            </button>

            @endforeach
        </div>

        <div class="mt-5 grid grid-cols-2 gap-2.5">
            <div class="flex items-center gap-2">
                <div class="size-3.5" style="background: #3B82F6;"></div>
                <span class="text-sm uppercase">Beantwoord</span>
            </div>
            <div class="flex items-center gap-2">
                <div class="size-3.5 bg-surface border-0.25"></div>
                <span class="text-sm uppercase">Onbeantwoord</span>
            </div>
            <div class="flex items-center gap-2">
                <div class="size-3.5 bg-yellow-400"></div>
                <span class="text-sm uppercase">Gemarkeerd</span>
            </div>
        </div>
    </div>

    {{-- REVIEW DRAWER --}}
    <div x-cloak x-show="review_drawer" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-300" x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full" @click.outside="review_drawer = false"
        class="fixed inset-y-0 bottom-0 right-0 w-4/5 md:w-1/4 h-full bg-background p-5 space-y-5 border-l-0.25 z-50 overflow-y-auto">
        <div class="mb-5 flex items-center justify-between">
            <h2 class="h5 font-bold">Vragenoverzicht</h2>
            <button @click="review_drawer = false"
                class="px-2.5 py-1 border-0.25 rounded-full hover:bg-gray-100 transition">✕</button>
        </div>
        <hr class="my-3.5 border-opacity-50">

        <div class="grid grid-cols-4 gap-2.5">
            @if($review_data && $review_data->isNotEmpty())
            @foreach ($review_data as $index => $review)
            @php
            $isUnanswered = empty($review['user_answer']);

            if ($review['is_correct']) {
            $borderColor = '#22C55E'; // green - correct
            $textColor = '#166534';
            $bgColor = 'white';
            } elseif ($isUnanswered) {
            $borderColor = '#9CA3AF'; // gray - unanswered
            $textColor = '#374151';
            $bgColor = 'white';
            } else {
            $borderColor = '#EF4444'; // red - incorrect
            $textColor = '#991B1B';
            $bgColor = 'white';
            }

            $isActive = $index === $review_index;
            if ($isActive) {
            $bgColor = '#FEF3C7'; // yellow highlight for active
            }
            @endphp
            <button wire:click="setReviewQuestion({{ $index }})" @click="review_drawer = false"
                class="w-full p-3.5 flex-center font-bold transition hover:opacity-80 {{ $isActive ? ' ' : '' }}"
                style="border: 4px solid {{ $borderColor }}; color: {{ $textColor }}; background: {{ $bgColor }};">
                {{ $index + 1 }}
            </button>
            @endforeach
            @endif
        </div>

        <div class="mt-5 grid grid-cols-2 gap-2.5">
            <div class="flex items-center gap-2">
                <div class="size-3.5 bg-green-500"></div>
                <span class="text-sm uppercase">JUIST</span>
            </div>
            <div class="flex items-center gap-2">
                <div class="size-3.5 bg-red-500"></div>
                <span class="text-sm uppercase">Onjuist</span>
            </div>
            <div class="flex items-center gap-2">
                <div class="size-3.5 bg-gray-400"></div>
                <span class="text-sm uppercase">Onbeantwoord</span>
            </div>
            <div class="flex items-center gap-2">
                <div class="size-3.5 bg-yellow-300  "></div>
                <span class="text-sm uppercase">Huidige</span>
            </div>
        </div>
    </div>

    {{-- CALCULATOR DRAWER --}}
    <livewire:pages.user.exams.partial.calculator wire:key="calculator-drawer" />
</div>