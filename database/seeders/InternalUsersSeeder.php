<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\Admin;
use App\Models\Pharmacist;
use App\Models\LabStaff;
use Illuminate\Support\Facades\Hash;

class InternalUsersSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | ADMIN
        |--------------------------------------------------------------------------
        */
        $adminRole = Role::where('name', 'admin')->first();

        if ($adminRole) {
            $adminUser = User::firstOrCreate(
                [
                    'email' => 'admin@medinow.com',
                ],
                [
                    'name' => 'System Admin',
                    'password' => Hash::make('password123'),
                    'role_id' => $adminRole->id,
                ]
            );

            Admin::firstOrCreate(
                [
                    'user_id' => $adminUser->id,
                ],
                [
                    'employee_id' => 'ADM001',
                    'department' => 'Operations',
                    'role' => 'Administrator',
                    'phone' => '9999999991',
                    'pfp' => null,
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | PHARMACIST
        |--------------------------------------------------------------------------
        */
        $pharmacistRole = Role::where('name', 'pharmacist')->first();

        if ($pharmacistRole) {
            $pharmacistUser = User::firstOrCreate(
                [
                    'email' => 'pharmacist@medinow.com',
                ],
                [
                    'name' => 'Chief Pharmacist',
                    'password' => Hash::make('password123'),
                    'role_id' => $pharmacistRole->id,
                ]
            );

            Pharmacist::firstOrCreate(
                [
                    'user_id' => $pharmacistUser->id,
                ],
                [
                    'license_number' => 'PHARM12345',
                    'phone' => '9999999992',
                    'qualification' => 'B.Pharm',
                    'experience_years' => 5,
                    'pfp' => null,
                    'status' => 'active',
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | LAB STAFF
        |--------------------------------------------------------------------------
        */
        $labRole = Role::where('name', 'lab_staff')->first();

        if ($labRole) {
            $labUser = User::firstOrCreate(
                [
                    'email' => 'lab@medinow.com',
                ],
                [
                    'name' => 'Lab Technician',
                    'password' => Hash::make('password123'),
                    'role_id' => $labRole->id,
                ]
            );

            LabStaff::firstOrCreate(
                [
                    'user_id' => $labUser->id,
                ],
                [
                    'employee_id' => 'LAB001',
                    'phone' => '9999999993',
                    'specialization' => 'Diagnostics',
                    'shift' => 'Morning',
                    'pfp' => null,
                    'status' => 'active',
                ]
            );
        }
    }
}