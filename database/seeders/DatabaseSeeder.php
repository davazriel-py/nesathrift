<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
   public function run(): void
{
    $categories = [
        'Pakaian Pria',
        'Pakaian Wanita',
        'Sepatu & Alas Kaki',
        'Tas & Aksesoris',
        'Elektronik',
        'Buku & Alat Tulis',
        'Lainnya',
    ];

    foreach ($categories as $name) {
        \App\Models\Category::firstOrCreate(
            ['slug' => \Illuminate\Support\Str::slug($name)],
            ['name' => $name]
        );
    }
}
}
