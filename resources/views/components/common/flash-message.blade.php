@props([
    'type' => 'success',
    'message' => '',
    'timeout' => 1000,
])

@php
    $styles = [
        'success' => 'bg-green-100 text-green-800 border-green-300',
        'error' => 'bg-red-100 text-red-800 border-red-300',
        'warning' => 'bg-yellow-100 text-yellow-800 border-yellow-300',
        'info' => 'bg-blue-100 text-blue-800 border-blue-300',
    ];
@endphp

<div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, {{ $timeout }})" x-transition
    class="px-5 py-2.5 text-sm border-2 border-dashed rounded-xs mb-3.5 {{ $styles[$type] ?? $styles['info'] }}">
    {{ $message }}
</div>
