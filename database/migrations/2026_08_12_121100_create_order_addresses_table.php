<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('recipient_name', 120);
            $table->string('phone', 10);
            $table->string('street', 120);
            $table->string('exterior_number', 15);
            $table->string('interior_number', 15)->nullable();
            $table->string('neighborhood', 100);
            $table->char('postal_code', 5);
            $table->string('municipality', 100);
            $table->string('state', 50);
            $table->string('country', 30)->default('Mexico');
            $table->text('references')->nullable();
            $table->timestamps();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement(<<<'SQL'
            ALTER TABLE order_addresses
            ADD CONSTRAINT order_addresses_phone_format_check
            CHECK (phone ~ '^[0-9]{10}$')
        SQL);
            DB::statement(<<<'SQL'
            ALTER TABLE order_addresses
            ADD CONSTRAINT order_addresses_postal_code_format_check
            CHECK (postal_code ~ '^[0-9]{5}$')
        SQL);
            DB::statement(<<<'SQL'
            ALTER TABLE order_addresses
            ADD CONSTRAINT order_addresses_country_check
            CHECK (country = 'Mexico')
        SQL);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('order_addresses');
    }
};
