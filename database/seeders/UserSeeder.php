<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            "name" => "Admin User",
            "email" => "admin@example.com",
            "password" => Hash::make("password123"),
            "role" => "admin",
        ]);

        // Create regular test user
        User::create([
            "name" => "Test User",
            "email" => "test@example.com",
            "password" => Hash::make("password123"),
            "role" => "user",
        ]);

        // Create another regular user
        User::create([
            "name" => "John Doe",
            "email" => "john@example.com",
            "password" => Hash::make("password123"),
            "role" => "user",
        ]);

        $this->command->info("Users seeded successfully!");
        $this->command->info("-----------------------------------");
        $this->command->info(
            "ADMIN: admin@example.com | Password: password123",
        );
        $this->command->info("USER: test@example.com | Password: password123");
        $this->command->info("USER: john@example.com | Password: password123");
        $this->command->info("-----------------------------------");
    }
}
