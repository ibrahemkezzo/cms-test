<?php

namespace Database\Seeders;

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
        // User::factory(10)->create();

       $this->call([
            SettingSeeder::class,
            PermissionSeeder::class,
            UserSeeder::class,      // First: Create users (including editors)
            CategorySeeder::class,  // Second: Create categories
            TagSeeder::class,       // Third: Create tags
            ArticleSeeder::class,   // Fourth: Create articles (assign to existing categories/editors)
            CommentSeeder::class,   // Fifth: Create comments (assign to existing articles)
            ContactSeeder::class,   // Sixth: Contacts (independent)

        ]);
    }
}
