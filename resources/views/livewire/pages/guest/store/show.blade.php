<section class="py-8 sm:py-10 md:py-12 xl:py-16">
    <div class="container space-y-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 md:gap-10 lg:gap-12">
            <livewire:pages.guest.store.partial.gallery :product="$product" />
            <livewire:pages.guest.store.partial.info :product="$product" />
        </div>
        <livewire:pages.guest.store.partial.details :product="$product" />
    </div>
</section>
