<?php

use Livewire\Volt\Component;

new class extends Component {}; ?>


{{-- Calculator Drawer --}}

<div x-cloak x-show="calculator_drawer" x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
    x-transition:leave="transition ease-in duration-300" x-transition:leave-start="translate-x-0"
    x-transition:leave-end="translate-x-full" @click.outside="calculator_drawer = false"
    class="fixed inset-y-0 bottom-0 right-0 w-1/4 h-full bg-background p-5 space-y-5 border-l-0.25 z-8">

    <div class="mb-5 flex-between">
        <h2 class="h5 font-bold">Questions</h2>
        <button @click="calculator_drawer=false" class="px-2.5 py-1 border-0.25 rounded-full">✕</button>
    </div>

    <input x-model="$store.calc.display" readonly
        class="w-full bg-transparent px-5 py-2.5 border-0.25 border-border text-xl focus:ring-0" placeholder="0">

    <button @click="$store.calc.copyResult()" class="w-full py-1.5 border-0.25  hover:bg-surface">
        Copy Result
    </button>

    <div class="grid grid-cols-4 gap-2.5">
        <template x-for="btn in $store.calc.buttons" :key="btn.label">
            <button @click="$store.calc.press(btn.label)" :class="btn.span ? 'col-span-2 ' + btn.class : btn.class"
                :style="btn.style ?? ''" x-text="btn.label"></button>
        </template>
    </div>

</div>
<script>
    document.addEventListener('alpine:init', () => {

        Alpine.store('calc', {

            display: '',
            buttons: [{
                    label: 'C',
                    class: 'py-3.5 font-semibold bg-red-100'
                },
                {
                    label: '/',
                    class: 'py-3.5 text-white',
                    style: 'background:#3b82f6'
                },

                {
                    label: '7',
                    class: 'py-3.5 border'
                },
                {
                    label: '8',
                    class: 'py-3.5 border'
                },
                {
                    label: '9',
                    class: 'py-3.5 border'
                },
                {
                    label: '×',
                    class: 'py-3.5 text-white',
                    style: 'background:#3b82f6'
                },

                {
                    label: '4',
                    class: 'py-3.5 border'
                },
                {
                    label: '5',
                    class: 'py-3.5 border'
                },
                {
                    label: '6',
                    class: 'py-3.5 border'
                },
                {
                    label: '-',
                    class: 'py-3.5 text-white',
                    style: 'background:#3b82f6'
                },

                {
                    label: '1',
                    class: 'py-3.5 border'
                },
                {
                    label: '2',
                    class: 'py-3.5 border'
                },
                {
                    label: '3',
                    class: 'py-3.5 border'
                },
                {
                    label: '+',
                    class: 'py-3.5 text-white',
                    style: 'background:#3b82f6'
                },

                {
                    label: '0',
                    class: 'py-3.5 border'
                },
                {
                    label: '.',
                    class: 'py-3.5 border'
                },
                {
                    label: '%',
                    class: 'py-3.5 border'
                },
                {
                    label: '=',
                    class: 'py-3.5 text-white font-bold col-span-3',
                    style: 'background:#10b981',
                    span: true
                },
            ],

            init() {},

            press(value) {
                if (value === 'C') {
                    this.display = '';
                    return;
                }
                if (value === '=') {
                    this.calculate();
                    return;
                }
                if (value === '×') value = '*';
                if (value === '÷') value = '/';

                this.display += value;
            },

            calculate() {
                try {
                    this.display = String(eval(this.display));
                } catch {
                    this.display = 'Error';
                }
            },

            copyResult() {
                navigator.clipboard.writeText(this.display || '0');
            },

        });

    });
</script>
