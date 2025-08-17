<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Contact;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        // Seed 20 contacts
        Contact::factory()->count(20)->create();
    }
}
