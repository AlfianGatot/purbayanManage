<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat user admin default
        User::create([
            'name' => 'Admin Purbayan',
            'username' => 'admin',
            'password' => Hash::make('password123'),
        ]);

        // Buat beberapa user test
        User::factory(5)->create();

        // Atau buat user spesifik
        User::create([
            'name' => 'Test User',
            'username' => 'testuser',
            'password' => Hash::make('password123'),
        ]);
    }
}
