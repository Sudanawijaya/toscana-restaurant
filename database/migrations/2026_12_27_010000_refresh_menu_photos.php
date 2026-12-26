<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Menyesuaikan foto menu bawaan. Foto yang diunggah admin tidak disentuh. */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('menu_items')->where('name', 'Lasagne')->whereNull('image')
            ->update(['image' => 'assets/img/menu/lasagne.jpg']);

        DB::table('menu_items')->where('image', 'assets/img/menu/matcha-serenity.jpg')->update(['image' => null]);

        DB::table('menu_items')->where('description', 'Kue lapis matcha dengan krim ringan.')
            ->update(['description' => 'Kue matcha lembut dengan isian krim.']);
    }

    public function down(): void
    {
    }
};
