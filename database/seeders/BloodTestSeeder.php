<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BloodTest;

class BloodTestSeeder extends Seeder
{
    public function run(): void
    {
        $tests = [
            [
                'name' => 'Complete Blood Count (CBC)',
                'description' => 'General health and infection screening.',
                'price' => 499,
                'is_active' => true,
            ],
            [
                'name' => 'Thyroid Profile',
                'description' => 'Checks thyroid hormone levels.',
                'price' => 799,
                'is_active' => true,
            ],
            [
                'name' => 'Lipid Profile',
                'description' => 'Measures cholesterol and triglycerides.',
                'price' => 699,
                'is_active' => true,
            ],
            [
                'name' => 'Blood Sugar Test',
                'description' => 'Checks glucose levels.',
                'price' => 299,
                'is_active' => true,
            ],
            [
                'name' => 'Liver Function Test',
                'description' => 'Assesses liver health.',
                'price' => 899,
                'is_active' => true,
            ],
            [
                'name' => 'Kidney Function Test',
                'description' => 'Evaluates kidney performance.',
                'price' => 899,
                'is_active' => true,
            ],
            [
                'name' => 'HbA1c Test',
                'description' => 'Average blood sugar over time.',
                'price' => 599,
                'is_active' => true,
            ],
        ];

        foreach ($tests as $test) {
            BloodTest::firstOrCreate(
                ['name' => $test['name']],
                $test
            );
        }
    }
}