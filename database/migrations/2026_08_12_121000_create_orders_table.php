<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('buyer_id')->constrained('users')->restrictOnDelete();
            $table->string('order_number', 30)->unique();
            $table->string('status', 20)->default('pending');
            $table->decimal('subtotal', 12, 2);
            $table->decimal('shipping_cost', 12, 2)->default(0);
            $table->decimal('total', 12, 2);
            $table->char('currency', 3)->default('MXN');
            $table->timestamp('placed_at');
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();

            $table->index(['buyer_id', 'created_at']);
            $table->index(['status', 'placed_at']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement(<<<'SQL'
            ALTER TABLE orders
            ADD CONSTRAINT orders_status_check
            CHECK (status IN ('pending', 'confirmed', 'preparing', 'shipped', 'delivered', 'cancelled'))
        SQL);
            DB::statement(<<<'SQL'
            ALTER TABLE orders
            ADD CONSTRAINT orders_amounts_check
            CHECK (
                subtotal >= 0
                AND shipping_cost >= 0
                AND total = subtotal + shipping_cost
            )
        SQL);
            DB::statement(<<<'SQL'
            ALTER TABLE orders
            ADD CONSTRAINT orders_currency_check
            CHECK (currency = 'MXN')
        SQL);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
