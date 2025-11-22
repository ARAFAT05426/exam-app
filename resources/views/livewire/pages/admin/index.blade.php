<?php

use Livewire\Volt\Component;
use App\Models\Review;
use App\Models\Banner;
use App\Models\Page;
use App\Models\Faq;

new class extends Component {
    public array $stats = [];

    public function mount(): void
    {
        $this->stats = [
            'pages' => Page::count(),
            'banners' => Banner::count(),
            'faqs' => Faq::count(),
            'reviews_total' => Review::count(),
            'reviews_pending' => Review::where('status', 'pending')->count(),
        ];
    }
};
?>

<section class="h-full space-y-1.5 md:space-y-2.5 lg:space-y-3.5">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <x-cards.stat-card title="Total Pages" :value="$stats['pages']"
            icon='<i class="fa-solid fa-file-lines h3 text-white"></i>' iconClass="bg-blue-500"
            description="Static and dynamic pages" />

        <x-cards.stat-card title="Banners" :value="$stats['banners']" icon='<i class="fa-solid fa-image h3 text-white"></i>'
            iconClass="bg-indigo-500" description="Active promotional banners" />

        <x-cards.stat-card title="FAQs" :value="$stats['faqs']"
            icon='<i class="fa-solid fa-circle-question h3 text-white"></i>' iconClass="bg-green-500"
            description="Frequently asked questions" />

        <x-cards.stat-card title="Reviews" :value="$stats['reviews_total']" icon='<i class="fa-solid fa-star h3 text-white"></i>'
            iconClass="bg-yellow-500" trend='<span class="des">Pending: {{ $stats['reviews_pending'] }}</span>'
            description="Customer feedback" />
    </div>

    <x-icons.empty class="col-span-full size-full border-0.25" />
</section>

@once
    @push('styles')
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
            integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
            crossorigin="anonymous" referrerpolicy="no-referrer" />
    @endpush
@endonce
