<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('previous_status', 20)->nullable();
            $table->string('new_status', 20);
            $table->string('note', 255)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['order_id', 'created_at']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement(<<<'SQL'
            ALTER TABLE order_status_histories
            ADD CONSTRAINT order_status_histories_previous_status_check
            CHECK (
                previous_status IS NULL
                OR previous_status IN ('pending', 'confirmed', 'preparing', 'shipped', 'delivered', 'cancelled')
            )
        SQL);
            DB::statement(<<<'SQL'
            ALTER TABLE order_status_histories
            ADD CONSTRAINT order_status_histories_new_status_check
            CHECK (new_status IN ('pending', 'confirmed', 'preparing', 'shipped', 'delivered', 'cancelled'))
        SQL);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('order_status_histories');
    }
};
