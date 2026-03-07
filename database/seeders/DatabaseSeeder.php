<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */


    public function run(): void
    {
        // Create Categories
        Category::create(['name' => 'Hardware', 'slug' => 'hardware']);
        Category::create(['name' => 'Software', 'slug' => 'software']);
        Category::create(['name' => 'Billing', 'slug' => 'billing']);

        // Create a Test User
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        // SLA Defaults
        \App\Models\SlaPolicy::create(['priority' => 'low', 'response_time_in_hours' => 72]); // 3 Days
        \App\Models\SlaPolicy::create(['priority' => 'medium', 'response_time_in_hours' => 24]); // 1 Day
        \App\Models\SlaPolicy::create(['priority' => 'high', 'response_time_in_hours' => 4]); // Urgent
    }
}
