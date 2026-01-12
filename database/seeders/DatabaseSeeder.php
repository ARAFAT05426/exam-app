<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;
use App\Models\EmailSetting;
use App\Models\SiteSetting;
use App\Models\Review;
use App\Models\Banner;
use App\Models\User;
use App\Models\Blog;
use App\Models\Faq;
use App\Models\Subscription;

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
            'password' => Hash::make('Pa$$w0rd!'),
            'role' => 'admin',
        ]);

        SiteSetting::factory()->create();
        EmailSetting::factory()->create();
        Banner::factory()->create();
        $this->call(PagesSeeder::class);
        $this->call(ReviewSeeder::class);
        $this->call(FaqSeeder::class);
        $this->call(MathQuestionSeeder::class);
        Subscription::factory(15)->create();
        $this->call(BlogSeeder::class);
        $this->call(PaymentGatewaysSeeder::class);
    }
}
