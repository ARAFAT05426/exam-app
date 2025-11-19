@props([
    'id' => '',
    'name' => '',
    'label' => '',
    'model' => null,
    'value' => '',
    'required' => false,
    'autofocus' => false,
    'error' => '',
    'class' => '',
    'rgb' => true, // ✅ Default is now TRUE
])

@php
    $inputId = $id ?: ($name ?: 'color-input-' . uniqid());
    $borderClass = $error ? 'border-red-500' : 'border-[hsl(240_5.9%_90%)]';

    $defaultValue = $rgb ? ($value ?: '255 255 255') : ($value ?: '#ffffff');
@endphp

<div class="flex flex-col gap-1.5 w-full {{ $class }}">
    @if ($label)
        <label for="{{ $inputId }}" class="font-medium tracking-wide text-base lg:text-lg">
            {{ $label }}
            @if ($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif

    <div x-data="{
        rgbMode: {{ $rgb ? 'true' : 'false' }},
        colorValue: @if ($model) $wire.entangle('{{ $model }}') @else '{{ $defaultValue }}' @endif,
    
        // Computed: hexValue based on mode
        get hexValue() {
            if (!this.rgbMode) return this.colorValue;
            const parts = this.colorValue.split(' ').map(v => parseInt(v.trim()));
            if (parts.length !== 3) return '#ffffff';
            return '#' + parts.map(v => {
                const hex = Math.max(0, Math.min(255, v)).toString(16);
                return hex.padStart(2, '0');
            }).join('');
        },
    
        // Update from color picker
        onColorPick(hex) {
            if (this.rgbMode) {
                this.colorValue = this.hexToRgb(hex);
            } else {
                this.colorValue = hex;
            }
        },
    
        // Convert Hex → RGB string
        hexToRgb(hex) {
            hex = hex.replace('#', '');
            const r = parseInt(hex.substring(0, 2), 16);
            const g = parseInt(hex.substring(2, 4), 16);
            const b = parseInt(hex.substring(4, 6), 16);
            return `${r} ${g} ${b}`;
        },
    
        // Convert RGB → Hex string
        rgbToHex(rgb) {
            const parts = rgb.split(' ').map(v => parseInt(v.trim()));
            if (parts.length !== 3) return '#ffffff';
            return '#' + parts.map(v => {
                const hex = Math.max(0, Math.min(255, v)).toString(16);
                return hex.padStart(2, '0');
            }).join('');
        },
    
        // Validate and update manually entered RGB or HEX
        updateValue(value) {
            if (this.rgbMode) {
                const parts = value.split(' ').map(v => parseInt(v.trim()));
                if (parts.length === 3 && parts.every(v => v >= 0 && v <= 255)) {
                    this.colorValue = value;
                }
            } else if (/^#([A-Fa-f0-9]{6})$/.test(value)) {
                this.colorValue = value;
            }
        }
    }" class="flex items-center gap-2.5">
        {{-- Color picker --}}
        <input type="color" :value="hexValue" @input="onColorPick($event.target.value)"
            {{ $required ? 'required' : '' }} {{ $autofocus ? 'autofocus' : '' }}
            class="h-full w-1/5 border-0.25 rounded-xs cursor-pointer {{ $borderClass }}" style="padding: 0;" />

        {{-- Text input --}}
        <input id="{{ $inputId }}" type="text" x-model="colorValue" @input="updateValue($event.target.value)"
            :placeholder="rgbMode ? '255 255 255' : '#ffffff'"
            :pattern="rgbMode ? '^\\d{1,3}\\s+\\d{1,3}\\s+\\d{1,3}$' : '^#([A-Fa-f0-9]{6})$'"
            {{ $required ? 'required' : '' }}
            class="flex-1 px-5 py-2 md:py-3.5 text-sm bg-transparent border-0.25 rounded-xs outline-none focus:ring-0 focus:border-primary {{ $borderClass }}" />
    </div>

    @if ($error)
        <p class="mt-1 text-xs text-red-500">{{ $error }}</p>
    @endif
</div>
