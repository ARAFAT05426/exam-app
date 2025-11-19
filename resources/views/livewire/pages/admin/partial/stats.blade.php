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

    public function getIcon(string $iconName): string
    {
        return match ($iconName) {
            'users' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>',
            'currency' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>',
            'shopping-bag' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>',
            'package' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>',
            'clock' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>',
            'tag' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>',
            default => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>',
        };
    }
};
?>

<div class="space-y-3.5">
    {{-- Primary Stats - 4 column grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach ($primaryStats as $key => $stat)
            <div class="bg-bg-primary p-5 md:p-8 border-0.25 rounded-xs hover:shadow-sm transition-all">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <p class="h8">{{ $stat['label'] }}</p>
                        <p class="mt-1 h6 font-montserrat">
                            @if (isset($stat['prefix']))
                                {{ $stat['prefix'] }} {{ number_format($stat['total'], 0) }}
                            @else
                                {{ number_format($stat['total']) }}
                            @endif

                            @if ($key === 'products' && isset($stat['in_stock']))
                                <span class="block ">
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
                        <svg class="size-10 text-{{ $stat['color'] }}-600" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            {!! $this->getIcon($stat['icon']) !!}
                        </svg>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Secondary Stats - 3 column grid --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @foreach ($secondaryStats as $key => $stat)
            <div class="bg-bg-primary p-5 md:p-8 rounded-xs border-0.25 hover:shadow-sm transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="h6">{{ $stat['label'] }}</p>
                        <p class="h8 font-montserrat">{{ number_format($stat['total']) }}</p>
                        <p class="">{{ $stat['description'] }}</p>
                    </div>
                    <div class="p-3.5 bg-{{ $stat['color'] }}-100 rounded-xs">
                        <svg class="size-10 text-{{ $stat['color'] }}-600" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            {!! $this->getIcon($stat['icon']) !!}
                        </svg>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
