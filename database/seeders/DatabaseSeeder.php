<?php

namespace Database\Seeders;

use App\Models\ProductCategory;
use Illuminate\Database\Seeder;
use App\Models\EmailSetting;
use App\Models\SiteSetting;
use App\Models\HeroSlide;
use App\Models\Product;
use App\Models\ProductBrand;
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
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'Pa$$w0rd!'
        ]);

        // Seed product categories and products
        ProductCategory::factory(20)->create();
        Product::factory(20)->create();
        HeroSlide::factory(20)->create();
        ProductBrand::factory()->count(10)->create();
        $this->call(PagesSeeder::class);

        // Seed settings (only one of each)
        SiteSetting::factory()->create();
        EmailSetting::factory()->create();
    }
}
