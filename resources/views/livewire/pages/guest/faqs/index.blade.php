<?php

use Livewire\Volt\Component;
use App\Models\Faq;

new class extends Component {
    public array $faqs = [];

    public function mount(): void
    {
        // Fetch all active FAQs ordered by sort_order
        $this->faqs = Faq::where('status', 'active')->orderBy('sort_order', 'asc')->get()->toArray();
    }
};
?>

<section class="py-8 sm:py-10 md:py-12 xl:py-16">
    <div class="container">
        @if (empty($faqs))
            <div class="text-center py-12">
                <p class="des italic">No FAQs available at the moment.</p>
            </div>
        @else
            <section class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @foreach (array_chunk($faqs, ceil(count($faqs) / 2)) as $faqColumn)
                    <div class="space-y-3.5">
                        @foreach ($faqColumn as $faq)
                            <x-common.accordion :title="$faq['question']" :is-open="false">
                                {!! nl2br(e($faq['answer'])) !!}
                            </x-common.accordion>
                        @endforeach
                    </div>
                @endforeach
            </section>
        @endif
    </div>
</section>
