<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            $email = config('admin.email') ? config('admin.email') : null;
            $password = config('admin.password') ? config('admin.password') : null;

            if ($email === null || $password === null) {
                Log::warning('Admin email or password is not set in the configuration. Skipping admin user creation.');
                return;
            }

            $admin = \App\Models\User::updateOrCreate(
                ['email' => $email],
                [
                    'first_name' => 'Admin',
                    'last_name' => 'User',
                    'phone_number' => '1234567890',
                    'password' => Hash::make($password),
                    'address' => '123 Admin Street',
                    'user_type' => \App\Enums\UserTypeEnum::ADMIN,
                    'email_verified_at' => now(),
                ]
            );

            if ($admin) {
                Log::info('Admin user created or updated successfully.');
            }
        } catch (\Exception $e) {
            Log::error('Error creating or updating admin user: ' . $e->getMessage());
        }
    }
}
