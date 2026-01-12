@props([
'variant' => 'neutral',
'text',
'showBullet' => true,
'class' => '',
])

@php
$variant = strtolower($variant);
$key = strtolower($text);

/* ===============================
| Variant → Styles
=============================== */
$variantStyles = [
'success' => 'bg-green-100 text-green-800 border border-green-300',
'warning' => 'bg-yellow-100 text-yellow-800 border border-yellow-300',
'error' => 'bg-red-100 text-red-800 border border-red-300',
'info' => 'bg-sky-100 text-sky-800 border border-sky-300',
'neutral' => 'bg-gray-100 text-gray-800 border border-gray-300',

'active' => 'bg-emerald-100 text-emerald-800 border border-emerald-300',
'draft' => 'bg-gray-100 text-gray-500 border border-gray-300',
'pending' => 'bg-purple-100 text-purple-800 border border-purple-300',
'approved' => 'bg-green-100 text-green-800 border border-green-300',
'rejected' => 'bg-red-100 text-red-800 border border-red-300',

'trialing' => 'bg-blue-100 text-blue-800 border border-blue-300',
'canceled' => 'bg-red-100 text-red-800 border border-red-300',
'expired' => 'bg-yellow-100 text-yellow-800 border border-yellow-300',
'past_due' => 'bg-orange-100 text-orange-800 border border-orange-300',

// Exam-specific
'in_progress' => 'bg-blue-100 text-blue-800 border border-blue-300',
'completed' => 'bg-green-100 text-green-800 border border-green-300',
'failed' => 'bg-red-100 text-red-800 border border-red-300',
'graded' => 'bg-purple-100 text-purple-800 border border-purple-300',

'custom' => '',
];

/* ===============================
| Status → Dutch labels
=============================== */
$translations = [
// Common
'active' => 'Actief',
'draft' => 'Concept',

// Approval flow
'pending' => 'In afwachting',
'approved' => 'Goedgekeurd',
'rejected' => 'Afgewezen',

// Subscription / Stripe
'trialing' => 'Proefperiode',
'canceled' => 'Niet actief',
'expired' => 'Verlopen',
'past_due' => 'Achterstallig',

// Exam-specific
'in_progress' => 'Bezig',
'completed' => 'Voltooid',
'failed' => 'Niet geslaagd',
'graded' => 'Beoordeeld',
];

$variantClass = $variantStyles[$variant] ?? $variantStyles['neutral'];

// Safe fallback if a new status appears
$translatedText = $translations[$key] ?? ucfirst(str_replace('_', ' ', $key));
@endphp

<span {{ $attributes->merge([
    'class' => "flex-center gap-2.5 px-3.5 py-1.5 rounded-xs text-xs tracking-widest uppercase font-bold border-dashed
    {$variantClass} {$class}"
    ]) }}
    data-variant="{{ $variant }}"
    >
    @if ($showBullet)
    <b class="-mt-0.5 scale-[1.75] z-0">▧</b>
    @endif

    {{ $translatedText }}
</span>