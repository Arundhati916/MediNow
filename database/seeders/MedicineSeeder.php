<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Medicine;

class MedicineSeeder extends Seeder
{
    public function run(): void
    {
        $medicines = [

            [
                'name' => 'Paracetamol 500mg',
                'brand' => 'Crocin',
                'category' => 'Pain Relief',
                'description' => 'Effective relief from fever and mild pain.',
                'price' => 45,
                'stock' => 50,
                'image' => null,
                'requires_prescription' => false,
                'is_active' => true,
            ],

            [
                'name' => 'Combiflam',
                'brand' => 'Sanofi',
                'category' => 'Pain Relief',
                'description' => 'Pain and inflammation relief.',
                'price' => 80,
                'stock' => 30,
                'image' => null,
                'requires_prescription' => false,
                'is_active' => true,
            ],

            [
                'name' => 'Benadryl Syrup',
                'brand' => 'Johnson & Johnson',
                'category' => 'Cough & Cold',
                'description' => 'Relief from cough and cold symptoms.',
                'price' => 95,
                'stock' => 25,
                'image' => null,
                'requires_prescription' => false,
                'is_active' => true,
            ],

            [
                'name' => 'Digene',
                'brand' => 'Abbott',
                'category' => 'Digestive Care',
                'description' => 'Antacid for acidity and indigestion.',
                'price' => 70,
                'stock' => 40,
                'image' => null,
                'requires_prescription' => false,
                'is_active' => true,
            ],

            [
                'name' => 'Vitamin D3 Capsules',
                'brand' => 'HealthKart',
                'category' => 'Supplements',
                'description' => 'Bone health supplement.',
                'price' => 250,
                'stock' => 20,
                'image' => null,
                'requires_prescription' => false,
                'is_active' => true,
            ],

            [
                'name' => 'Cetirizine',
                'brand' => 'Generic',
                'category' => 'Allergy',
                'description' => 'Allergy symptom relief.',
                'price' => 60,
                'stock' => 15,
                'image' => null,
                'requires_prescription' => false,
                'is_active' => true,
            ],

            [
                'name' => 'Calamine Lotion',
                'brand' => 'Generic',
                'category' => 'Skin Care',
                'description' => 'For itching and rashes.',
                'price' => 90,
                'stock' => 0,
                'image' => null,
                'requires_prescription' => false,
                'is_active' => true,
            ],

            [
                'name' => 'Amoxicillin 500mg',
                'brand' => 'Generic',
                'category' => 'Antibiotics',
                'description' => 'Prescription antibiotic.',
                'price' => 180,
                'stock' => 12,
                'image' => null,
                'requires_prescription' => true,
                'is_active' => true,
            ],

            [
                'name' => 'Azithromycin',
                'brand' => 'Generic',
                'category' => 'Antibiotics',
                'description' => 'Prescription antibiotic.',
                'price' => 220,
                'stock' => 0,
                'image' => null,
                'requires_prescription' => true,
                'is_active' => true,
            ],

            [
                'name' => 'Metformin',
                'brand' => 'Generic',
                'category' => 'Diabetes',
                'description' => 'Diabetes management medicine.',
                'price' => 150,
                'stock' => 35,
                'image' => null,
                'requires_prescription' => true,
                'is_active' => true,
            ],
        ];

        foreach ($medicines as $medicine) {
            Medicine::firstOrCreate(
                ['name' => $medicine['name']],
                $medicine
            );
        }
    }
}