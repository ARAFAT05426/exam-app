@props([
    'id' => '',
    'name' => '',
    'label' => '',
    'model' => null,
    'value' => '',
    'options' => [],
    'placeholder' => '-- Select --',
    'required' => false,
    'error' => '',
    'class' => '',
    'change' => null,
])

@php
    use Illuminate\Support\Str;

    $selectId = $id ?: ($name ?: 'select-field-' . uniqid());
    $bind = $model ? "wire:model={$model}" : '';
    $borderClass = $error ? 'border-red-500 text-red-500' : 'border-[hsl(240_5.9%_90%)]';

    $flattenOptions = function ($options) use (&$flattenOptions) {
        $flat = [];
        foreach ($options as $option) {
            $flat[$option['value']] = $option['label'];
            if (!empty($option['children'])) {
                $flat += $flattenOptions($option['children']);
            }
        }
        return $flat;
    };

    $flatOptions = $flattenOptions($options);
    $selected = $flatOptions[old($name, $value)] ?? $placeholder;
@endphp


<div class="relative w-full flex flex-col gap-1.5 {{ $class }}" x-data="{
    open: false,
    selected: '{{ $selected }}',
    selectedValue: '{{ old($name, $value) }}',
    select(value, label) {
        this.selectedValue = value;
        this.selected = label;
        this.open = false;
        @if ($model) $wire.{{ $model }} = value; @endif
        @if ($change) $wire.{{ $change }}(value); @endif
    }
}">
    @if ($label)
        <label for="{{ $selectId }}" class="font-medium tracking-wide text-sm lg:text-base">
            {{ $label }} @if ($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif

    <input type="hidden" name="{{ $name }}" x-model="selectedValue" {!! $bind !!}
        :required="{{ $required ? 'true' : 'false' }}" />

    <button type="button"
        class="flex-between w-full text-left text-sm border-0.25 rounded-xs px-5 py-2.5 focus:outline-none {{ $borderClass }}"
        @click="open = !open" :aria-expanded="open" id="{{ $selectId }}">
        <span x-text="selected"></span>
        <svg :class="{ 'rotate-90': open }" class="size-3.5 transition-transform duration-200" fill="none"
            stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
    </button>

    <div x-show="open" @click.away="open = false"
        class="absolute inset-x-0 top-full mt-1.5 w-full bg-light border-0.25 rounded-xs max-h-60 divide-y overflow-y-auto text-xs z-20"
        x-transition>
        @foreach ($options as $option)
            <x-fields.option :option="$option" :level="0" />
        @endforeach
    </div>

    @if ($error)
        <p class="text-xs text-red-500 mt-1">{{ $error }}</p>
    @endif
</div>
