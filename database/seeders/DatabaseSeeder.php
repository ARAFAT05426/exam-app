<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Coupon;
use App\Models\ProductCategory;
use Illuminate\Database\Seeder;
use App\Models\ProductBrand;
use App\Models\EmailSetting;
use App\Models\Faq;
use App\Models\Order;
use App\Models\SiteSetting;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create a default test user
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@admin.com',
            'password' => 'Pa$$w0rd!',
            'role' => 'admin'
        ]);

        SiteSetting::factory()->create();

        // Seed product categories and products
        ProductCategory::factory(20)->create();
        ProductBrand::factory()->count(10)->create();
        Product::factory(20)->create();
        Banner::factory(20)->create();
        Order::factory(20)->create();
        Coupon::factory(20)->create();
        Faq::factory(20)->create();
        Review::factory(20)->create();
        $this->call(PagesSeeder::class);
        EmailSetting::factory()->create();
    }
}
