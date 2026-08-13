<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('state_id')->constrained()->restrictOnDelete();
            $table->string('label', 40)->default('Principal');
            $table->string('recipient_name', 120);
            $table->string('phone', 10);
            $table->string('street', 120);
            $table->string('exterior_number', 15);
            $table->string('interior_number', 15)->nullable();
            $table->string('neighborhood', 100);
            $table->char('postal_code', 5);
            $table->string('municipality', 100);
            $table->string('country', 30)->default('Mexico');
            $table->text('references')->nullable();
            $table->boolean('is_default')->default(false);
            $table->timestamps();

            $table->index(['user_id', 'is_default']);
            $table->index(['state_id', 'municipality']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement(<<<'SQL'
            ALTER TABLE addresses
            ADD CONSTRAINT addresses_phone_format_check
            CHECK (phone ~ '^[0-9]{10}$')
        SQL);
            DB::statement(<<<'SQL'
            ALTER TABLE addresses
            ADD CONSTRAINT addresses_postal_code_format_check
            CHECK (postal_code ~ '^[0-9]{5}$')
        SQL);
            DB::statement(<<<'SQL'
            ALTER TABLE addresses
            ADD CONSTRAINT addresses_country_check
            CHECK (country = 'Mexico')
        SQL);
            DB::statement(<<<'SQL'
            CREATE UNIQUE INDEX addresses_one_default_per_user
            ON addresses (user_id)
            WHERE is_default = true
        SQL);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};
