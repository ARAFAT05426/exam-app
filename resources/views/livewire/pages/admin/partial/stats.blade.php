<?php
use Livewire\Volt\Component;

new class extends Component {
    public array $stats = [];
    public array $primaryStats = [];
    public array $secondaryStats = [];

    public function mount(array $stats)
    {
        $this->stats = $stats;
        $this->primaryStats = array_filter($stats, fn($stat) => $stat['type'] === 'primary');
        $this->secondaryStats = array_filter($stats, fn($stat) => $stat['type'] === 'secondary');
    }

    public function getTrendClass($growth): string
    {
        if ($growth > 0) {
            return 'text-green-600';
        }
        if ($growth < 0) {
            return 'text-red-600';
        }
        return 'text-gray-500';
    }

    public function getTrendIcon($growth): string
    {
        if ($growth > 0) {
            return '↗';
        }
        if ($growth < 0) {
            return '↘';
        }
        return '→';
    }
};
?>

<div class="space-y-3.5">
    {{-- Primary Stats - 4 column grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach ($primaryStats as $key => $stat)
            <div class="bg-light p-5 md:p-8 border-0.25 rounded-xs hover:shadow-sm transition-all">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <p class="h8">{{ $stat['label'] }}</p>
                        <p class="mt-1 h6 font-playfair">
                            @if (isset($stat['prefix']))
                                {{ $stat['prefix'] }} {{ number_format($stat['total'], 0) }}
                            @else
                                {{ number_format($stat['total']) }}
                            @endif

                            @if ($key === 'products' && isset($stat['in_stock']))
                                <span class="block des">
                                    {{ number_format($stat['in_stock']) }} in stock
                                </span>
                            @endif
                        </p>

                        @if (isset($stat['growth']))
                            <p class="text-xs mt-0.5 {{ $this->getTrendClass($stat['growth']) }}">
                                <span class="inline-flex items-center">
                                    {{ $this->getTrendIcon($stat['growth']) }}
                                    <span class="ml-1">{{ abs($stat['growth']) }}% vs last month</span>
                                </span>
                            </p>
                        @endif
                    </div>

                    <div class="ml-2.5 p-3.5 bg-{{ $stat['color'] }}-100 rounded-xs">
                        @if ($stat['icon'] === 'users')
                            <svg class="size-10 text-{{ $stat['color'] }}-600" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                            </svg>
                        @elseif($stat['icon'] === 'currency')
                            <svg class="size-10 text-{{ $stat['color'] }}-600" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                            </svg>
                        @elseif($stat['icon'] === 'shopping-bag')
                            <svg class="size-10 text-{{ $stat['color'] }}-600" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        @elseif($stat['icon'] === 'package')
                            <svg class="size-10 text-{{ $stat['color'] }}-600" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10" />
                            </svg>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Secondary Stats - 3 column grid --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @foreach ($secondaryStats as $key => $stat)
            <div class="bg-light p-5 md:p-8 rounded-xs border-0.25 hover:shadow-sm transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="h6">{{ $stat['label'] }}</p>
                        <p class="h8 font-playfair">{{ number_format($stat['total']) }}</p>
                        <p class="des">{{ $stat['description'] }}</p>
                    </div>
                    <div class="p-3.5 bg-{{ $stat['color'] }}-100 rounded-xs">
                        @if ($stat['icon'] === 'clock')
                            <svg class="size-10 text-{{ $stat['color'] }}-600" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        @elseif($stat['icon'] === 'tag')
                            <svg class="size-10 text-{{ $stat['color'] }}-600" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                        @else
                            <svg class="size-10 text-{{ $stat['color'] }}-600" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
