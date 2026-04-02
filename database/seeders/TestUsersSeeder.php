<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create regular test user
        User::firstOrCreate(
            ['email' => 'user@test.com'],
            [
                'name' => 'Test User',
                'email' => 'user@test.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'subscription_plan' => 'free',
                'email_verified' => true,
                'email_verification_code' => null,
                'email_verification_code_expires_at' => null,
                'is_blacklisted' => false,
                'two_factor_enabled' => false,
            ]
        );

        // Create admin test user
        User::firstOrCreate(
            ['email' => 'admin@test.com'],
            [
                'name' => 'Admin User',
                'email' => 'admin@test.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'subscription_plan' => 'enterprise',
                'email_verified' => true,
                'email_verification_code' => null,
                'email_verification_code_expires_at' => null,
                'is_blacklisted' => false,
                'two_factor_enabled' => false,
            ]
        );

        $this->command->info('Test users created successfully!');
        $this->command->line('');
        $this->command->line('Regular User:');
        $this->command->line('  Email: user@test.com');
        $this->command->line('  Password: password123');
        $this->command->line('');
        $this->command->line('Admin User:');
        $this->command->line('  Email: admin@test.com');
        $this->command->line('  Password: admin123');
    }
}
