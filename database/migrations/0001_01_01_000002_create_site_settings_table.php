<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();

            // ===== BASIC SITE INFORMATION =====
            $table->string('site_name', 100)->nullable();
            $table->string('site_title', 150)->nullable();
            $table->text('description')->nullable();

            // ===== CONTACT INFORMATION =====
            $table->string('email', 100)->nullable();
            $table->string('support_email', 100)->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('customer_care_phone', 20)->nullable();
            $table->string('hotline_number', 20)->nullable();
            $table->string('whatsapp_number', 20)->nullable();
            $table->string('toll_free_number', 20)->nullable();
            $table->string('fax_number', 20)->nullable();
            $table->text('address')->nullable();

            // ===== MEDIA ASSETS =====
            $table->string('logo_path')->nullable();
            $table->string('favicon_path')->nullable();
            $table->string('watermark_path')->nullable();
            $table->string('placeholder_image_path')->nullable();

            // ===== SOCIAL MEDIA LINKS =====
            $table->string('facebook_url')->nullable();
            $table->string('twitter_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('youtube_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('pinterest_url')->nullable();
            $table->string('tiktok_url')->nullable();
            $table->string('snapchat_url')->nullable();
            $table->string('reddit_url')->nullable();
            $table->string('discord_url')->nullable();
            $table->string('github_url')->nullable();
            $table->string('medium_url')->nullable();
            $table->string('quora_url')->nullable();

            // ===== MAP & LOCATION SERVICES =====
            $table->text('google_maps_embed_url')->nullable();

            // ===== BUSINESS INFORMATION =====
            $table->text('working_hours')->nullable();
            $table->string('currency', 10)->nullable()->default('USD');
            $table->string('currency_symbol', 5)->nullable()->default('$');
            $table->integer('pagination_limit')->nullable()->default(20);

            // ===== SEO & ANALYTICS =====
            $table->text('custom_head_scripts')->nullable();
            $table->text('custom_body_scripts')->nullable();
            $table->text('custom_footer_scripts')->nullable();
            $table->text('schema_markup')->nullable();
            $table->string('robots_txt_content', 2000)->nullable();

            // ===== BRAND COLORS =====
            $table->string('primary', 20)->nullable()->default('99 102 241');
            $table->string('primary_dark', 20)->nullable()->default('67 56 202');
            $table->string('primary_hover', 20)->nullable()->default('67 56 202');
            $table->string('primary_hover_dark', 20)->nullable()->default('67 56 202');
            $table->string('secondary', 20)->nullable()->default('236 72 153');
            $table->string('secondary_dark', 20)->nullable()->default('190 24 93');
            $table->string('secondary_hover', 20)->nullable()->default('67 56 202');
            $table->string('secondary_hover_dark', 20)->nullable()->default('67 56 202');
            $table->string('accent', 20)->nullable()->default('14 165 233');
            $table->string('accent_dark', 20)->nullable()->default('3 105 161');

            // ===== BACKGROUND COLORS =====
            $table->string('bg_primary', 20)->nullable()->default('255 255 255');
            $table->string('bg_secondary', 20)->nullable()->default('249 250 251');
            $table->string('bg_primary_dark', 20)->nullable()->default('17 24 39');
            $table->string('bg_secondary_dark', 20)->nullable()->default('31 41 55');
            $table->string('bg_overlay', 20)->nullable()->default('0 0 0');
            $table->string('bg_card', 20)->nullable()->default('255 255 255');
            $table->string('bg_card_dark', 20)->nullable()->default('31 41 55');
            $table->string('bg_hover', 20)->nullable()->default('243 244 246');
            $table->string('bg_hover_dark', 20)->nullable()->default('55 65 81');

            // ===== TEXT COLORS =====
            $table->string('text_primary', 20)->nullable()->default('17 24 39');
            $table->string('text_primary_hover', 20)->nullable()->default('17 24 39');
            $table->string('text_primary_hover_dark', 20)->nullable()->default('17 24 39');
            $table->string('text_secondary', 20)->nullable()->default('75 85 99');
            $table->string('text_primary_dark', 20)->nullable()->default('243 244 246');
            $table->string('text_secondary_dark', 20)->nullable()->default('209 213 219');
            $table->string('text_disabled', 20)->nullable()->default('156 163 175');

            // ===== BORDER COLORS =====
            $table->string('border_primary', 20)->nullable()->default('229 231 235');
            $table->string('border_secondary', 20)->nullable()->default('243 244 246');
            $table->string('border_primary_dark', 20)->nullable()->default('55 65 81');
            $table->string('border_secondary_dark', 20)->nullable()->default('75 85 99');

            // ===== SECURITY & PERFORMANCE =====
            $table->integer('max_upload_size')->nullable()->default(10240);

            // ===== ADDITIONAL INFORMATION =====
            $table->text('footer_text')->nullable();
            $table->text('custom_css')->nullable();
            $table->text('custom_js')->nullable();

            // ===== METADATA =====
            $table->string('version', 20)->nullable()->default('1.0.0');
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};

