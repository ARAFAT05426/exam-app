<?php

use Livewire\Volt\Component;
use App\Models\Package;

new class extends Component {
    public Package $package;
    public int $remaining; // seconds
    public bool $showExitConfirmation = false;
    public array $flagged = []; // keyed by question index (0-based)

    protected $listeners = [
        'questionAnswered' => 'handleQuestionAnswered', // optional hook from parent
    ];

    public function mount(Package $package, $remaining = null)
    {
        $this->package = $package;
        // allow override (useful in tests); default to package duration or 0
        $this->remaining = $remaining ?? ($package->duration ? $package->duration * 60 : 0);
    }

    public function confirmExit()
    {
        $this->showExitConfirmation = true;
    }

    public function cancelExit()
    {
        $this->showExitConfirmation = false;
    }

    public function toggleFlag(int $index)
    {
        if (isset($this->flagged[$index]) && $this->flagged[$index]) {
            unset($this->flagged[$index]);
        } else {
            $this->flagged[$index] = true;
        }

        // Notify parent component to mark/unmark question visually or store flag state
        $this->emitUp('questionFlagToggled', $index, isset($this->flagged[$index]));
    }
};
?>

<div x-data="{ show_calc: false, show_questions: false }">

    <!-- HEADER -->
    <div class="px-5 py-3.5 border-0.25 rounded-sm shadow-3d">
        <div class="flex-between flex-wrap lg:flex-nowrap gap-5">
            <h1 class="h6 font-semibold">{{ $package->name }}</h1>

            <div class="flex flex-wrap-reverse md:flex-nowrap items-center gap-3.5">

                <!-- TIMER -->
                <div class="flex items-center gap-1.5">
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 9 0118 0z" />
                    </svg>
                    <span class="text-sm md:text-base font-semibold uppercase">
                        Remaining: {{ gmdate('i:s', $remaining) }}
                    </span>
                </div>

                <!-- ================= ICON BUTTONS ================= -->
                <div class="flex items-center gap-1.5 md:gap-3.5">

                    <!-- Calculator -->
                    <button @click="show_calc = !show_calc"
                        class="relative group p-1.5 rounded-md hover:bg-surface hover:border-border" title="Calculator">
                        <svg class="size-4 md:size-6" viewBox="0 0 24 24" fill="none">
                            <path
                                d="M22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C21.5093 4.43821 21.8356 5.80655 21.9449 8"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                            <path
                                d="M18 8.5H14M18 14.5H14M18 17.5H14M10 8.5H8M8 8.5L6 8.5M8 8.5L8 6.5M8 8.5L8 10.5M9.5 14.5L8 16M8 16L6.5 17.5M8 16L6.5 14.5M8 16L9.5 17.5"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                        </svg>
                    </button>

                    <!-- Mark Question -->
                    <button class="relative group p-1.5 rounded-md hover:bg-surface hover:border-border"
                        title="Mark Question">
                        <svg class="size-4 md:size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                        </svg>
                    </button>

                    <!-- Overview / Questions -->
                    <button @click="show_questions = !show_questions"
                        class="relative group p-1.5 rounded-md hover:bg-surface hover:border-border" title="Overview">
                        <svg class="size-4 md:size-6" viewBox="0 0 24 24" fill="none">
                            <path d="M6 15.8L7.14286 17L10 14" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M6 8.8L7.14286 10L10 7" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M13 9L18 9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                            <path d="M13 16L18 16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
                            </path>
                            <path
                                d="M22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C21.5093 4.43821 21.8356 5.80655 21.9449 8"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                        </svg>
                    </button>

                    <!-- Exit -->
                    <a href="{{ route('user.dashboard.index') }}" wire:click="confirmExit"
                        class="relative group p-1.5 rounded-md hover:bg-surface hover:border-border" title="Exit">
                        <svg class="size-4 md:size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </a>
                </div>
                <!-- ================= END RESTORED ICON BLOCK ================= -->
            </div>
        </div>
    </div>


    <!-- ========================================================= -->
    <!--            QUESTIONS SIDEBAR (SLIDE-IN)                   -->
    <!-- ========================================================= -->
    <div x-cloak x-show="show_questions" @click.outside="show_questions = false"
        x-transition:enter="transition transform duration-300" x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0" x-transition:leave="transition transform duration-300"
        x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
        class="fixed right-0 top-0 h-full w-4/5 lg:w-1/4 bg-background border-l-0.25 shadow z-8 p-5 space-y-5">

        <div class="flex justify-between items-center">
            <h3 class="h5 font-semibold">Questions</h3>
            <button @click="show_questions = false"
                class="px-3 py-1 border rounded-full hover:bg-surface_alt">✕</button>
        </div>

        <div class="grid grid-cols-4 gap-2.5">
            @foreach ($package->questions as $index => $q)
                <div class="p-3.5 border rounded-sm hover:bg-surface cursor-pointer"
                    @click="$wire.setCurrent({{ $index }}); show_questions = false">
                    <span class="font-semibold">{{ $loop->iteration }}:</span>
                </div>
            @endforeach
        </div>
    </div>
    <!-- ========================================================= -->
    <!--              CALCULATOR SIDEBAR (SLIDE-IN)                -->
    <!-- ========================================================= -->
    <div x-cloak x-data="calculator()" x-show="show_calc" @click.outside="show_calc = false"
        x-transition:enter="transition transform duration-300" x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0" x-transition:leave="transition transform duration-300"
        x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
        class="fixed right-0 top-0 h-full w-4/5 lg:w-1/4 bg-background border-l shadow z-8 p-5 space-y-5">

        <div class="flex justify-between items-center">
            <h3 class="h5 font-semibold">Calculator</h3>
            <button @click="show_calc = false" class="px-3 py-1 border rounded-full hover:bg-surface_alt">✕</button>
        </div>

        <input x-model="display"
            class="w-full bg-transparent px-5 py-3.5 border-0.25 border-border rounded-sm focus:ring-0"
            placeholder="0">

        <button @click="copy()" class="w-full py-2 border rounded-sm hover:bg-surface_alt">
            Copy Result
        </button>

        <div class="grid grid-cols-4 gap-2.5">

            <template x-for="btn in buttons" :key="btn.label">
                <button :class="btn.class" :style="btn.style" :class="btn.span ? 'col-span-2' : ''"
                    @click="press(btn.label)">
                    <span x-text="btn.label"></span>
                </button>
            </template>
        </div>
    </div>
