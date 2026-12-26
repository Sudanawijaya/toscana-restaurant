<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dining_tables', function (Blueprint $table) {
            $table->id();
            $table->string('number', 10)->unique();
            $table->unsignedTinyInteger('capacity');
            $table->string('area', 60)->default('Ruang utama');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('code', 12)->unique();
            // Kosong jika reservasi dicatat admin dari telepon atau tamu langsung.
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('dining_table_id')->constrained()->restrictOnDelete();
            $table->string('name', 100);
            $table->string('phone', 25);
            $table->unsignedTinyInteger('guests');
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->string('notes', 500)->nullable();
            $table->string('status', 20)->default('pending');
            $table->timestamps();

            $table->index(['dining_table_id', 'starts_at', 'ends_at']);
            $table->index(['starts_at', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
        Schema::dropIfExists('dining_tables');
    }
};
