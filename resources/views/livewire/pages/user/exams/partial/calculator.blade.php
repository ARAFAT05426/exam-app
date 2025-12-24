<?php

use Livewire\Volt\Component;

new class extends Component {};
?>

{{-- Calculator Drawer --}}
<div x-data="{ calculator_card_modal: false }" x-cloak>
    <div x-show="calculator_drawer" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-300" x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full" @click.outside="calculator_drawer = false"
        class="fixed inset-y-0 bottom-0 right-0 w-4/5 md:w-1/4 h-full bg-background p-5 space-y-5 border-l-0.25 z-50"
        role="dialog" aria-labelledby="calculator-title" aria-modal="true">

        <header class="mb-5 flex-between">
            <h2 id="calculator-title" class="h5 font-bold">Rekenmachine</h2>
            <button @click="calculator_drawer=false" class="px-2.5 py-1 border-0.25 rounded-full"
                aria-label="Close calculator">✕</button>
        </header>

        <main class="space-y-5">
            <input x-model="$store.calc.display" readonly
                class="w-full bg-transparent px-5 py-2.5 border-0.25 border-border text-xl focus:ring-0" placeholder="0"
                aria-label="Calculator display">

            <button @click="$store.calc.copyResult()" class="w-full py-1.5 border-0.25 hover:bg-surface"
                aria-label="Copy calculation result">
                Kopieer berekening naar tekstvak
            </button>

            <div class="grid grid-cols-4 gap-2.5" role="grid">
                <template x-for="btn in $store.calc.buttons" :key="btn.label">
                    <button @click="$store.calc.press(btn.label)"
                        :class="btn.span ? 'col-span-2 ' + btn.class : btn.class" :style="btn.style ?? ''"
                        :aria-label="btn.label + ' button'" x-text="btn.label" role="gridcell"></button>
                </template>
            </div>

            <button @click="calculator_card_modal = true" class="w-full py-1.5 border-0.25 hover:bg-surface">
                Open rekenkaart
            </button>
        </main>
    </div>

    {{-- Calculator Card Modal --}}
    <div x-show="calculator_card_modal" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0" class="fixed inset-0 flex-center overflow-y-auto z-50"
        @click.outside="calculator_card_modal = false" role="dialog">

        <!-- Background -->
        <div class="fixed inset-0 bg-black bg-opacity-50"></div>

        <!-- Modal -->
        <div class="relative bg-background p-3.5 md:p-5" x-data="{
            index: 0,
            images: [
                '/images/calculator_card.webp',
                '/images/calculator_card_2.webp'
            ],
            next() {
                this.index = (this.index + 1) % this.images.length;
            },
            prev() {
                this.index = (this.index - 1 + this.images.length) % this.images.length;
            }
        }">

            <header class="mb-3.5 flex justify-between items-center">
                <h2 class="h5 font-bold">Rekenkaart</h2>
                <button @click='calculator_card_modal = false' class="px-2.5 py-1 border-0.25 rounded-sm">✕</button>
            </header>

            <main class="space-y-3.5">
                <!-- Image viewer: click zoom with cursor change -->
                <div class="relative w-full overflow-hidden"
                    x-data="{
                        zoom: false,
                        x: 50,
                        y: 50,
                        move(e) {
                            if (!this.zoom) return;
                            const rect = e.target.getBoundingClientRect();
                            this.x = ((e.clientX - rect.left) / rect.width) * 100;
                            this.y = ((e.clientY - rect.top) / rect.height) * 100;
                        },
                        toggle() {
                            this.zoom = !this.zoom;
                        }
                    }">

                    <img
                        :src="images[index]"
                        @click="toggle"
                        @mousemove="move($event)"
                        class="h-[80vh] w-auto select-none transition-transform duration-200"
                        :style="`
                            cursor: ${zoom ? 'zoom-out' : 'zoom-in'};
                            transform: ${zoom ? 'scale(2)' : 'scale(1)'};
                            transform-origin: ${x}% ${y}%;
                        `"
                        draggable="false"
                    />

                </div>
                <!-- Indicators -->
                <div class="flex justify-center gap-2">
                    <template x-for="(img, i) in images" :key="i">
                        <div @click="index = i" class="h-2.5 border-0.25 rounded-sm cursor-pointer transition-all"
                            :class="index === i ? 'w-6 bg-primary' : 'w-3.5 bg-background'">
                        </div>
                    </template>
                </div>
            </main>
        </div>
    </div>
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
            return [
                { label: 'C', class: this.buttonStyles.special + ' bg-red-100' },
                { label: '⌫', class: this.buttonStyles.special + ' bg-gray-100' },
                { label: '/', class: this.buttonStyles.operator, style: 'background:#3b82f6' },
                { label: '×', class: this.buttonStyles.operator, style: 'background:#3b82f6' },
                { label: '√', class: this.buttonStyles.special + ' bg-purple-100' },
                { label: '7', class: this.buttonStyles.number },
                { label: '8', class: this.buttonStyles.number },
                { label: '9', class: this.buttonStyles.number },
                { label: '-', class: this.buttonStyles.operator, style: 'background:#3b82f6' },
                { label: '4', class: this.buttonStyles.number },
                { label: '5', class: this.buttonStyles.number },
                { label: '6', class: this.buttonStyles.number },
                { label: '+', class: this.buttonStyles.operator, style: 'background:#3b82f6' },
                { label: '1', class: this.buttonStyles.number },
                { label: '2', class: this.buttonStyles.number },
                { label: '3', class: this.buttonStyles.number },
                { label: '=', class: this.buttonStyles.operator + ' font-bold', style: 'background:#10b981', span: 2 },
                { label: '0', class: this.buttonStyles.number },
                { label: '.', class: this.buttonStyles.number }
            ];
        },

        init() {
            this.reset();
        },

        reset() {
            this.display = '';
            this.lastExpression = '';
        },

        press(value) {
            if (value === 'C') { this.reset(); return; }
            if (value === '⌫') { this.display = this.display.slice(0, -1); return; }
            if (value === '√') { this.calculateSquareRoot(); return; }
            if (value === '=') { this.calculate(); return; }

            const operatorMap = { '×': '*', '÷': '/' };
            this.display += operatorMap[value] || value;
        },

        calculateSquareRoot() {
            if (!this.display) { this.display = 'Error'; return; }
            try {
                const value = new Function('return ' + this.display)();
                if (value < 0) { this.display = 'Error'; return; }
                this.lastExpression = `√(${this.display})`;
                this.display = String(Math.sqrt(value));
            } catch (error) {
                this.display = 'Error';
                console.error('Square root calculation error:', error);
            }
        },

        calculate() {
            this.lastExpression = this.display;
            try {
                const result = new Function('return ' + this.display)();
                this.display = String(result);
            } catch (error) {
                this.display = 'Error';
                console.error('Calculation error:', error);
            }
        },

        copyResult() {
            let value = '';
            if (this.lastExpression) {
                const formatted = this.lastExpression.replace(/\*/g, '×').replace(/\//g, '÷');
                value = `${formatted} = ${this.display}`;
            } else {
                value = this.display || '0';
            }

            // Dispatch custom event
            window.dispatchEvent(new CustomEvent('calculator-result', { detail: value }));
        }
    });

    // Listen for calculator result and set Livewire field
    document.addEventListener('calculator-result', (e) => {
        if (window.Livewire) {
            const lwEl = document.querySelector('[wire\\:id]');
            if (lwEl) {
                Livewire.find(lwEl.getAttribute('wire:id')).set('work_shown', e.detail);
            }
        }
    });
});
</script>
