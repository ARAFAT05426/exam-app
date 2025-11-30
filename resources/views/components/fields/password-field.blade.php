@props([
    'id' => null,
    'name' => null,
    'label' => null,
    'model' => null,
    'placeholder' => 'Enter password...',
    'required' => false,
    'autocomplete' => 'current-password',
    'autofocus' => false,
    'error' => null,
    'class' => '',
])

@php
    $inputId = $id ?? ($name ?? 'password-' . Str::random(8));
    $modelBinding = $model ? "wire:model.defer=\"{$model}\"" : '';
    $borderClass = $error ? 'border-red-500' : 'border-gray-200 focus:border-primary-500';
@endphp

<div class="flex flex-col gap-1.5 w-full {{ $class }}">
    @if ($label)
        <label for="{{ $inputId }}" class="font-medium tracking-wide text-base lg:text-lg">
            {{ $label }} @if ($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif

    <div class="relative">
        <input id="{{ $inputId }}" name="{{ $name }}" type="password" placeholder="{{ $placeholder }}"
            {{ $required ? 'required' : '' }} {{ $autocomplete ? "autocomplete=\"{$autocomplete}\"" : '' }}
            {{ $autofocus ? 'autofocus' : '' }} {!! $modelBinding !!}
            class="w-full px-5 py-3.5 pr-10 text-sm bg-transparent border rounded-xs outline-none focus:ring-0 {{ $borderClass }}" />

        <button type="button"
            class="absolute right-3 top-1/2 -translate-y-1/2 opacity-75 hover:opacity-85 transition-all"
            aria-label="Toggle password visibility" x-data="{ show: false }"
            @click="show = !show; document.getElementById('{{ $inputId }}').type = show ? 'text' : 'password'">
            <svg x-cloak x-show="!show" class="size-4" viewBox="0 0 24 24" fill="none">
                <path
                    d="M22 12C22 12 18.3636 19 12 19C5.63636 19 2 12 2 12C2 12 5.63636 5 12 5C14.8779 5 17.198 6.43162 18.8762 8M9 12C9 13.6569 10.3431 15 12 15C13.6569 15 15 13.6569 15 12C15 10.3431 13.6569 9 12 9"
                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            <svg x-cloak x-show="show" class="size-4" viewBox="0 0 24 24" fill="none">
                <path
                    d="M22 12C22 12 21.3082 13.3317 20 14.8335M10 5.23552C10.3244 5.15822 10.6578 5.09828 11 5.05822C11.3254 5.02013 11.6588 5 12 5C14.8779 5 17.198 6.43162 18.8762 8M12 9C12.3506 9 12.6872 9.06015 13 9.17071C13.8524 9.47199 14.528 10.1476 14.8293 11C14.9398 11.3128 15 11.6494 15 12M3 3L21 21M12 15C11.6494 15 11.3128 14.9398 11 14.8293C10.1476 14.528 9.47202 13.8524 9.17073 13C9.11389 12.8392 9.07037 12.6721 9.0415 12.5M4.14701 9C3.83877 9.34451 3.56234 9.68241 3.31864 10C2.45286 11.1282 2 12 2 12C2 12 5.63636 19 12 19C12.3412 19 12.6746 18.9799 13 18.9418"
                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </button>
    </div>


    @if ($error)
        <p class="text-xs text-red-500 mt-1">{{ $error }}</p>
    @endif
</div>
