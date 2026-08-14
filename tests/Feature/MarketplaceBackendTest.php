<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\ProductStatus;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use App\Services\GoogleDriveService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class MarketplaceBackendTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        $googleDrive = \Mockery::mock(GoogleDriveService::class);
        $googleDrive->shouldReceive('isConnected')->andReturnTrue();
        $googleDrive->shouldReceive('uploadProductImages')->andReturnNull();
        $googleDrive->shouldReceive('replaceProductImages')->andReturnNull();
        $this->app->instance(GoogleDriveService::class, $googleDrive);
    }

    public function test_user_can_log_in_with_valid_credentials(): void
    {
        $this->post('/acceder', ['email' => 'comprador@bazar.test', 'password' => 'Password123!'])->assertRedirect('/');
        $this->assertAuthenticated();
    }

    public function test_login_is_limited_to_three_attempts_per_minute(): void
    {
        foreach (range(1, 3) as $attempt) {
            $this->post('/acceder', ['email' => 'intruso@bazar.test', 'password' => 'Incorrecta123']);
        }

        $this->post('/acceder', ['email' => 'intruso@bazar.test', 'password' => 'Incorrecta123'])
            ->assertSessionHasErrors('email');
    }

    public function test_authenticated_user_can_log_out(): void
    {
        $buyer = User::query()->where('email', 'comprador@bazar.test')->firstOrFail();
        $this->actingAs($buyer)->post('/salir')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_buyer_cannot_access_seller_product_form(): void
    {
        $buyer = User::query()->where('email', 'comprador@bazar.test')->firstOrFail();
        $this->actingAs($buyer)->get('/vendedor/productos/crear')->assertForbidden();
    }

    public function test_seller_can_create_a_product_with_a_valid_image(): void
    {
        $seller = User::query()->where('email', 'vendedor@bazar.test')->firstOrFail();
        $response = $this->actingAs($seller)->post('/vendedor/productos', [
            'name' => 'Audífonos inalámbricos',
            'category_id' => Category::query()->where('slug', 'electronica')->value('id'),
            'description' => 'Audífonos de prueba con batería recargable.',
            'price' => 1299.90,
            'stock' => 10,
            'status' => 'published',
            'images' => [UploadedFile::fake()->create('audifonos.webp', 300, 'image/webp')],
        ]);

        $product = Product::query()->where('name', 'Audífonos inalámbricos')->firstOrFail();
        $response->assertRedirect(route('seller.products.edit', $product));
        $this->assertSame($seller->id, $product->seller_id);
    }

    public function test_seller_can_correct_pause_and_mark_own_product_as_sold_out_without_creating_another(): void
    {
        $seller = User::query()->where('email', 'vendedor@bazar.test')->firstOrFail();
        $product = Product::query()->where('seller_id', $seller->id)->firstOrFail();
        $originalId = $product->id;
        $originalSlug = $product->slug;
        $productCount = Product::withTrashed()->count();

        $this->actingAs($seller)->put(route('seller.products.update', $product), [
            'name' => 'Nombre corregido por el vendedor',
            'category_id' => $product->category_id,
            'description' => 'Descripción corregida sin crear una publicación duplicada.',
            'price' => 875.50,
            'stock' => 0,
            'status' => 'inactive',
        ])->assertRedirect();

        $product->refresh();

        $this->assertSame($originalId, $product->id);
        $this->assertSame($originalSlug, $product->slug);
        $this->assertSame('Nombre corregido por el vendedor', $product->name);
        $this->assertSame(0, $product->stock);
        $this->assertSame(ProductStatus::Inactive, $product->status);
        $this->assertSame($productCount, Product::withTrashed()->count());
    }

    public function test_seller_cannot_modify_another_sellers_product(): void
    {
        $owner = User::query()->where('email', 'vendedor@bazar.test')->firstOrFail();
        $otherSeller = User::factory()->create(['role_id' => $owner->role_id]);
        $product = Product::query()->where('seller_id', $owner->id)->firstOrFail();

        $this->actingAs($otherSeller)->put(route('seller.products.update', $product), [
            'name' => 'Intento no autorizado',
            'category_id' => $product->category_id,
            'description' => $product->description,
            'price' => $product->price,
            'stock' => 0,
            'status' => 'inactive',
        ])->assertForbidden();

        $this->assertNotSame('Intento no autorizado', $product->fresh()->name);
    }

    public function test_demo_products_keep_only_drive_references_in_postgresql(): void
    {
        $this->assertSame(4, ProductImage::query()->count());
        $this->assertDatabaseHas('product_images', [
            'product_id' => Product::query()->where('slug', 'camisa-artesanal')->value('id'),
            'drive_file_id' => '1OMucMFtrk5KLZipyWTLKSCZ3vfA8dCCt',
            'is_primary' => true,
        ]);
    }

    public function test_product_image_is_served_with_a_safe_content_type(): void
    {
        $image = ProductImage::query()->firstOrFail();
        $googleDrive = \Mockery::mock(GoogleDriveService::class);
        $googleDrive->shouldReceive('download')->once()->with($image->drive_file_id)->andReturn([
            'content' => 'fake-jpeg-content',
            'mimeType' => 'image/jpeg',
        ]);
        $this->app->instance(GoogleDriveService::class, $googleDrive);

        $this->get(route('product-images.show', $image))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/jpeg')
            ->assertHeader('X-Content-Type-Options', 'nosniff');
    }

    public function test_unavailable_drive_image_returns_a_visual_fallback(): void
    {
        $image = ProductImage::query()->firstOrFail();
        $googleDrive = \Mockery::mock(GoogleDriveService::class);
        $googleDrive->shouldReceive('download')->once()->andThrow(new \RuntimeException('Drive unavailable'));
        $this->app->instance(GoogleDriveService::class, $googleDrive);

        $this->get(route('product-images.show', $image))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/svg+xml; charset=UTF-8')
            ->assertHeader('X-Product-Image-Fallback', 'true')
            ->assertSee('Imagen temporalmente no disponible', false);
    }

    public function test_replacing_images_changes_references_without_position_conflicts(): void
    {
        $product = Product::query()->where('slug', 'laptop-lenovo-ideapad')->with('category')->firstOrFail();
        $previousFileId = $product->images()->firstOrFail()->drive_file_id;
        $googleDrive = \Mockery::mock(GoogleDriveService::class)->makePartial()->shouldAllowMockingProtectedMethods();
        $googleDrive->shouldReceive('uploadFiles')->once()->andReturn([
            ['drive_file_id' => 'new-drive-file-id', 'position' => 0],
        ]);
        $googleDrive->shouldReceive('deleteDriveFiles')->once()->with([$previousFileId]);

        $googleDrive->replaceProductImages($product, [UploadedFile::fake()->image('replacement.jpg')]);

        $this->assertDatabaseMissing('product_images', ['drive_file_id' => $previousFileId]);
        $this->assertDatabaseHas('product_images', [
            'product_id' => $product->id,
            'drive_file_id' => 'new-drive-file-id',
            'position' => 0,
            'is_primary' => true,
        ]);
    }

    public function test_seller_publication_rate_has_a_short_and_clear_limit(): void
    {
        $seller = User::query()->where('email', 'vendedor@bazar.test')->firstOrFail();
        $categoryId = Category::query()->where('slug', 'electronica')->value('id');

        foreach (range(1, 3) as $number) {
            $this->actingAs($seller)->post('/vendedor/productos', [
                'name' => "Producto rápido {$number}", 'category_id' => $categoryId,
                'description' => 'Producto válido para comprobar el límite.', 'price' => 100,
                'stock' => 2, 'status' => 'draft',
                'images' => [UploadedFile::fake()->create("producto-{$number}.webp", 100, 'image/webp')],
            ])->assertRedirect();
        }

        $this->actingAs($seller)->post('/vendedor/productos', [
            'name' => 'Producto bloqueado', 'category_id' => $categoryId,
            'description' => 'Este intento debe recibir una respuesta clara.', 'price' => 100,
            'stock' => 2, 'status' => 'draft',
            'images' => [UploadedFile::fake()->create('bloqueado.webp', 100, 'image/webp')],
        ])->assertSessionHas('error');

        $this->assertDatabaseMissing('products', ['name' => 'Producto bloqueado']);
    }

    public function test_category_position_is_assigned_by_the_backend(): void
    {
        $admin = User::query()->where('email', 'admin@bazar.test')->firstOrFail();
        $expectedPosition = (int) Category::query()->max('position') + 1;

        $this->actingAs($admin)->post('/administracion/categorias', [
            'name' => 'Mascotas', 'description' => 'Artículos para mascotas.',
            'icon' => 'bi-paw', 'is_active' => true,
        ])->assertRedirect();

        $this->assertDatabaseHas('categories', ['slug' => 'mascotas', 'position' => $expectedPosition]);
    }

    public function test_buyer_can_generate_an_order_and_only_seller_is_notified(): void
    {
        $buyer = User::query()->where('email', 'comprador@bazar.test')->firstOrFail();
        $address = $buyer->addresses()->firstOrFail();
        $cartItem = CartItem::query()->whereHas('cart', fn ($query) => $query->where('user_id', $buyer->id))->firstOrFail();
        $stockBefore = $cartItem->product->stock;
        $response = $this->actingAs($buyer)->post('/pedidos', ['address_id' => $address->id]);
        $order = Order::query()->latest('id')->firstOrFail();

        $response->assertRedirect(route('orders.show', $order));
        $this->assertSame(OrderStatus::Pending, $order->status);
        $this->assertSame($stockBefore - $cartItem->quantity, $cartItem->product()->first()->stock);
        $this->assertDatabaseHas('notifications', ['notifiable_id' => $order->items()->value('seller_id')]);
        $this->assertDatabaseMissing('notifications', ['notifiable_id' => $buyer->id]);
    }

    public function test_seller_can_update_order_status_and_admin_cannot(): void
    {
        $admin = User::query()->where('email', 'admin@bazar.test')->firstOrFail();
        $order = Order::query()->firstOrFail();
        $seller = User::query()->findOrFail($order->items()->value('seller_id'));

        $this->actingAs($admin)->patch(route('seller.orders.status.update', $order), ['status' => 'preparing'])->assertForbidden();
        $this->actingAs($seller)->patch(route('seller.orders.status.update', $order), ['status' => 'preparing', 'note' => 'En preparación.'])->assertRedirect();

        $this->assertSame(OrderStatus::Preparing, $order->fresh()->status);
        $this->assertDatabaseHas('notifications', ['notifiable_id' => $order->buyer_id]);

        $buyer = User::query()->findOrFail($order->buyer_id);
        $notification = $buyer->unreadNotifications()->firstOrFail();
        $this->actingAs($buyer)->get(route('notifications.show', $notification))->assertRedirect();
        $this->assertNotNull($notification->fresh()->read_at);
    }
}
