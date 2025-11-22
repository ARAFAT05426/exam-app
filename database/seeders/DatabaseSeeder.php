<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;
use App\Models\EmailSetting;
use App\Models\SiteSetting;
use App\Models\Category;
use App\Models\Review;
use App\Models\Banner;
use App\Models\User;
use App\Models\Blog;
use App\Models\Faq;
use App\Models\Package;
use App\Models\Question;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        SiteSetting::factory()->create();
        EmailSetting::factory()->create();
        Banner::factory()->create();
        Faq::factory(25)->create();
        Category::factory(5)->create();
        Package::factory(5)->create();
        Question::factory(20)->create();
        Review::factory(20)->create();
        Blog::factory(3)->create();
        $this->call(PagesSeeder::class);

        // Create a default test user
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('Pa$$w0rd!'),
            'role' => 'admin',
        ]);

        // Developer user
        User::factory()->create([
            'name' => 'Developer',
            'email' => 'admin@developer.com',
            'password' => Hash::make('Pa$$w0rd!'),
            'role' => 'developer',
        ]);
    }
}
