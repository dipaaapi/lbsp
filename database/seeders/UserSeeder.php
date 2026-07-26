<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. MASTER DEVELOPER ACCOUNT (Cannot be deleted)
        User::updateOrCreate(
            ['email' => 'dev@lbsp.gov.ph'],
            [
                'name'           => 'Master Developer',
                'password'       => Hash::make('password'),
                'role'           => 'developer',
                'contact_number' => '09000000000',
                'purok_zone'     => 'Zone 1',
            ]
        );

        // 2. SINGLE MUNICIPAL / BARANGAY ADMIN ACCOUNT (Barangay Chairman)
        User::updateOrCreate(
            ['email' => 'admin@lbsp.gov.ph'],
            [
                'name'           => 'Hon. Barangay Chairman',
                'password'       => Hash::make('password'),
                'role'           => 'admin',
                'contact_number' => '09111111111',
                'purok_zone'     => 'Zone 1',
            ]
        );
    }
}