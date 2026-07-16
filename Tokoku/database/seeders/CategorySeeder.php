<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $tree = [
            'Elektronik' => [
                'Smartphone & Tablet',
                'Laptop & Komputer',
                'Aksesoris Elektronik',
                'Kamera & Foto',
            ],
            'Fashion Pria' => [
                'Baju & Kaos',
                'Celana',
                'Sepatu Pria',
                'Aksesoris Pria',
            ],
            'Fashion Wanita' => [
                'Dress & Rok',
                'Atasan Wanita',
                'Sepatu Wanita',
                'Tas & Dompet',
            ],
            'Rumah & Dapur' => [
                'Perabot Rumah',
                'Peralatan Dapur',
                'Dekorasi Rumah',
            ],
            'Olahraga & Outdoor' => [
                'Perlengkapan Gym',
                'Sepeda',
                'Perlengkapan Outdoor',
            ],
            'Makanan & Minuman' => [
                'Camilan',
                'Minuman',
                'Bumbu & Rempah',
            ],
        ];

        foreach ($tree as $parentName => $children) {
            $parent = Category::firstOrCreate(
                ['slug' => Str::slug($parentName)],
                ['name' => $parentName, 'parent_id' => null]
            );

            foreach ($children as $childName) {
                Category::firstOrCreate(
                    ['slug' => Str::slug($childName)],
                    ['name' => $childName, 'parent_id' => $parent->id]
                );
            }
        }

        $this->command->info('Categories seeded (6 parents, 20 children).');
    }
}
