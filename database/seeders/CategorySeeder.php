<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $timestamp = now();

        $categories = [
            ['name' => 'Electrónica', 'slug' => 'electronica', 'icon' => 'bi-tv'],
            ['name' => 'Computación', 'slug' => 'computacion', 'icon' => 'bi-laptop'],
            ['name' => 'Telefonía', 'slug' => 'telefonia', 'icon' => 'bi-phone'],
            ['name' => 'Hogar', 'slug' => 'hogar', 'icon' => 'bi-house'],
            ['name' => 'Ropa', 'slug' => 'ropa', 'icon' => 'bi-bag'],
            ['name' => 'Deportes', 'slug' => 'deportes', 'icon' => 'bi-bicycle'],
            ['name' => 'Videojuegos', 'slug' => 'videojuegos', 'icon' => 'bi-controller'],
            ['name' => 'Automóviles', 'slug' => 'automoviles', 'icon' => 'bi-car-front'],
            ['name' => 'Libros', 'slug' => 'libros', 'icon' => 'bi-book'],
            ['name' => 'Otros', 'slug' => 'otros', 'icon' => 'bi-grid'],
        ];

        foreach ($categories as $position => $category) {
            DB::table('categories')->updateOrInsert(
                ['slug' => $category['slug']],
                [
                    'parent_id' => null,
                    'name' => $category['name'],
                    'description' => null,
                    'icon' => $category['icon'],
                    'position' => $position + 1,
                    'is_active' => true,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                    'deleted_at' => null,
                ],
            );
        }
    }
}
