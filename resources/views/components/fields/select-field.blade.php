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
    $selectId = $id ?: ($name ?: 'select-field-' . uniqid());
    $bind = $model ? "wire:model={$model}" : '';
    $borderClass = $error ? 'border-red-500 text-red-500' : 'border-[hsl(240_5.9%_90%)]';
    $current = old($name, $value);

    // Recursive function to render nested options
    $render = function ($options, $level = 0) use (&$render, $current) {
        $html = '';
        foreach ($options as $option) {
            $indent = str_repeat('&nbsp;&nbsp;', $level);
            $selected = $option['value'] == $current ? 'selected' : '';
            $disabled = isset($option['disabled']) && $option['disabled'] ? 'disabled' : '';

            $html .= "<option value=\"{$option['value']}\" {$selected} {$disabled}>";
            $html .= $indent . e($option['label']);
            $html .= '</option>';

            if (!empty($option['children'])) {
                $html .= $render($option['children'], $level + 1);
            }
        }
        return $html;
    };
@endphp

<div class="relative w-full flex flex-col gap-1.5 {{ $class }}">
    @if ($label)
        <label for="{{ $selectId }}" class="font-medium tracking-wide text-sm lg:text-base">
            {{ $label }}
            @if ($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif

    <div class="relative">
        <select id="{{ $selectId }}" name="{{ $name }}" {!! $bind !!}
            {{ $required ? 'required' : '' }}
            class="w-full text-sm bg-transparent border-0.25 rounded-xs px-5 py-2.5 pr-10 focus:outline-none focus:ring-0 focus:border-primary appearance-none {{ $borderClass }}"
            @if ($change) wire:change="{{ $change }}($event.target.value)" @endif>

            {{-- Deselectable placeholder --}}
            @if ($placeholder)
                <option value="" {{ !$current ? 'selected' : '' }}>
                    {{ $placeholder }}
                </option>
            @endif

            {!! $render($options) !!}
        </select>

        <!-- Arrow Icon -->
        <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-500 pointer-events-none transition-transform duration-300 peer-focus:rotate-180"
            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </div>

    @if ($error)
        <p class="text-xs text-red-500 mt-1">{{ $error }}</p>
    @endif
</div>
