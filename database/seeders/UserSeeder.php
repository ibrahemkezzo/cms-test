<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 10 regular users
       // 5 Editors (assign role; assumes Spatie or similar; adjust if custom)
        User::factory(5)->create()->each(function ($user) {
            $user->assignRole('editor'); // If using Spatie Permissions
        });

        // 10 regular users
        User::factory(10)->create();
    }
}
