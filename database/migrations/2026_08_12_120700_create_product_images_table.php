<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('drive_file_id', 150)->unique();
            $table->text('url');
            $table->string('alt_text', 180)->nullable();
            $table->smallInteger('position')->default(0);
            $table->boolean('is_primary')->default(false);
            $table->timestamps();

            $table->unique(['product_id', 'position']);
            $table->index(['product_id', 'is_primary']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement(<<<'SQL'
            ALTER TABLE product_images
            ADD CONSTRAINT product_images_position_check
            CHECK (position >= 0)
        SQL);
            DB::statement(<<<'SQL'
            CREATE UNIQUE INDEX product_images_one_primary_per_product
            ON product_images (product_id)
            WHERE is_primary = true
        SQL);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('product_images');
    }
};
