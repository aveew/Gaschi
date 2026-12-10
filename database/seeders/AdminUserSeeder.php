<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed the default admin/expert account for Gaschi.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@gaschi.app'],
            [
                'name' => 'Admin Pakar Gaschi',
                'password' => 'password123',
                'email_verified_at' => now(),
            ]
        );
    }
}
