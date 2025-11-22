<?php

use App\Models\SiteSetting;
use Livewire\Volt\Component;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

new class extends Component {
    public SiteSetting $siteSetting;

    // ===== BASIC SITE INFORMATION =====
    public string $site_name = '';
    public ?string $site_title = null;
    public ?string $description = null;

    // ===== CONTACT INFORMATION =====
    public string $email = '';
    public ?string $support_email = null;
    public string $phone = '';
    public ?string $customer_care_phone = null;
    public ?string $hotline_number = null;
    public ?string $whatsapp_number = null;
    public ?string $toll_free_number = null;
    public ?string $fax_number = null;
    public string $address = '';

    // ===== MEDIA ASSETS =====
    public ?string $logo_path = null;
    public ?string $favicon_path = null;
    public ?string $watermark_path = null;
    public ?string $placeholder_image_path = null;

    // ===== SOCIAL MEDIA LINKS =====
    public ?string $facebook_url = null;
    public ?string $twitter_url = null;
    public ?string $instagram_url = null;
    public ?string $youtube_url = null;
    public ?string $linkedin_url = null;
    public ?string $pinterest_url = null;
    public ?string $tiktok_url = null;
    public ?string $snapchat_url = null;
    public ?string $reddit_url = null;
    public ?string $discord_url = null;
    public ?string $github_url = null;
    public ?string $medium_url = null;
    public ?string $quora_url = null;

    // ===== MAP & LOCATION SERVICES =====
    public ?string $google_maps_embed_url = null;

    // ===== BUSINESS INFORMATION =====
    public ?string $working_hours = null;
    public string $currency = 'USD';
    public string $currency_symbol = '$';
    public int $pagination_limit = 20;

    // ===== SEO & ANALYTICS =====
    public ?string $custom_head_scripts = null;
    public ?string $custom_body_scripts = null;
    public ?string $custom_footer_scripts = null;
    public ?string $schema_markup = null;
    public ?string $robots_txt_content = null;

    // ===== BRAND COLORS (RGB format for Tailwind CSS) =====
    public string $primary = '99 102 241'; // Indigo-500
    public string $primary_dark = '67 56 202'; // Indigo-700
    public string $primary_hover = '67 56 202'; // Indigo-700
    public string $primary_hover_dark = '67 56 202'; // Indigo-700
    public string $secondary = '236 72 153'; // Pink-500
    public string $secondary_dark = '190 24 93'; // Pink-700
    public string $secondary_hover = '67 56 202'; // Indigo-700
    public string $secondary_hover_dark = '67 56 202'; // Indigo-700
    public string $accent = '14 165 233'; // Sky-500
    public string $accent_dark = '3 105 161'; // Sky-700

    // ===== BACKGROUND COLORS =====
    public string $bg_primary = '255 255 255'; // White
    public string $bg_secondary = '249 250 251'; // Gray-50
    public string $bg_primary_dark = '17 24 39'; // Gray-900
    public string $bg_secondary_dark = '31 41 55'; // Gray-800
    public string $bg_overlay = '0 0 0'; // Black for overlays
    public string $bg_card = '255 255 255'; // White
    public string $bg_card_dark = '31 41 55'; // Gray-800
    public string $bg_hover = '243 244 246'; // Gray-100
    public string $bg_hover_dark = '55 65 81'; // Gray-700

    // ===== TEXT COLORS =====
    public string $text_primary = '17 24 39'; // Gray-900
    public string $text_primary_hover = '17 24 39'; // Gray-900
    public string $text_primary_hover_dark = '17 24 39'; // Gray-900
    public string $text_secondary = '75 85 99'; // Gray-600
    public string $text_primary_dark = '243 244 246'; // Gray-100
    public string $text_secondary_dark = '209 213 219'; // Gray-300
    public string $text_disabled = '156 163 175'; // Gray-400

    // ===== BORDER COLORS =====
    public string $border_primary = '229 231 235'; // Gray-200
    public string $border_secondary = '243 244 246'; // Gray-100
    public string $border_primary_dark = '55 65 81'; // Gray-700
    public string $border_secondary_dark = '75 85 99'; // Gray-600

    // ===== SECURITY & PERFORMANCE =====
    public int $max_upload_size = 10240; // KB

    // ===== ADDITIONAL INFORMATION =====
    public ?string $footer_text = null;
    public ?string $custom_css = null;
    public ?string $custom_js = null;

    // ===== METADATA =====
    public string $version = '1.0.0';
    public ?string $admin_notes = null;

    public function mount(): void
    {
        $this->siteSetting = SiteSetting::firstOrFail();
        $this->fill($this->siteSetting->toArray());
    }

    protected function rules(): array
    {
        return [
            // Basic Site Information
            'site_name' => ['required', 'string', 'max:100'],
            'site_title' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string'],

            // Contact Information
            'email' => ['required', 'string', 'max:100'],
            'support_email' => ['nullable', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'customer_care_phone' => ['nullable', 'string', 'max:20'],
            'hotline_number' => ['nullable', 'string', 'max:20'],
            'whatsapp_number' => ['nullable', 'string', 'max:20'],
            'toll_free_number' => ['nullable', 'string', 'max:20'],
            'fax_number' => ['nullable', 'string', 'max:20'],
            'address' => ['required', 'string'],

            // Media Assets
            'logo_path' => ['nullable', 'string'],
            'favicon_path' => ['nullable', 'string'],
            'watermark_path' => ['nullable', 'string'],
            'placeholder_image_path' => ['nullable', 'string'],

            // Social Media Links
            'facebook_url' => ['nullable', 'url'],
            'twitter_url' => ['nullable', 'url'],
            'instagram_url' => ['nullable', 'url'],
            'youtube_url' => ['nullable', 'url'],
            'linkedin_url' => ['nullable', 'url'],
            'pinterest_url' => ['nullable', 'url'],
            'tiktok_url' => ['nullable', 'url'],
            'snapchat_url' => ['nullable', 'url'],
            'reddit_url' => ['nullable', 'url'],
            'discord_url' => ['nullable', 'url'],
            'github_url' => ['nullable', 'url'],
            'medium_url' => ['nullable', 'url'],
            'quora_url' => ['nullable', 'url'],

            // Map & Location Services
            'google_maps_embed_url' => ['nullable', 'string'],

            // Business Information
            'working_hours' => ['nullable', 'string'],
            'currency' => ['required', 'string', 'max:10'],
            'currency_symbol' => ['required', 'string', 'max:5'],
            'pagination_limit' => ['required', 'integer'],

            // SEO & Analytics
            'custom_head_scripts' => ['nullable', 'string'],
            'custom_body_scripts' => ['nullable', 'string'],
            'custom_footer_scripts' => ['nullable', 'string'],
            'schema_markup' => ['nullable', 'string'],
            'robots_txt_content' => ['nullable', 'string', 'max:2000'],

            // Brand Colors
            'primary' => ['required', 'string', 'max:20'],
            'primary_dark' => ['required', 'string', 'max:20'],
            'primary_hover' => ['required', 'string', 'max:20'],
            'primary_hover_dark' => ['required', 'string', 'max:20'],
            'secondary' => ['required', 'string', 'max:20'],
            'secondary_dark' => ['required', 'string', 'max:20'],
            'secondary_hover' => ['required', 'string', 'max:20'],
            'secondary_hover_dark' => ['required', 'string', 'max:20'],
            'accent' => ['required', 'string', 'max:20'],
            'accent_dark' => ['required', 'string', 'max:20'],

            // Background Colors
            'bg_primary' => ['required', 'string', 'max:20'],
            'bg_secondary' => ['required', 'string', 'max:20'],
            'bg_primary_dark' => ['required', 'string', 'max:20'],
            'bg_secondary_dark' => ['required', 'string', 'max:20'],
            'bg_overlay' => ['required', 'string', 'max:20'],
            'bg_card' => ['required', 'string', 'max:20'],
            'bg_card_dark' => ['required', 'string', 'max:20'],
            'bg_hover' => ['required', 'string', 'max:20'],
            'bg_hover_dark' => ['required', 'string', 'max:20'],

            // Text Colors
            'text_primary' => ['required', 'string', 'max:20'],
            'text_primary_hover' => ['required', 'string', 'max:20'],
            'text_primary_hover_dark' => ['required', 'string', 'max:20'],
            'text_secondary' => ['required', 'string', 'max:20'],
            'text_primary_dark' => ['required', 'string', 'max:20'],
            'text_secondary_dark' => ['required', 'string', 'max:20'],
            'text_disabled' => ['required', 'string', 'max:20'],

            // Border Colors
            'border_primary' => ['required', 'string', 'max:20'],
            'border_secondary' => ['required', 'string', 'max:20'],
            'border_primary_dark' => ['required', 'string', 'max:20'],
            'border_secondary_dark' => ['required', 'string', 'max:20'],

            // Security & Performance
            'max_upload_size' => ['required', 'integer'],

            // Additional Information
            'footer_text' => ['nullable', 'string'],
            'custom_css' => ['nullable', 'string'],
            'custom_js' => ['nullable', 'string'],

            // Metadata
            'version' => ['required', 'string', 'max:20'],
            'admin_notes' => ['nullable', 'string'],
        ];
    }

    public function update()
    {
        try {
            $validated = $this->validate();

            $this->siteSetting->update($validated);
            $this->refreshCache();

            session()->flash('success', 'Settings updated successfully!');
            return redirect()->route('settings.edit');
        } catch (ValidationException $e) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'message' => 'Please fix validation errors and try again.',
            ]);
            throw $e;
        } catch (\Exception $e) {
            Log::error('Site settings update failed', ['error' => $e->getMessage()]);
            session()->flash('error', 'An error occurred while updating settings.');
        }
    }

    private function refreshCache(): void
    {
        Cache::forget('site_settings');
        Cache::rememberForever('site_settings', fn() => $this->siteSetting->fresh());
    }
};
?>

