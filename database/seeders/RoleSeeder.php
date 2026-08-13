<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $timestamp = now();

        $roles = [
            ['name' => 'buyer', 'display_name' => 'Comprador'],
            ['name' => 'seller', 'display_name' => 'Vendedor'],
            ['name' => 'admin', 'display_name' => 'Administrador'],
        ];

        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(
                ['name' => $role['name']],
                [
                    'display_name' => $role['display_name'],
                    'is_active' => true,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ],
            );
        }
    }
}
