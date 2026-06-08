<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin ──
        User::create([
            'name'     => 'Admin KeyCraft',
            'email'    => 'admin@keycraft.com',
            'password' => Hash::make('rahasia123'),
            'role'     => 'admin',
            'phone'    => '081268083024',
            'address'  => 'Jl. Dr. Mansyur, Simpang USU, Medan, Sumatera Utara',
        ]);

        // ── Demo User ──
        User::create([
            'name'     => 'Demo User',
            'email'    => 'user@keycraft.com',
            'password' => Hash::make('password'),
            'role'     => 'user',
            'phone'    => '081234567890',
        ]);

        // ── Categories ──
        $categories = [
            ['name' => 'Manik-manik', 'slug' => 'manik-manik', 'description' => 'Keychain berbahan manik-manik colorful'],
            ['name' => 'Tali Kur',    'slug' => 'tali-kur',    'description' => 'Keychain berbahan tali kur yang kuat dan cantik'],
            ['name' => 'Kawat Bulu',  'slug' => 'kawat-bulu',  'description' => 'Keychain berbahan kawat bulu yang fluffy'],
            ['name' => 'Flannel',     'slug' => 'flannel',     'description' => 'Keychain berbahan flannel yang lembut'],
        ];
        foreach ($categories as $c) {
            Category::create($c);
        }

        // ── Products ──
        $products = [
            ['name' => 'Keychain Tali Kur Hiasan Bintang',     'category_id' => 2, 'price' => 25000, 'stock' => 15,
             'description' => 'Keychain cantik dari tali kur dengan hiasan bintang-bintang lucu.'],
            ['name' => 'Keychain Manik-manik Tema Laut',        'category_id' => 1, 'price' => 30000, 'stock' => 20,
             'description' => 'Keychain manik-manik dengan tema laut, ada ekor putri duyung.'],
            ['name' => 'Keychain Flannel Anime Jujutsu Kaisen', 'category_id' => 4, 'price' => 35000, 'stock' => 10,
             'description' => 'Keychain flannel karakter anime Jujutsu Kaisen yang lucu.'],
            ['name' => 'Keychain Kawat Bulu Custom Inisial',    'category_id' => 3, 'price' => 40000, 'stock' => 25,
             'description' => 'Keychain kawat bulu dengan inisial nama kamu sendiri.'],
            ['name' => 'Keychain Manik-manik Custom Nama',      'category_id' => 1, 'price' => 35000, 'stock' => 18,
             'description' => 'Keychain manik-manik dengan nama custom sesuai keinginan.'],
            ['name' => 'Keychain Flannel Boneka Lucu',          'category_id' => 4, 'price' => 28000, 'stock' => 30,
             'description' => 'Keychain berbentuk boneka flannel yang menggemaskan.'],
            ['name' => 'Keychain Tali Kur & Bunga',             'category_id' => 2, 'price' => 32000, 'stock' => 12,
             'description' => 'Kombinasi tali kur dengan aksesori bunga yang cantik.'],
            ['name' => 'Keychain Kawat Bulu Bentuk Hati',       'category_id' => 3, 'price' => 38000, 'stock' => 22,
             'description' => 'Keychain kawat bulu berbentuk hati yang menggemaskan.'],
            ['name' => 'Keychain Tali Kur Polos',               'category_id' => 2, 'price' => 20000, 'stock' => 35,
             'description' => 'Keychain tali kur polos simpel dan elegan.'],
            ['name' => 'Keychain Flannel Frame Foto',           'category_id' => 4, 'price' => 45000, 'stock' => 8,
             'description' => 'Keychain flannel berbentuk frame foto mini yang unik.'],
        ];

        foreach ($products as $p) {
            Product::create(array_merge($p, [
                'slug' => Str::slug($p['name']) . '-' . Str::random(4),
            ]));
        }
    }
}