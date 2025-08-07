@php
    $links = [
        'About Us' => [
            ['label' => 'Our Story', 'href' => '#'],
            ['label' => 'Careers', 'href' => '#'],
            ['label' => 'Corporate', 'href' => '#'],
            ['label' => 'Investors', 'href' => '#'],
            ['label' => 'Blog', 'href' => '#'],
        ],
        'Legal' => [
            ['label' => 'Privacy Policy', 'href' => '?privacy-policy=true'],
            ['label' => 'Terms of Service', 'href' => '?terms-of-service=true'],
            ['label' => 'Cookie Policy', 'href' => '?cookie-policy=true'],
            ['label' => 'Refund Policy', 'href' => '?refund-policy=true'],
        ],
        'Contact' => [
            ['label' => $site_setting->address ?? 'No address available'],
            ['label' => 'Mon-Fri: 9AM-5PM, Sat: 10AM-2PM'], // You can make this dynamic later too
            ['label' => ''],
            ['label' => $site_setting->email ?? 'No email set', 'href' => 'mailto:' . ($site_setting->email ?? '')],
            [
                'label' => $site_setting->phone ?? 'No phone set',
                'href' => 'tel:' . preg_replace('/\D/', '', $site_setting->phone ?? ''),
            ],
        ],
    ];

    $socials = [];

    if ($site_setting->facebook_url) {
        $socials['Facebook'] = $site_setting->facebook_url;
    }
    if ($site_setting->twitter_url) {
        $socials['Twitter'] = $site_setting->twitter_url;
    }
    if ($site_setting->linkedin_url) {
        $socials['LinkedIn'] = $site_setting->linkedin_url;
    }
    if ($site_setting->instagram_url) {
        $socials['Instagram'] = $site_setting->instagram_url;
    }
    if ($site_setting->youtube_url) {
        $socials['YouTube'] = $site_setting->youtube_url;
    }

    $payments = ['Visa', 'Mastercard', 'American Express', 'PayPal', 'Apple Pay', 'Google Pay', 'Bitcoin', 'Stripe'];
    $languages = ['en' => 'English', 'es' => 'Español', 'fr' => 'Français', 'de' => 'Deutsch', 'zh' => '中文'];

    $payments = ['Visa', 'Mastercard', 'American Express', 'PayPal', 'Apple Pay', 'Google Pay', 'Bitcoin', 'Stripe'];
    $languages = ['en' => 'English', 'es' => 'Español', 'fr' => 'Français', 'de' => 'Deutsch', 'zh' => '中文'];
@endphp

<footer class="py-8 sm:py-10 md:py-12 xl:py-16 bg-dark text-white">
    <div class="container pt-8 sm:pt-10 md:pt-12 xl:pt-16">
        <div class="pb-5 grid grid-cols-1 md:grid-cols-3 xl:grid-cols-4 gap-5">
            {{-- Brand --}}
            <div class="space-y-3.5">
                <x-common.application-logo class="w-auto h-20 text-primary" />
                <div class="max-w-60 flex flex-wrap items-center gap-2.5">
                    @foreach ($socials as $social => $url)
                        <a href="{{ $url }}" title="Follow us on {{ $social }}"
                            class="text-xs opacity-75 hover:text-primary">
                            {{ $social }}
                        </a>
                    @endforeach

                </div>
            </div>

            {{-- Links --}}
            @foreach ($links as $title => $items)
                <div class="space-y-3.5">
                    <h3 class="h4 font-playfair">{{ $title }}</h3>
                    <ul class="space-y-2 text-sm">
                        @foreach ($items as $item)
                            <li>
                                @if (isset($item['href']))
                                    <a href="{{ $item['href'] }}"
                                        class="opacity-75 hover:text-primary hover:underline">{{ $item['label'] }}</a>
                                @else
                                    <span class="opacity-75">{{ $item['label'] }}</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>

        {{-- Payment & App Download --}}
        <div
            class="border-y-0.25 border-carbon py-5 my-5 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-5">
            <div class="space-y-3.5">
                <h4 class="h6 font-playfair">We Accept</h4>
                <div class="flex flex-wrap gap-2.5">
                    @foreach ($payments as $payment)
                        <div class="bg-light text-black px-3.5 py-0.5 rounded-xs text-xs">{{ $payment }}</div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Copyright & Language --}}
        <p class="text-sm text-center opacity-75">© {{ now()->year }}
            {{ $site_setting->site_name ?? 'Company Name' }}.
            All rights reserved.</p>
    </div>
</footer>
