<?php

use Livewire\Volt\Component;

new class extends Component {
    //
}; ?>

<section class="py-8 sm:py-10 md:py-12 xl:py-16">
    <div class="container grid grid-cols-1 gap-5 xl:grid-cols-3 text-white">

        <!-- Left Promo Banner -->
        <div class="relative overflow-hidden rounded-xs group h-64 sm:h-80 xl:h-auto">
            <img src="https://html.narzotech.com/freshmat/images/special_pro_banner_img_2.jpg" alt="Special Product"
                class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105" />
            <div class="absolute inset-0 bg-black/30 flex flex-col gap-3.5 p-5 sm:p-10 xl:p-14">
                <h5 class="text-sm sm:text-base font-semibold">Up to 20% off all Products</h5>
                <h3 class="text-xl sm:text-2xl xl:text-3xl font-playfair font-bold leading-tight">Everyday Fresh &amp;
                    Clean
                    With Our Products</h3>
                <p class="text-sm sm:text-base">Don’t miss avail the saving opportunity.</p>
                <a href="shop_details.html" class="w-fit btn btn-primary px-5 py-2.5 mt-2">
                    Shop Now <i class="fas fa-long-arrow-right"></i>
                </a>
            </div>
        </div>

        <!-- Right Banners -->
        <div class="lg:col-span-2 grid grid-cols-1 gap-5">

            <!-- Top Banner -->
            <div class="relative overflow-hidden rounded-xs group h-64 md:h-72 xl:h-96">
                <img src="https://html.narzotech.com/freshmat/images/banner_bg_5.jpg" alt="Organic Food Collection"
                    class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105" />
                <div class="absolute inset-0 bg-black/20 flex flex-col justify-center gap-2.5 px-5 sm:px-10 py-5">
                    <h4 class="text-sm sm:text-base font-semibold">Up To 50% Off</h4>
                    <h2 class="text-xl sm:text-2xl lg:text-3xl font-playfair font-bold leading-tight">Organic Food
                        Collection</h2>
                    <p class="text-sm sm:text-base">Don’t miss avail the saving opportunity</p>
                    <a href="shop_details.html" class="w-fit btn btn-primary px-5 py-2.5 mt-2">
                        Shop Now <i class="fas fa-long-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- Bottom Banner -->
            <div class="relative overflow-hidden rounded-xs group h-64 md:h-72 xl:h-96">
                <img src="https://html.narzotech.com/freshmat/images/banner_bg_6.jpg" alt="Best For Your Family"
                    class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105" />
                <div class="absolute inset-0 bg-black/20 flex flex-col justify-center gap-2.5 px-5 sm:px-10 py-5">
                    <h4 class="text-sm sm:text-base font-semibold">Organic Food</h4>
                    <h2 class="text-xl sm:text-2xl xl:text-3xl font-playfair font-bold leading-tight">Best For Your
                        Family
                    </h2>
                    <p class="text-sm sm:text-base">Limited Time Offer</p>
                    <a href="shop_details.html" class="w-fit btn btn-primary px-5 py-2.5 mt-2">
                        Shop Now <i class="fas fa-long-arrow-right"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>