// Where to Use Each Color
// Here is a detailed guide on where to apply these colors in your user interface.

// 1. Brand Colors
// These are the core identity colors of your site. Use them sparingly and consistently to build brand recognition.

// primary (Indigo-500)
// Primary Call-to-Action (CTA) Buttons: "Sign Up", "Buy Now", "Get Started".
// Main Navigation Links: The active or hover state of the main navigation menu.
// Important Headings: To draw attention to key titles.
// Logo Highlights: If your logo has multiple colors, this could be the main one.
// Links: The default color for hyperlinks within text content.
// Loading Spinners & Progress Bars.
// primary_dark (Indigo-700)
// Hover States: For buttons, links, and cards that use primary. This provides clear user feedback.
// Pressed/Active States: The color a button shows when it is being clicked.
// Top Banner/Alerts: For important announcements that need to stand out but aren't critical errors.
// secondary (Pink-500)
// Secondary CTAs: "Learn More", "View Details". Buttons that are important but not the primary conversion goal.
// Badges & Tags: "New", "Featured", "Sale".
// Highlighting: Used to highlight a specific piece of information, like a key feature or statistic.
// Icon Colors: For icons that need to stand out from the main content.
// secondary_dark (Pink-700)
// Hover States: For elements using secondary.
// accent (Sky-500)
// Special Notifications: Success messages, informational tooltips.
// Interactive Elements: Checkbox checkmarks, radio button selected states, toggle switches.
// Affiliate Links or External References: To differentiate them from internal links.
// accent_dark (Sky-700)
// Hover States: For elements using accent.
// 2. Background Colors
// These create the canvas of your site and are crucial for implementing light and dark themes.

// bg_primary / bg_primary_dark
// Main Page Background: The base color for the entire <body> of your site. bg_primary for light mode, bg_primary_dark for dark mode.
// bg_secondary / bg_secondary_dark
// Section Backgrounds: For <div> or <section> elements that need to be visually separated from the main background (e.g., a footer, a pricing table section, a testimonial area).
// Sidebars: The background color of a navigation or information sidebar.
// bg_overlay
// Modal Backdrops: The semi-transparent black layer that appears behind a modal dialog.
// Dropdown Menus: The background that appears when a dropdown is open, dimming the content behind it.
// bg_card / bg_card_dark
// Card Components: The background for product cards, user profile cards, article previews, etc. Using a separate variable from bg_secondary allows you to give cards a slightly different "elevation" or feel than other sections.
// bg_hover / bg_hover_dark
// Interactive Element Hovers: The background color for a table row, list item, or button when a user's mouse is over it. This is essential for usability.
// 3. Text Colors
// These ensure your content is readable and has a clear visual hierarchy.

// text_primary / text_primary_dark
// Main Content Text: Headings (<h1>, <h2>, etc.), paragraphs (<p>), and any important body text. This color should provide the highest contrast against the primary background.
// text_secondary / text_secondary_dark
// Supporting Text: Metadata (like author and date), captions, placeholder text in form fields, helper text below an input, and less important information.
// text_disabled
// Disabled Elements: The text color for a disabled button or form input to visually communicate that it cannot be interacted with.
// 4. Border Colors
// Borders define the edges and separation of components.

// border_primary / border_primary_dark
// Form Inputs: The border of text fields, textareas, and select boxes.
// Cards & Panels: The border around a card to make it feel distinct.
// Buttons: The border for outlined or ghost-style buttons.
// border_secondary / border_secondary_dark
// Dividers: The color for <hr> tags or visual dividers between list items.
// Subtle Borders: When you need a border that is less prominent than the primary one, for example, between a table header and the first row.
