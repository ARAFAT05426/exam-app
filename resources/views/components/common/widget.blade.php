@props(['class' => ''])

<div {{ $attributes->merge(['class' => $class]) }}>
    {{ $title ?? '' }}

    @if (isset($title))
        <hr class='border-t-2 border-dashed'>
    @endif
    {{ $slot }}
</div>
