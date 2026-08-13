<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->unsignedBigInteger('views_count')->default(0)->after('is_featured');
            $table->unsignedBigInteger('sales_count')->default(0)->after('views_count');
            $table->index(['sales_count', 'views_count']);
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->dropIndex(['sales_count', 'views_count']);
            $table->dropColumn(['views_count', 'sales_count']);
        });
    }
};
