<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Mengisi foto untuk hidangan bawaan yang masih kosong. Foto yang sudah ada tidak diubah. */
return new class extends Migration
{
    private const PHOTOS = [
        'Rustic Harvest Pizza' => 'rustic-harvest', 'Lasagne' => 'lasagne', 'Savory Deluxe Burger' => 'savory-deluxe',
        'Sandwich a la Maison' => 'sandwich', 'Greek Salad' => 'greek-salad', 'Opu Fish' => 'opu-fish',
        'Citrus Chill Cocktail' => 'citrus-chill', 'Hemingway Daiquiri' => 'hemingway', 'Jack Rose Cocktail' => 'jack-rose',
        'Sangaree' => 'sangaree', 'Punch Mocktail' => 'punch', 'Watermelon Sake Cocktail' => 'watermelon',
        'Berry Delight' => 'berry-delight', 'Matcha Serenity' => 'matcha-serenity', 'Matcha Eclat' => 'matcha-eclat',
        'Tenderberry Bliss' => 'tenderberry', 'Chocolate Temptation' => 'chocolate', 'Berry Bliss Waffles' => 'waffles',
    ];

    public function up(): void
    {
        foreach (self::PHOTOS as $name => $file) {
            DB::table('menu_items')->where('name', $name)->whereNull('image')
                ->update(['image' => "assets/img/menu/$file.jpg"]);
        }
    }

    public function down(): void
    {
    }
};
