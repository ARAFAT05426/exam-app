@props([
    'alt' => 'Application Logo',
    'class' => 'h-10 w-auto',
    'href' => null,
])

@php
    $content =
        $site_setting && $site_setting->logo_path
            ? '<img src="' .
                Storage::url($site_setting->logo_path) .
                '" alt="' .
                e($alt) .
                '" class="' .
                e($class) .
                '">'
            : '<span class="text-xl font-bold">' . e($site_setting?->site_name ?? 'My Application') . '</span>';
@endphp

{!! $href ? '<a href="' . e($href) . '">' . $content . '</a>' : $content !!}
