<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name'     => env('SEED_ADMIN_NAME',    'System Admin'),
                'email'    => env('SEED_ADMIN_EMAIL',   'admin@fraudguard.local'),
                'password' => Hash::make(env('SEED_ADMIN_PASSWORD', 'changeme')),
                'role'     => 'admin',
            ],
            [
                'name'     => env('SEED_EXPERT_NAME',   'Expert User'),
                'email'    => env('SEED_EXPERT_EMAIL',  'expert@fraudguard.local'),
                'password' => Hash::make(env('SEED_EXPERT_PASSWORD', 'changeme')),
                'role'     => 'expert',
            ],
            [
                'name'     => env('SEED_ANALYST_NAME',  'Fraud Analyst'),
                'email'    => env('SEED_ANALYST_EMAIL', 'analyst@fraudguard.local'),
                'password' => Hash::make(env('SEED_ANALYST_PASSWORD', 'changeme')),
                'role'     => 'analyst',
            ],
        ];

        foreach ($users as $u) {
            User::firstOrCreate(
                ['email' => $u['email']],
                array_merge($u, ['is_active' => true]),
            );
        }
    }
}
