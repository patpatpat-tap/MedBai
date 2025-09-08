<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\{Category, Medicine, Pharmacy, Rider, Voucher};
use Illuminate\Support\Str;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(['email' => 'test@example.com'], [
            'name' => 'Test User',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);

        $categories = collect(['Pain Relief', 'Allergy', 'Vitamins', 'Antibiotics'])->map(function ($name) {
            return Category::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name]);
        });

        $medicines = [
            // Pain Relief
            ['name' => 'Paracetamol 500mg', 'brand' => 'Tylenol', 'type' => 'Tablet', 'category' => 'Pain Relief', 'price' => 8.50, 'prescription' => false, 'image' => 'storage/app/public/medicines/paracetamol.jpg'],
            ['name' => 'Ibuprofen 400mg', 'brand' => 'Advil', 'type' => 'Tablet', 'category' => 'Pain Relief', 'price' => 12.00, 'prescription' => false, 'image' => 'storage/app/public/medicines/ibuprofen.jpg'],
            ['name' => 'Aspirin 100mg', 'brand' => 'Bayer', 'type' => 'Tablet', 'category' => 'Pain Relief', 'price' => 6.75, 'prescription' => false, 'image' => 'storage/app/public/medicines/aspirin.jpg'],
            ['name' => 'Naproxen 220mg', 'brand' => 'Aleve', 'type' => 'Tablet', 'category' => 'Pain Relief', 'price' => 15.25, 'prescription' => false, 'image' => 'storage/app/public/medicines/naproxen.jpg'],
            
            // Allergy
            ['name' => 'Loratadine 10mg', 'brand' => 'Claritin', 'type' => 'Tablet', 'category' => 'Allergy', 'price' => 18.50, 'prescription' => false, 'image' => 'storage/app/public/medicines/loratadine.jpg'],
            ['name' => 'Cetirizine 10mg', 'brand' => 'Zyrtec', 'type' => 'Tablet', 'category' => 'Allergy', 'price' => 16.75, 'prescription' => false, 'image' => 'storage/app/public/medicines/cetirizine.jpg'],
            ['name' => 'Fexofenadine 120mg', 'brand' => 'Allegra', 'type' => 'Tablet', 'category' => 'Allergy', 'price' => 22.00, 'prescription' => false, 'image' => 'storage/app/public/medicines/fexofenadine.jpg'],
            ['name' => 'Diphenhydramine 25mg', 'brand' => 'Benadryl', 'type' => 'Capsule', 'category' => 'Allergy', 'price' => 14.25, 'prescription' => false, 'image' => 'storage/app/public/medicines/diphenhydramine.jpg'],
            
            // Vitamins
            ['name' => 'Vitamin D3 1000IU', 'brand' => 'Nature Made', 'type' => 'Capsule', 'category' => 'Vitamins', 'price' => 24.50, 'prescription' => false, 'image' => 'storage/app/public/medicines/vitamin-d3.jpg'],
            ['name' => 'Vitamin C 1000mg', 'brand' => 'Emergen-C', 'type' => 'Tablet', 'category' => 'Vitamins', 'price' => 19.75, 'prescription' => false, 'image' => 'storage/app/public/medicines/vitamin-c.jpg'],
            ['name' => 'Multivitamin Daily', 'brand' => 'Centrum', 'type' => 'Tablet', 'category' => 'Vitamins', 'price' => 28.00, 'prescription' => false, 'image' => 'storage/app/public/medicines/multivitamin.jpg'],
            ['name' => 'Omega-3 Fish Oil', 'brand' => 'Nordic Naturals', 'type' => 'Capsule', 'category' => 'Vitamins', 'price' => 32.25, 'prescription' => false, 'image' => 'storage/app/public/medicines/omega-3.jpg'],
            ['name' => 'B-Complex Vitamins', 'brand' => 'Nature\'s Bounty', 'type' => 'Tablet', 'category' => 'Vitamins', 'price' => 21.50, 'prescription' => false, 'image' => 'storage/app/public/medicines/b-complex.jpg'],
            
            // Antibiotics
            ['name' => 'Amoxicillin 500mg', 'brand' => 'Amoxil', 'type' => 'Capsule', 'category' => 'Antibiotics', 'price' => 35.75, 'prescription' => true, 'image' => 'storage/app/public/medicines/amoxicillin.jpg'],
            ['name' => 'Ciprofloxacin 500mg', 'brand' => 'Cipro', 'type' => 'Tablet', 'category' => 'Antibiotics', 'price' => 42.00, 'prescription' => true, 'image' => 'storage/app/public/medicines/ciprofloxacin.jpg'],
            ['name' => 'Azithromycin 250mg', 'brand' => 'Zithromax', 'type' => 'Tablet', 'category' => 'Antibiotics', 'price' => 38.50, 'prescription' => true, 'image' => 'storage/app/public/medicines/azithromycin.jpg'],
            ['name' => 'Doxycycline 100mg', 'brand' => 'Vibramycin', 'type' => 'Capsule', 'category' => 'Antibiotics', 'price' => 29.25, 'prescription' => true, 'image' => 'storage/app/public/medicines/doxycycline.jpg'],
            
            // Additional medicines
            ['name' => 'Omeprazole 20mg', 'brand' => 'Prilosec', 'type' => 'Capsule', 'category' => 'Pain Relief', 'price' => 26.75, 'prescription' => false, 'image' => 'storage/app/public/medicines/omeprazole.jpg'],
            ['name' => 'Simvastatin 20mg', 'brand' => 'Zocor', 'type' => 'Tablet', 'category' => 'Vitamins', 'price' => 45.50, 'prescription' => true, 'image' => 'storage/app/public/medicines/simvastatin.jpg'],
            ['name' => 'Metformin 500mg', 'brand' => 'Glucophage', 'type' => 'Tablet', 'category' => 'Antibiotics', 'price' => 18.25, 'prescription' => true, 'image' => 'storage/app/public/medicines/metformin.jpg'],
            ['name' => 'Lisinopril 10mg', 'brand' => 'Prinivil', 'type' => 'Tablet', 'category' => 'Pain Relief', 'price' => 22.75, 'prescription' => true, 'image' => 'storage/app/public/medicines/lisinopril.jpg'],
        ];

        foreach ($medicines as $medicine) {
            $category = $categories->firstWhere('name', $medicine['category']);
            $slug = Str::slug($medicine['name']);
            
            Medicine::firstOrCreate(['slug' => $slug], [
                'name' => $medicine['name'],
                'brand' => $medicine['brand'],
                'type' => $medicine['type'],
                'category_id' => $category->id,
                'description' => 'High-quality ' . $medicine['name'] . ' for effective treatment. Manufactured by ' . $medicine['brand'] . '.',
                'image_path' => $medicine['image'],
                'price' => $medicine['price'],
                'stock' => rand(10, 100),
                'is_available' => true,
                'is_prescription_only' => $medicine['prescription'],
            ]);
        }

        Pharmacy::firstOrCreate(['name' => 'Central Pharmacy'], [
            'address' => '123 Main St',
            'latitude' => 14.5995,
            'longitude' => 120.9842,
            'phone' => '0917-000-0000',
            'is_open' => true,
        ]);

        Rider::firstOrCreate(['name' => 'Alex Rider'], [
            'phone' => '0917-111-1111',
            'latitude' => 14.6,
            'longitude' => 120.98,
            'is_available' => true,
        ]);

        // Sample vouchers
        Voucher::firstOrCreate(['code' => 'WELCOME10'], [
            'type' => 'percent',
            'value' => 10,
            'is_active' => true,
        ]);

        Voucher::firstOrCreate(['code' => 'SAVE5'], [
            'type' => 'fixed',
            'value' => 5,
            'is_active' => true,
        ]);
    }
}
