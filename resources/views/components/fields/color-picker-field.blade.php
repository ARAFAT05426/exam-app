{{-- resources/views/components/fields/color-field.blade.php --}}

@props([
    'id' => '',
    'name' => '',
    'label' => '',
    'model' => null,
    'value' => '#000000',
    'error' => '',
    'required' => false,
    'class' => '',
    'withInput' => true,
])

@php
    $inputId = $id ?: ($name ?: 'color-' . uniqid());
    $textInputId = $inputId . '-text';
@endphp

<div class="relative w-full flex flex-col gap-1.5 {{ $class }}" x-data="{
    colorValue: '{{ old($name, $value) }}',
    isHexColor(color) {
        return /^#([0-9A-F]{3}){1,2}$/i.test(color);
    },
    updateColor(value) {
        if (this.isHexColor(value)) {
            this.colorValue = value.toUpperCase();
        }
    }
}" x-init="colorValue = '{{ old($name, $value) }}'">
    @if ($label)
        <label for="{{ $inputId }}" class="font-medium tracking-wide text-sm lg:text-base">
            {{ $label }}
            @if ($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif

    <div class="flex items-center gap-1.5">
        {{-- Color Picker --}}
        <div class="relative">
            <input id="{{ $inputId }}" name="{{ $name }}" type="color" x-model="colorValue"
                @if ($required) required @endif
                class="block size-10 cursor-pointer absolute opacity-0" {{ $attributes }} @click.stop
                @if ($model) wire:model.defer="{{ $model }}" @endif x-ref="colorInput" />
            <div class="size-10 p-0.5 rounded-xs border-0.25 border-dashed cursor-pointer"
                :style="'background-color: ' + (colorValue || '#FFFFFF')" @click="$refs.colorInput.click()"></div>
        </div>

        {{-- Optional Text Input --}}
        @if ($withInput)
            <input id="{{ $textInputId }}" type="text" x-model="colorValue"
                @input.debounce.300ms="updateColor($event.target.value)" placeholder="#RRGGBB"
                class="flex-1 text-sm bg-transparent border rounded-xs px-3.5 py-2.5 outline-none focus:ring-0 focus:border-primary-500
                    {{ $error ? 'border-red-500 text-red-500' : 'border-[hsl(240_5.9%_90%)]' }}" />
        @endif
    </div>

    @if ($error)
        <p class="text-xs text-red-500 mt-1">{{ $error }}</p>
    @endif
</div>