<section>
    @foreach (['success', 'error'] as $msg)
        @if (session()->has($msg))
            <x-common.flash-message timeout="1500" :type="$msg" :message="session($msg)" />
        @endif
    @endforeach

    <form wire:submit.prevent="update">
        {{-- Basic Site Information --}}
        <x-common.widget class="bg-bg-primary pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 ">Basic Site Information</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.text-field name="site_name" label="Site Name" model="site_name" :required="true"
                    :error="$errors->first('site_name')" />

                <x-fields.text-field name="site_title" label="Site Title" model="site_title" :error="$errors->first('site_title')" />

                <x-fields.textarea-field class="md:col-span-2" name="description" label="Description"
                    model="description" rows="3" :error="$errors->first('description')" />
            </div>
        </x-common.widget>

        {{-- Contact Information --}}
        <x-common.widget class="bg-bg-primary pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 ">Contact Information</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.text-field name="email" label="Email" model="email" type="email" :required="true"
                    :error="$errors->first('email')" />

                <x-fields.text-field name="support_email" label="Support Email" model="support_email" type="email"
                    :error="$errors->first('support_email')" />

                <x-fields.text-field name="phone" label="Phone" model="phone" type="tel" :required="true"
                    :error="$errors->first('phone')" />

                <x-fields.text-field name="customer_care_phone" label="Customer Care Phone" model="customer_care_phone"
                    type="tel" :error="$errors->first('customer_care_phone')" />

                <x-fields.text-field name="hotline_number" label="Hotline Number" model="hotline_number" type="tel"
                    :error="$errors->first('hotline_number')" />

                <x-fields.text-field name="whatsapp_number" label="WhatsApp Number" model="whatsapp_number"
                    type="tel" :error="$errors->first('whatsapp_number')" />

                <x-fields.text-field name="toll_free_number" label="Toll Free Number" model="toll_free_number"
                    type="tel" :error="$errors->first('toll_free_number')" />

                <x-fields.text-field name="fax_number" label="Fax Number" model="fax_number" type="tel"
                    :error="$errors->first('fax_number')" />

                <x-fields.textarea-field class="md:col-span-2" name="address" label="Address" model="address"
                    :required="true" rows="2" :error="$errors->first('address')" />
            </div>
        </x-common.widget>

        {{-- Media Assets --}}
        <x-common.widget class="bg-bg-primary pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 ">Media Assets</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.media-picker name="logo_path" label="Site Logo" model="logo_path" accept="image/*"
                    :error="$errors->first('logo_path')" />

                <x-fields.media-picker name="favicon_path" label="Favicon" model="favicon_path" accept=".ico,.png,.svg"
                    :error="$errors->first('favicon_path')" />

                <x-fields.media-picker name="watermark_path" label="Watermark" model="watermark_path" accept="image/*"
                    :error="$errors->first('watermark_path')" />

                <x-fields.media-picker name="placeholder_image_path" label="Placeholder Image"
                    model="placeholder_image_path" accept="image/*" :error="$errors->first('placeholder_image_path')" />
            </div>
        </x-common.widget>

        {{-- Social Media Links --}}
        <x-common.widget class="bg-bg-primary pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 ">Social Media Links</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.text-field name="facebook_url" label="Facebook URL" model="facebook_url" type="url"
                    :error="$errors->first('facebook_url')" />

                <x-fields.text-field name="twitter_url" label="Twitter URL" model="twitter_url" type="url"
                    :error="$errors->first('twitter_url')" />

                <x-fields.text-field name="instagram_url" label="Instagram URL" model="instagram_url" type="url"
                    :error="$errors->first('instagram_url')" />

                <x-fields.text-field name="youtube_url" label="YouTube URL" model="youtube_url" type="url"
                    :error="$errors->first('youtube_url')" />

                <x-fields.text-field name="linkedin_url" label="LinkedIn URL" model="linkedin_url" type="url"
                    :error="$errors->first('linkedin_url')" />

                <x-fields.text-field name="pinterest_url" label="Pinterest URL" model="pinterest_url" type="url"
                    :error="$errors->first('pinterest_url')" />

                <x-fields.text-field name="tiktok_url" label="TikTok URL" model="tiktok_url" type="url"
                    :error="$errors->first('tiktok_url')" />

                <x-fields.text-field name="snapchat_url" label="Snapchat URL" model="snapchat_url" type="url"
                    :error="$errors->first('snapchat_url')" />

                <x-fields.text-field name="reddit_url" label="Reddit URL" model="reddit_url" type="url"
                    :error="$errors->first('reddit_url')" />

                <x-fields.text-field name="discord_url" label="Discord URL" model="discord_url" type="url"
                    :error="$errors->first('discord_url')" />

                <x-fields.text-field name="github_url" label="GitHub URL" model="github_url" type="url"
                    :error="$errors->first('github_url')" />

                <x-fields.text-field name="medium_url" label="Medium URL" model="medium_url" type="url"
                    :error="$errors->first('medium_url')" />

                <x-fields.text-field name="quora_url" label="Quora URL" model="quora_url" type="url"
                    :error="$errors->first('quora_url')" />
            </div>
        </x-common.widget>

        {{-- Map & Location Services --}}
        <x-common.widget class="bg-bg-primary pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 ">Map & Location Services</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 gap-3.5">
                <x-fields.textarea-field name="google_maps_embed_url" label="Google Maps Embed URL"
                    model="google_maps_embed_url" rows="3"
                    placeholder="Paste the iframe embed URL from Google Maps" :error="$errors->first('google_maps_embed_url')" />
            </div>
        </x-common.widget>

        {{-- Business Information --}}
        <x-common.widget class="bg-bg-primary pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 ">Business Information</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.text-field name="currency_symbol" label="Currency Symbol" model="currency_symbol"
                    :required="true" :error="$errors->first('currency_symbol')" />

                <x-fields.text-field name="currency" label="Currency" model="currency" :required="true"
                    :error="$errors->first('currency')" />

                <x-fields.textarea-field class="md:col-span-2" name="working_hours" label="Working Hours"
                    model="working_hours" rows="4"
                    placeholder="e.g., Monday-Friday: 9AM-5PM, Saturday: 10AM-2PM, Sunday: Closed"
                    :error="$errors->first('working_hours')" />
            </div>
        </x-common.widget>

        {{-- Brand Colors --}}
        <x-common.widget class="bg-bg-primary pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 ">Brand Colors</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3.5">
                <x-fields.color-field name="primary" label="Primary" model="primary" :required="true"
                    :error="$errors->first('primary')" />

                <x-fields.color-field name="primary_dark" label="Primary Dark" model="primary_dark"
                    :required="true" :error="$errors->first('primary_dark')" />

                <x-fields.color-field name="primary_hover" label="Primary Hover" model="primary_hover"
                    :required="true" :error="$errors->first('primary_hover')" />

                {{-- <x-fields.color-field name="primary_hover_dark" label="Primary Hover Dark" model="primary_hover_dark"
                    :required="true" :error="$errors->first('primary_hover_dark')" /> --}}

                <x-fields.color-field name="secondary" label="Secondary" model="secondary" :required="true"
                    :error="$errors->first('secondary')" />

                {{-- <x-fields.color-field name="secondary_dark" label="Secondary Dark" model="secondary_dark"
                    :required="true" :error="$errors->first('secondary_dark')" /> --}}

                <x-fields.color-field name="secondary_hover" label="Secondary Hover" model="secondary_hover"
                    :required="true" :error="$errors->first('secondary_hover')" />

                {{-- <x-fields.color-field name="secondary_hover_dark" label="Secondary Hover Dark"
                    model="secondary_hover_dark" :required="true" :error="$errors->first('secondary_hover_dark')" /> --}}

                <x-fields.color-field name="accent" label="Accent" model="accent" :required="true"
                    :error="$errors->first('accent')" />

                {{-- <x-fields.color-field name="accent_dark" label="Accent Dark" model="accent_dark" :required="true"
                    :error="$errors->first('accent_dark')" /> --}}
            </div>
        </x-common.widget>

        {{-- Background Colors --}}
        <x-common.widget class="bg-bg-primary pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 ">Background Colors</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3.5">
                <x-fields.color-field name="bg_primary" label="Primary" model="bg_primary" :required="true"
                    :error="$errors->first('bg_primary')" />

                <x-fields.color-field name="bg_secondary" label="Secondary" model="bg_secondary" :required="true"
                    :error="$errors->first('bg_secondary')" />

                <x-fields.color-field name="bg_primary_dark" label="Primary Dark" model="bg_primary_dark"
                    :required="true" :error="$errors->first('bg_primary_dark')" />

                {{-- <x-fields.color-field name="bg_secondary_dark" label="Secondary Dark" model="bg_secondary_dark"
                    :required="true" :error="$errors->first('bg_secondary_dark')" /> --}}

                <x-fields.color-field name="bg_overlay" label="Overlay" model="bg_overlay" :required="true"
                    :error="$errors->first('bg_overlay')" />

                <x-fields.color-field name="bg_card" label="Card" model="bg_card" :required="true"
                    :error="$errors->first('bg_card')" />

                {{-- <x-fields.color-field name="bg_card_dark" label="Card Dark" model="bg_card_dark" :required="true"
                    :error="$errors->first('bg_card_dark')" /> --}}

                <x-fields.color-field name="bg_hover" label="Hover" model="bg_hover" :required="true"
                    :error="$errors->first('bg_hover')" />
                {{--
                <x-fields.color-field name="bg_hover_dark" label="Hover Dark" model="bg_hover_dark"
                    :required="true" :error="$errors->first('bg_hover_dark')" /> --}}
            </div>
        </x-common.widget>

        {{-- Text Colors --}}
        <x-common.widget class="bg-bg-primary pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 ">Text Colors</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3.5">
                <x-fields.color-field name="text_primary" label="Primary" model="text_primary" :required="true"
                    :error="$errors->first('text_primary')" />

                <x-fields.color-field name="text_primary_hover" label="Primary Hover" model="text_primary_hover"
                    :required="true" :error="$errors->first('text_primary_hover')" />

                {{-- <x-fields.color-field name="text_primary_hover_dark" label="Primary Hover Dark"
                    model="text_primary_hover_dark" :required="true" :error="$errors->first('text_primary_hover_dark')" /> --}}

                <x-fields.color-field name="text_secondary" label="Secondary" model="text_secondary"
                    :required="true" :error="$errors->first('text_secondary')" />

                {{-- <x-fields.color-field name="text_primary_dark" label="Primary Dark" model="text_primary_dark"
                    :required="true" :error="$errors->first('text_primary_dark')" /> --}}

                {{-- <x-fields.color-field name="text_secondary_dark" label="Secondary Dark" model="text_secondary_dark"
                    :required="true" :error="$errors->first('text_secondary_dark')" /> --}}

                <x-fields.color-field name="text_disabled" label="Disabled" model="text_disabled" :required="true"
                    :error="$errors->first('text_disabled')" />
            </div>
        </x-common.widget>

        {{-- Border Colors --}}
        <x-common.widget class="bg-bg-primary pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 ">Border Colors</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3.5">
                <x-fields.color-field name="border_primary" label="Primary" model="border_primary" :required="true"
                    :error="$errors->first('border_primary')" />

                <x-fields.color-field name="border_secondary" label="Secondary" model="border_secondary"
                    :required="true" :error="$errors->first('border_secondary')" />

                {{-- <x-fields.color-field name="border_primary_dark" label="Primary Dark" model="border_primary_dark"
                    :required="true" :error="$errors->first('border_primary_dark')" />

                <x-fields.color-field name="border_secondary_dark" label="Secondary Dark"
                    model="border_secondary_dark" :required="true" :error="$errors->first('border_secondary_dark')" /> --}}
            </div>
        </x-common.widget>

        {{-- SEO & Analytics --}}
        <x-common.widget class="bg-bg-primary pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 ">SEO & Analytics</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 gap-3.5">
                <x-fields.textarea-field name="custom_head_scripts"
                    label="Custom Head Scripts (These scripts will be inserted before closing </head> tag.)"
                    model="custom_head_scripts" rows="4" placeholder="Custom scripts before </head>"
                    :error="$errors->first('custom_head_scripts')" />

                <x-fields.textarea-field name="custom_body_scripts"
                    label="Custom Body Scripts (These scripts will be inserted before closing </body> tag.)"
                    model="custom_body_scripts" rows="4" placeholder="Custom scripts before </body>"
                    :error="$errors->first('custom_body_scripts')" />

                <x-fields.textarea-field name="custom_footer_scripts"
                    label="Custom Footer Scripts (These scripts will be inserted before closing </body> tag.)"
                    model="custom_footer_scripts" rows="4" placeholder="Custom footer scripts before </body>"
                    :error="$errors->first('custom_footer_scripts')" />

                <x-fields.textarea-field name="schema_markup" label="Schema Markup (JSON-LD structured data)"
                    model="schema_markup" rows="6" placeholder="JSON-LD structured data" :error="$errors->first('schema_markup')" />

                <x-fields.textarea-field name="robots_txt_content" label="Robots.txt Content"
                    model="robots_txt_content" rows="6" placeholder="Content for robots.txt file"
                    :error="$errors->first('robots_txt_content')" />
            </div>
        </x-common.widget>

        {{-- System Configuration --}}
        <x-common.widget class="bg-bg-primary pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 ">System Configuration</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.text-field name="max_upload_size" label="Max Upload Size (KB)" model="max_upload_size"
                    type="number" :required="true" :error="$errors->first('max_upload_size')" />

                <x-fields.text-field name="pagination_limit" label="Pagination Limit" model="pagination_limit"
                    type="number" :required="true" :error="$errors->first('pagination_limit')" />
            </div>
        </x-common.widget>

        {{-- Additional Information --}}
        <x-common.widget class="bg-bg-primary pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 ">Additional Information</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 gap-3.5">
                <x-fields.textarea-field name="footer_text" label="Footer Text" model="footer_text" rows="3"
                    :error="$errors->first('footer_text')" />

                <x-fields.textarea-field name="custom_css" label="Custom CSS" model="custom_css" rows="6"
                    placeholder="Custom CSS styles" :error="$errors->first('custom_css')" />

                <x-fields.textarea-field name="custom_js" label="Custom JavaScript" model="custom_js" rows="6"
                    placeholder="Custom JavaScript code" :error="$errors->first('custom_js')" />

                <x-fields.textarea-field name="admin_notes" label="Admin Notes" model="admin_notes" rows="3"
                    :error="$errors->first('admin_notes')" />
            </div>
        </x-common.widget>

        {{-- Submit --}}
        <button type="submit" class="w-full btn-primary px-5 py-2.5 md:py-3.5">
            Update Settings
        </button>
    </form>
</section>
