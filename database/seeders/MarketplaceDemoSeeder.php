<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MarketplaceDemoSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $timestamp = now();

            $roleIds = DB::table('roles')
                ->pluck('id', 'name');

            $users = [
                [
                    'role_id' => $roleIds['admin'],
                    'name' => 'Administrador Bazar',
                    'email' => 'admin@bazar.test',
                    'phone' => '3111000001',
                ],
                [
                    'role_id' => $roleIds['seller'],
                    'name' => 'María Vendedora',
                    'email' => 'vendedor@bazar.test',
                    'phone' => '3111000002',
                ],
                [
                    'role_id' => $roleIds['buyer'],
                    'name' => 'Carlos Comprador',
                    'email' => 'comprador@bazar.test',
                    'phone' => '3111000003',
                ],
            ];

            foreach ($users as $user) {
                DB::table('users')->updateOrInsert(
                    ['email' => $user['email']],
                    [
                        'role_id' => $user['role_id'],
                        'name' => $user['name'],
                        'phone' => $user['phone'],
                        'email_verified_at' => $timestamp,
                        'password' => Hash::make('Password123!'),
                        'is_active' => true,
                        'last_login_at' => null,
                        'created_at' => $timestamp,
                        'updated_at' => $timestamp,
                    ],
                );
            }

            $adminId = DB::table('users')->where('email', 'admin@bazar.test')->value('id');
            $sellerId = DB::table('users')->where('email', 'vendedor@bazar.test')->value('id');
            $buyerId = DB::table('users')->where('email', 'comprador@bazar.test')->value('id');

            DB::table('seller_profiles')->updateOrInsert(
                ['user_id' => $sellerId],
                [
                    'store_name' => 'Productos del Valle',
                    'slug' => 'productos-del-valle',
                    'description' => 'Productos variados ofrecidos por un vendedor local.',
                    'is_verified' => true,
                    'is_active' => true,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ],
            );

            $nayaritId = DB::table('states')->where('code', 'NAY')->value('id');

            DB::table('addresses')->updateOrInsert(
                [
                    'user_id' => $buyerId,
                    'label' => 'Casa',
                ],
                [
                    'state_id' => $nayaritId,
                    'recipient_name' => 'Carlos Comprador',
                    'phone' => '3111000003',
                    'street' => 'Avenida México',
                    'exterior_number' => '125',
                    'interior_number' => null,
                    'neighborhood' => 'Centro',
                    'postal_code' => '63000',
                    'municipality' => 'Tepic',
                    'country' => 'Mexico',
                    'references' => 'Casa con portón color gris.',
                    'is_default' => true,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ],
            );

            $categoryIds = DB::table('categories')->pluck('id', 'slug');

            $products = [
                [
                    'category_id' => $categoryIds['computacion'],
                    'name' => 'Laptop Lenovo IdeaPad',
                    'slug' => 'laptop-lenovo-ideapad',
                    'description' => 'Laptop para trabajo, estudio y actividades cotidianas.',
                    'price' => 14999.00,
                    'stock' => 8,
                    'is_featured' => true,
                ],
                [
                    'category_id' => $categoryIds['computacion'],
                    'name' => 'Mouse Logitech M185',
                    'slug' => 'mouse-logitech-m185',
                    'description' => 'Mouse inalámbrico compacto para uso diario.',
                    'price' => 400.00,
                    'stock' => 25,
                    'is_featured' => true,
                ],
                [
                    'category_id' => $categoryIds['hogar'],
                    'name' => 'Ventilador de mesa',
                    'slug' => 'ventilador-de-mesa',
                    'description' => 'Ventilador compacto con tres velocidades.',
                    'price' => 899.00,
                    'stock' => 12,
                    'is_featured' => false,
                ],
                [
                    'category_id' => $categoryIds['ropa'],
                    'name' => 'Camisa artesanal',
                    'slug' => 'camisa-artesanal',
                    'description' => 'Camisa ligera elaborada por productores de la región.',
                    'price' => 650.00,
                    'stock' => 6,
                    'is_featured' => false,
                ],
            ];

            foreach ($products as $product) {
                DB::table('products')->updateOrInsert(
                    ['slug' => $product['slug']],
                    [
                        'seller_id' => $sellerId,
                        'category_id' => $product['category_id'],
                        'name' => $product['name'],
                        'description' => $product['description'],
                        'price' => $product['price'],
                        'stock' => $product['stock'],
                        'status' => 'published',
                        'is_featured' => $product['is_featured'],
                        'published_at' => $timestamp,
                        'created_at' => $timestamp,
                        'updated_at' => $timestamp,
                        'deleted_at' => null,
                    ],
                );
            }

            $productIds = DB::table('products')->pluck('id', 'slug');

            $productImages = [
                'laptop-lenovo-ideapad' => [
                    'drive_file_id' => '1-HHOd_Bw6TvQnNUCE1xg86ESsI53lg98',
                    'alt_text' => 'Laptop Lenovo IdeaPad',
                ],
                'mouse-logitech-m185' => [
                    'drive_file_id' => '1HPa6-STYdDwsVYnJRLdTphAw6bkob7JO',
                    'alt_text' => 'Mouse Logitech M185',
                ],
                'ventilador-de-mesa' => [
                    'drive_file_id' => '1RreToEq9HdgNSw8mF6SVz6s0ZNqr0CAA',
                    'alt_text' => 'Ventilador de mesa',
                ],
                'camisa-artesanal' => [
                    'drive_file_id' => '1OMucMFtrk5KLZipyWTLKSCZ3vfA8dCCt',
                    'alt_text' => 'Camisa artesanal',
                ],
            ];

            foreach ($productImages as $productSlug => $image) {
                DB::table('product_images')->updateOrInsert(
                    ['drive_file_id' => $image['drive_file_id']],
                    [
                        'product_id' => $productIds[$productSlug],
                        'url' => route('product-images.show', $image['drive_file_id']),
                        'alt_text' => $image['alt_text'],
                        'position' => 0,
                        'is_primary' => true,
                        'created_at' => $timestamp,
                        'updated_at' => $timestamp,
                    ],
                );
            }

            DB::table('carts')->updateOrInsert(
                ['user_id' => $buyerId],
                [
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ],
            );

            $cartId = DB::table('carts')->where('user_id', $buyerId)->value('id');

            DB::table('cart_items')->updateOrInsert(
                [
                    'cart_id' => $cartId,
                    'product_id' => $productIds['ventilador-de-mesa'],
                ],
                [
                    'quantity' => 2,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ],
            );

            DB::table('orders')->updateOrInsert(
                ['order_number' => 'EBR-20260812-0001'],
                [
                    'buyer_id' => $buyerId,
                    'status' => 'confirmed',
                    'subtotal' => 15799.00,
                    'shipping_cost' => 0,
                    'total' => 15799.00,
                    'currency' => 'MXN',
                    'placed_at' => $timestamp,
                    'cancelled_at' => null,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ],
            );

            $orderId = DB::table('orders')
                ->where('order_number', 'EBR-20260812-0001')
                ->value('id');

            DB::table('order_addresses')->updateOrInsert(
                ['order_id' => $orderId],
                [
                    'recipient_name' => 'Carlos Comprador',
                    'phone' => '3111000003',
                    'street' => 'Avenida México',
                    'exterior_number' => '125',
                    'interior_number' => null,
                    'neighborhood' => 'Centro',
                    'postal_code' => '63000',
                    'municipality' => 'Tepic',
                    'state' => 'Nayarit',
                    'country' => 'Mexico',
                    'references' => 'Casa con portón color gris.',
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ],
            );

            $orderItems = [
                [
                    'product_id' => $productIds['laptop-lenovo-ideapad'],
                    'product_name' => 'Laptop Lenovo IdeaPad',
                    'unit_price' => 14999.00,
                    'quantity' => 1,
                    'subtotal' => 14999.00,
                ],
                [
                    'product_id' => $productIds['mouse-logitech-m185'],
                    'product_name' => 'Mouse Logitech M185',
                    'unit_price' => 400.00,
                    'quantity' => 2,
                    'subtotal' => 800.00,
                ],
            ];

            foreach ($orderItems as $item) {
                DB::table('order_items')->updateOrInsert(
                    [
                        'order_id' => $orderId,
                        'product_id' => $item['product_id'],
                    ],
                    [
                        'seller_id' => $sellerId,
                        'product_name' => $item['product_name'],
                        'unit_price' => $item['unit_price'],
                        'quantity' => $item['quantity'],
                        'subtotal' => $item['subtotal'],
                        'created_at' => $timestamp,
                        'updated_at' => $timestamp,
                    ],
                );
            }

            DB::table('order_status_histories')->updateOrInsert(
                [
                    'order_id' => $orderId,
                    'new_status' => 'confirmed',
                ],
                [
                    'changed_by' => $adminId,
                    'previous_status' => 'pending',
                    'note' => 'Pedido confirmado como dato de prueba.',
                    'created_at' => $timestamp,
                ],
            );
        });
    }
}
