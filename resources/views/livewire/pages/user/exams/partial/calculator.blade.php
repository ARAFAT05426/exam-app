<?php

use Livewire\Volt\Component;

new class extends Component {};
?>
{{-- Calculator Drawer --}}
<div x-cloak x-show="calculator_drawer" x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
    x-transition:leave="transition ease-in duration-300" x-transition:leave-start="translate-x-0"
    x-transition:leave-end="translate-x-full" @click.outside="calculator_drawer = false"
    class="fixed inset-y-0 bottom-0 right-0 w-4/5 md:w-1/4 h-full bg-background p-5 space-y-5 border-l-0.25 z-8"
    role="dialog" aria-labelledby="calculator-title" aria-modal="true">

    <header class="mb-5 flex-between">
        <h2 id="calculator-title" class="h5 font-bold">Calculator</h2>
        <button @click="calculator_drawer=false" class="px-2.5 py-1 border-0.25 rounded-full"
            aria-label="Close calculator">✕</button>
    </header>

    <main class="space-y-5">
        <input x-model="$store.calc.display" readonly
            class="w-full bg-transparent px-5 py-2.5 border-0.25 border-border text-xl focus:ring-0" placeholder="0"
            aria-label="Calculator display">

        <button @click="$store.calc.copyResult()" class="w-full py-1.5 border-0.25 hover:bg-surface"
            aria-label="Copy calculation result">
            Copy Result
        </button>

        <div class="grid grid-cols-4 gap-2.5" role="grid">
            <template x-for="btn in $store.calc.buttons" :key="btn.label">
                <button @click="$store.calc.press(btn.label)" :class="btn.span ? 'col-span-2 ' + btn.class : btn.class"
                    :style="btn.style ?? ''" :aria-label="btn.label + ' button'" x-text="btn.label"
                    role="gridcell"></button>
            </template>
        </div>
    </main>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.store('calc', {
            display: '',
            lastExpression: '',
            buttonStyles: {
                number: 'py-3.5 border-0.5',
                operator: 'py-3.5 text-white',
                special: 'py-3.5 font-semibold'
            },

            get buttons() {
                return [{
                        label: 'C',
                        class: this.buttonStyles.special + ' bg-red-100'
                    },
                    {
                        label: '⌫',
                        class: this.buttonStyles.special + ' bg-gray-100'
                    },
                    {
                        label: '/',
                        class: this.buttonStyles.operator,
                        style: 'background:#3b82f6'
                    },
                    {
                        label: '×',
                        class: this.buttonStyles.operator,
                        style: 'background:#3b82f6'
                    },
                    {
                        label: '√',
                        class: this.buttonStyles.special + ' bg-purple-100'
                    },
                    {
                        label: '7',
                        class: this.buttonStyles.number
                    },
                    {
                        label: '8',
                        class: this.buttonStyles.number
                    },
                    {
                        label: '9',
                        class: this.buttonStyles.number
                    },
                    {
                        label: '-',
                        class: this.buttonStyles.operator,
                        style: 'background:#3b82f6'
                    },

                    {
                        label: '4',
                        class: this.buttonStyles.number
                    },
                    {
                        label: '5',
                        class: this.buttonStyles.number
                    },
                    {
                        label: '6',
                        class: this.buttonStyles.number
                    },
                    {
                        label: '+',
                        class: this.buttonStyles.operator,
                        style: 'background:#3b82f6'
                    },

                    {
                        label: '1',
                        class: this.buttonStyles.number
                    },
                    {
                        label: '2',
                        class: this.buttonStyles.number
                    },
                    {
                        label: '3',
                        class: this.buttonStyles.number
                    },
                    {
                        label: '=',
                        class: this.buttonStyles.operator + ' font-bold',
                        style: 'background:#10b981',
                        span: 2
                    },

                    {
                        label: '0',
                        class: this.buttonStyles.number
                    },
                    {
                        label: '.',
                        class: this.buttonStyles.number
                    },

                ];
            },

            init() {
                // Initialize calculator state
                this.reset();
            },

            reset() {
                this.display = '';
                this.lastExpression = '';
            },

            press(value) {
                if (value === 'C') {
                    this.reset();
                    return;
                }

                if (value === '⌫') {
                    this.display = this.display.slice(0, -1);
                    return;
                }

                if (value === '√') {
                    this.calculateSquareRoot();
                    return;
                }

                if (value === '=') {
                    this.calculate();
                    return;
                }

                // Convert display symbols to JavaScript operators
                const operatorMap = {
                    '×': '*',
                    '÷': '/'
                };

                this.display += operatorMap[value] || value;
            },

            calculateSquareRoot() {
                if (!this.display) {
                    this.display = 'Error';
                    return;
                }

                try {
                    // Use Function constructor for security
                    const value = new Function('return ' + this.display)();
                    if (value < 0) {
                        this.display = 'Error';
                        return;
                    }
                    this.lastExpression = `√(${this.display})`;
                    this.display = String(Math.sqrt(value));
                } catch (error) {
                    this.display = 'Error';
                    console.error('Square root calculation error:', error);
                }
            },

            calculate() {
                // Store the expression before calculation
                this.lastExpression = this.display;

                try {
                    // Use Function constructor instead of eval for better security
                    const result = new Function('return ' + this.display)();
                    this.display = String(result);
                } catch (error) {
                    this.display = 'Error';
                    console.error('Calculation error:', error);
                }
            },

            copyResult() {
                let textToCopy = '';

                if (this.lastExpression) {
                    // Format the expression for display
                    const formattedExpression = this.lastExpression
                        .replace(/\*/g, '×')
                        .replace(/\//g, '÷');

                    textToCopy = `${formattedExpression} = ${this.display}`;
                } else {
                    textToCopy = this.display || '0';
                }

                navigator.clipboard.writeText(textToCopy)
                    .then(() => {
                        // Could add a toast notification here
                        console.log('Result copied to clipboard');
                    })
                    .catch(err => {
                        console.error('Failed to copy: ', err);
                    });
            }
        });
    });
</script>
