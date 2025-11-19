{{-- resources/views/components/fields/tag-input.blade.php --}}

@props([
    'id' => '',
    'name' => '',
    'label' => '',
    'model' => null, // Livewire property name
    'placeholder' => 'Add tags...',
    'required' => false,
    'error' => '',
    'class' => '',
    'autocomplete' => 'off',
])

@php
    $inputId = $id ?: ($name ?: 'tag-input-' . uniqid());
    $borderClass = $error ? 'border-red-500' : 'border-[hsl(240_5.9%_90%)]';
@endphp

<div class="w-full flex flex-col gap-1.5 {{ $class }}">
    @if ($label)
        <label for="{{ $inputId }}" class="font-medium tracking-wide text-base lg:text-lg">
            {{ $label }}
            @if ($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif

    <div x-data="{
        input: '',
        tags: @if ($model) $wire.entangle('{{ $model }}') @else [] @endif,
        add() {
            let tag = this.input.trim();
            if (tag && !this.tags.includes(tag)) {
                this.tags.push(tag);
                this.input = '';
            }
        },
        remove(tag) {
            this.tags = this.tags.filter(t => t !== tag);
        },
        onKeyDown(e) {
            if (['Enter', ','].includes(e.key)) {
                e.preventDefault();
                this.add();
            } else if (e.key === 'Backspace' && !this.input && this.tags.length) {
                this.tags.pop();
            }
        }
    }">

        {{-- Input field --}}
        <input id="{{ $inputId }}" x-model="input" type="text" placeholder="{{ $placeholder }}"
            autocomplete="{{ $autocomplete }}" @keydown="onKeyDown"
            class="w-full px-5 py-2 md:py-3.5 text-sm bg-transparent border-0.25 rounded-xs outline-none focus:ring-0 focus:border-primary {{ $borderClass }}" />

        {{-- Tags list --}}
        <div x-show="tags.length" class="mt-1.5 flex flex-wrap gap-1.5">
            <template x-for="tag in tags" :key="tag">
                <span class="flex items-center gap-2 px-2.5 py-1 text-xs border-0.25 rounded-xs">
                    <span x-text="tag"></span>
                    <button type="button" @click="remove(tag)" aria-label="Remove tag" class="hover:text-red-500">
                        ×
                    </button>
                </span>
            </template>
        </div>

        {{-- Hidden field for normal form submission --}}
        @if ($name)
            <input type="hidden" name="{{ $name }}" :value="JSON.stringify(tags)" />
        @endif
    </div>

    {{-- Error message --}}
    @if ($error)
        <p class="text-xs text-red-500">{{ $error }}</p>
    @endif
</div>
