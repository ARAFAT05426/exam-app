@php
    $btnBase =
        'relative inline-flex items-center px-3 py-1 text-sm font-medium leading-5 rounded-xs transition ease-in-out duration-300';
    $btnLight = 'hover:bg-primary hover:text-white ';
    $btnDisabled = 'cursor-default text-gray-400';
    $btnPrimary = 'bg-primary text-white';

    $left =
        '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>';
    $right =
        '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" /></svg>';
@endphp

@if ($paginator->hasPages())
    <nav class="flex items-center justify-center md:justify-between" role="navigation"
        aria-label="{{ __('Pagination Navigation') }}">
        <div class="flex-1 flex flex-col md:flex-row items-center md:justify-between gap-2.5">

            {{-- Pagination summary --}}
            <div>
                <p class="text-sm">
                    {!! __('Showing') !!}
                    @if ($paginator->firstItem())
                        <span class="font-medium">{{ $paginator->firstItem() }}</span>
                        {!! __('to') !!}
                        <span class="font-medium">{{ $paginator->lastItem() }}</span>
                    @else
                        {{ $paginator->count() }}
                    @endif
                    {!! __('of') !!}
                    <span class="font-medium">{{ $paginator->total() }}</span>
                    {!! __('results') !!}
                </p>
            </div>

            {{-- Pagination controls --}}
            <div>
                <span class="relative z-0 inline-flex rounded-xs rtl:flex-row-reverse gap-0.5">

                    {{-- Previous --}}
                    @if ($paginator->onFirstPage())
                        <span
                            class="{{ implode(' ', [$btnBase, $btnDisabled, 'rounded-l-sm']) }}">{!! $left !!}</span>
                    @else
                        <button wire:click="previousPage" wire:loading.attr="disabled"
                            class="{{ implode(' ', [$btnBase, $btnLight, 'rounded-l-sm']) }}" rel="prev"
                            aria-label="Previous Page">
                            {!! $left !!}
                        </button>
                    @endif

                    {{-- Page Numbers --}}
                    @foreach ($elements as $element)
                        @if (is_string($element))
                            <span class="{{ implode(' ', [$btnBase, $btnDisabled]) }}">{{ $element }}</span>
                        @elseif (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span
                                        class="{{ implode(' ', [$btnBase, $btnPrimary]) }}">{{ $page }}</span>
                                @else
                                    <button wire:click="gotoPage({{ $page }})" wire:loading.attr="disabled"
                                        class="{{ implode(' ', [$btnBase, $btnLight]) }}"
                                        aria-label="Go to page {{ $page }}">
                                        {{ $page }}
                                    </button>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Next --}}
                    @if ($paginator->hasMorePages())
                        <button wire:click="nextPage" wire:loading.attr="disabled"
                            class="{{ implode(' ', [$btnBase, $btnLight, 'rounded-r-sm']) }}" rel="next"
                            aria-label="Next Page">
                            {!! $right !!}
                        </button>
                    @else
                        <span
                            class="{{ implode(' ', [$btnBase, $btnDisabled, 'rounded-r-sm']) }}">{!! $right !!}</span>
                    @endif

                </span>
            </div>
        </div>
    </nav>
@endif
