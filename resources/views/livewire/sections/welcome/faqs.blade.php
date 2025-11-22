<?php

use Livewire\Volt\Component;
use App\Models\Faq;

new class extends Component {
    public array $faqs = [];

    public function mount(): void
    {
        // Fetch only 10 active FAQs ordered by sort_order
        $this->faqs = Faq::active()->ordered()->take(10)->get()->toArray();
    }
};
?>

<section class="relative py-8 sm:py-10 md:py-12 xl:py-16">
    <div class="container grid grid-cols-1 md:grid-cols-2 gap-5 md:gap-8 items-start">
        <div class="space-y-2.5 md:space-y-3.5 lg:space-y-5 md:sticky md:top-36">
            <h2 class="h3  font-semibold">
                Got <span class="text-primary">Questions</span>? We Have Got Answers
            </h2>
            <p class="des text-base md:text-lg leading-relaxed">
                Have questions about our painting services? Browse through our frequently asked questions to find quick
                answers about our process, pricing, timelines, and quality guarantees. We're here to make your painting
                project seamless and stress-free.
            </p>

            <a href="{{ route('faqs') }}"
                class="mt-3.5 md:mt-5 inline-block font-semibold btn-secondary px-5 md:px-8 py-2.5 hover:shadow-lg">
                View All FAQs
            </a>
        </div>


        @if (empty($faqs))
            <div class="text-center py-12">
                <p class="des italic">No FAQs available at the moment.</p>
            </div>
        @else
            <div class="space-y-3.5">
                @foreach ($faqs as $faq)
                    <x-common.accordion :title="$faq['question']" :is-open="false">
                        {!! nl2br(e($faq['answer'])) !!}
                    </x-common.accordion>
                @endforeach
            </div>
        @endif
    </div>
</section>