</div>

<!-- ==================== CALCULATOR LOGIC ==================== -->
<script>
    function calculator() {
        return {
            display: '',
            buttons: [{
                    label: 'C',
                    class: 'py-3 rounded-sm font-semibold',
                    style: 'background:#fee2e2'
                },
                {
                    label: '(',
                    class: 'py-3 rounded-sm border'
                },
                {
                    label: ')',
                    class: 'py-3 rounded-sm border'
                },
                {
                    label: '/',
                    class: 'py-3 rounded-sm text-white',
                    style: 'background:#3b82f6'
                },

                {
                    label: '7',
                    class: 'py-3 rounded-sm border'
                },
                {
                    label: '8',
                    class: 'py-3 rounded-sm border'
                },
                {
                    label: '9',
                    class: 'py-3 rounded-sm border'
                },
                {
                    label: '×',
                    class: 'py-3 rounded-sm text-white',
                    style: 'background:#3b82f6'
                },

                {
                    label: '4',
                    class: 'py-3 rounded-sm border'
                },
                {
                    label: '5',
                    class: 'py-3 rounded-sm border'
                },
                {
                    label: '6',
                    class: 'py-3 rounded-sm border'
                },
                {
                    label: '-',
                    class: 'py-3 rounded-sm text-white',
                    style: 'background:#3b82f6'
                },

                {
                    label: '1',
                    class: 'py-3 rounded-sm border'
                },
                {
                    label: '2',
                    class: 'py-3 rounded-sm border'
                },
                {
                    label: '3',
                    class: 'py-3 rounded-sm border'
                },
                {
                    label: '+',
                    class: 'py-3 rounded-sm text-white',
                    style: 'background:#3b82f6'
                },

                {
                    label: '0',
                    class: 'py-3 rounded-sm border'
                },
                {
                    label: '.',
                    class: 'py-3 rounded-sm border'
                },

                {
                    label: '=',
                    class: 'py-3 rounded-sm text-white font-bold',
                    style: 'background:#10b981',
                    span: true
                },

                {
                    label: '%',
                    class: 'py-3 rounded-sm border'
                },
            ],

            press(v) {
                if (v === 'C') return this.display = '';
                if (v === '=') return this.calculate();
                this.display += v;
            },

            calculate() {
                try {
                    this.display = eval(
                        this.display.replace('×', '*')
                        .replace('÷', '/')
                    );
                } catch {
                    this.display = 'Error';
                }
            },

            copy() {
                navigator.clipboard.writeText(this.display || '0');
            }
        }
    }
</script>
