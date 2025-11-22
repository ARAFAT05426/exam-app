@props([
    'variant' => 'neutral',
    'text',
    'showBullet' => true,
    'class' => '',
])

@php
    $variantStyles = [
        'success' => 'bg-green-100 text-green-800 border border-green-300',
        'warning' => 'bg-yellow-100 text-yellow-800 border border-yellow-300',
        'error' => 'bg-red-100 text-red-800 border border-red-300',
        'info' => 'bg-sky-100 text-sky-800 border border-sky-300',
        'neutral' => 'bg-gray-100 text-gray-800 border border-gray-300',
        'active' => 'bg-emerald-100 text-emerald-800 border border-emerald-300',
        'inactive' => 'bg-gray-100 text-gray-500 border border-gray-300',
        'pending' => 'bg-purple-100 text-purple-800 border border-purple-300',
        'completed' => 'bg-indigo-100 text-indigo-800 border border-indigo-300',
        'processing' => 'bg-cyan-100 text-cyan-800 border border-cyan-300',
        'draft' => 'bg-gray-100 text-gray-500 border border-gray-300',
        'published' => 'bg-violet-100 text-violet-800 border border-violet-300',
        'archived' => 'bg-gray-100 text-gray-600 border border-gray-300',
        'verified' => 'bg-teal-100 text-teal-800 border border-teal-300',
        'unverified' => 'bg-orange-100 text-orange-800 border border-orange-300',
        'available' => 'bg-green-100 text-green-800 border border-green-300',
        'unavailable' => 'bg-rose-100 text-rose-800 border border-rose-300',
        'featured' => 'bg-pink-100 text-pink-800 border border-pink-300',
        'new' => 'bg-blue-100 text-blue-800 border border-blue-300',
        'expired' => 'bg-yellow-100 text-yellow-800 border border-yellow-300',
        'on-hold' => 'bg-purple-100 text-purple-800 border border-purple-300',
        'cancelled' => 'bg-red-100 text-red-800 border border-red-300',
        'refunded' => 'bg-teal-100 text-teal-800 border border-teal-300',
        'shipped' => 'bg-sky-100 text-sky-800 border border-sky-300',
        'delivered' => 'bg-green-100 text-green-800 border border-green-300',
        'scheduled' => 'bg-indigo-100 text-indigo-800 border border-indigo-300',
        'out_of_stock' => 'bg-red-200 text-red-900 border border-red-400',
        'custom' => '',
    ];

    $variantClass = $variantStyles[$variant] ?? $variantStyles['neutral'];
@endphp


<span
    {{ $attributes->merge(['class' => "flex-center gap-2.5 px-3.5 py-1.5 rounded-xs text-xs tracking-widest uppercase font-bold border-dashed {$variantClass} {$class}"]) }}
    data-variant="{{ $variant }}">
    @if ($showBullet)
        <b class="-mt-0.5 scale-[1.75] z-0">▧</b>
    @endif
    {{ $text }}
</span>
