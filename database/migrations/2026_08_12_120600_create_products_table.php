<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('name', 150);
            $table->string('slug', 180)->unique();
            $table->text('description');
            $table->decimal('price', 12, 2);
            $table->integer('stock')->default(0);
            $table->string('status', 20)->default('draft');
            $table->boolean('is_featured')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['category_id', 'status']);
            $table->index(['seller_id', 'status']);
            $table->index(['status', 'is_featured']);
            $table->index('price');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement(<<<'SQL'
            ALTER TABLE products
            ADD CONSTRAINT products_price_check
            CHECK (price >= 0)
        SQL);
            DB::statement(<<<'SQL'
            ALTER TABLE products
            ADD CONSTRAINT products_stock_check
            CHECK (stock >= 0)
        SQL);
            DB::statement(<<<'SQL'
            ALTER TABLE products
            ADD CONSTRAINT products_status_check
            CHECK (status IN ('draft', 'published', 'inactive'))
        SQL);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
