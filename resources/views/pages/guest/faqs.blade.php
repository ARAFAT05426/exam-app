<x-guest-layout>
    <x-breadcrumb :title="'FAQs'" :items="[['label' => 'Home', 'url' => route('home')], ['label' => 'FAQs']]" />

    <section class="py-8 sm:py-10 md:py-12 xl:py-16">
        <div class="container">

            <section class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="space-y-3.5">
                    <x-accordion title="What is your return policy?" :is-open="false">
                        <p>We offer a 14-day return policy on all unused items. Make sure the product is in its original
                            packaging and include the receipt.</p>
                    </x-accordion>

                    <x-accordion title="How long does shipping take?" :is-open="false">
                        <p>Shipping usually takes 3-5 business days for domestic orders. International delivery may take
                            up
                            to
                            10-15 business days.</p>
                    </x-accordion>

                    <x-accordion title="Can I cancel my order?" :is-open="false">
                        <p>Yes, you can cancel your order within 24 hours of placing it. After that, it might already be
                            processed or shipped.</p>
                    </x-accordion>
                </div>

                <div class="space-y-3.5">
                    <x-accordion title="Do you offer customer support?" :is-open="false">
                        <p>Absolutely! You can reach us via email at support@example.com or use the live chat available
                            on
                            our
                            website from 9am–6pm (Mon–Fri).</p>
                    </x-accordion>

                    <x-accordion title="Are there any hidden charges?" :is-open="false">
                        <p>No hidden charges at all. All prices are final and inclusive of VAT. What you see is what you
                            pay.
                        </p>
                    </x-accordion>
                </div>

            </section>

        </div>
    </section>
</x-guest-layout>
