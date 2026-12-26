<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            // Satu reservasi yang sudah selesai hanya bisa diberi satu ulasan.
            $table->foreignId('reservation_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('name', 100);
            $table->unsignedTinyInteger('rating');
            $table->string('body', 400);
            $table->boolean('is_published')->default(false)->index();
            $table->timestamps();
        });

        // Lengkapi foto menu bawaan yang sebelumnya kosong. Foto pilihan admin tidak ditimpa.
        foreach (['Greek Salad' => 'greek-salad', 'Opu Fish' => 'opu-fish'] as $name => $file) {
            DB::table('menu_items')->where('name', $name)->whereNull('image')
                ->update(['image' => "assets/img/menu/$file.jpg"]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
