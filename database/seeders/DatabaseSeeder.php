<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\StoreSettings;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Store Settings
        StoreSettings::firstOrCreate([], [
            'is_open' => true,
            'opening_time' => '07:00',
            'closing_time' => '15:30',
            'store_name' => 'KantinGO',
        ]);

        // Admin
        User::firstOrCreate(['email' => 'admin@kantingo.id'], [
            'name' => 'Admin KantinGO',
            'nis' => 'ADM001',
            'class_name' => null,
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        // Staff
        User::firstOrCreate(['email' => 'staff@kantingo.id'], [
            'name' => 'Staff Kantin',
            'nis' => 'STF001',
            'class_name' => null,
            'role' => 'staff',
            'password' => Hash::make('password'),
        ]);

        // Student
        User::firstOrCreate(['email' => 'siswa@kantingo.id'], [
            'name' => 'Budi Santoso',
            'nis' => '12345',
            'class_name' => 'XI TKJ 2',
            'role' => 'student',
            'password' => Hash::make('password'),
        ]);

        // Categories
        $makanan = Category::firstOrCreate(['slug' => 'makanan'], ['name' => 'Makanan']);
        $minuman = Category::firstOrCreate(['slug' => 'minuman'], ['name' => 'Minuman']);
        $snack   = Category::firstOrCreate(['slug' => 'snack'],   ['name' => 'Snack']);

        // Products
        $products = [
            ['category_id' => $makanan->id, 'name' => 'Nasi Goreng Spesial',   'description' => 'Nasi goreng dengan telur dan ayam suwir.',   'price' => 12000, 'stock' => 20],
            ['category_id' => $makanan->id, 'name' => 'Mie Ayam Bakso',        'description' => 'Mie kenyal dengan topping ayam dan bakso.',   'price' => 11000, 'stock' => 15],
            ['category_id' => $makanan->id, 'name' => 'Nasi Kuning',           'description' => 'Nasi kuning lengkap dengan lauk pauk.',       'price' => 10000, 'stock' => 10],
            ['category_id' => $makanan->id, 'name' => 'Pecel Lele',            'description' => 'Lele goreng crispy dengan sambal lalapan.',   'price' => 13000, 'stock' => 8],
            ['category_id' => $minuman->id, 'name' => 'Es Teh Manis',          'description' => 'Teh manis segar dengan es batu.',             'price' => 3000,  'stock' => 50],
            ['category_id' => $minuman->id, 'name' => 'Es Jeruk',              'description' => 'Jeruk segar diperas langsung.',               'price' => 5000,  'stock' => 30],
            ['category_id' => $minuman->id, 'name' => 'Air Mineral',           'description' => 'Air mineral botol 600ml.',                   'price' => 3000,  'stock' => 100],
            ['category_id' => $minuman->id, 'name' => 'Jus Alpukat',           'description' => 'Jus alpukat segar dengan susu kental manis.', 'price' => 8000,  'stock' => 20],
            ['category_id' => $snack->id,   'name' => 'Gorengan Mix',          'description' => 'Tempe, tahu, bakwan campur.',                 'price' => 2000,  'stock' => 40],
            ['category_id' => $snack->id,   'name' => 'Risoles Mayo',          'description' => 'Risoles isi mayo sayuran.',                   'price' => 3000,  'stock' => 25],
            ['category_id' => $snack->id,   'name' => 'Martabak Mini',         'description' => 'Martabak telur ukuran mini.',                 'price' => 4000,  'stock' => 20],
        ];

        foreach ($products as $data) {
            Product::firstOrCreate(
                ['name' => $data['name']],
                array_merge($data, ['is_available' => true, 'sold_count' => rand(0, 50)])
            );
        }
    }
}
