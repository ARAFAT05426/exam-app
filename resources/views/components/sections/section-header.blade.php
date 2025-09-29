@props(['title', 'actionItem' => null, 'class' => '', 'titleClass' => ''])

<header class="flex items-center justify-between gap-1.5 {{ $class }}" aria-label="Section: {{ $title }}">
    <div class="space-y-1.5">
        <h2 class="{{ $titleClass ?: 'h4 font-montserrat capitalize' }}">
            {{ $title }}
        </h2>
    </div>

    @if ($actionItem)
        <div>
            {!! $actionItem !!}
        </div>
    @endif
</header>
