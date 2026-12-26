<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\DiningTable;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Aman dijalankan berulang: data yang sudah ada tidak digandakan atau ditimpa. */
    public function run(): void
    {
        if (! User::where('role', 'admin')->exists()) {
            $admin = new User([
                'name' => 'Admin Toscana',
                'username' => 'admin',
                'email' => 'admin@toscana.test',
                'password' => 'toscana-admin',
            ]);
            $admin->role = 'admin';
            $admin->save();
        }

        if (! DiningTable::exists()) {
            foreach ([
                ['1', 2, 'Ruang utama'], ['2', 2, 'Ruang utama'], ['3', 4, 'Ruang utama'],
                ['4', 4, 'Ruang utama'], ['5', 6, 'Ruang utama'],
                ['6', 2, 'Dekat jendela'], ['7', 2, 'Dekat jendela'], ['8', 4, 'Dekat jendela'],
                ['9', 8, 'Ruang privat'],
            ] as [$number, $capacity, $area]) {
                DiningTable::create(compact('number', 'capacity', 'area'));
            }
        }

        if (! Category::exists()) {
            $this->menu();
        }
    }

    // Nama hidangan dari website lama. Harga rupiah adalah contoh, ubah lewat panel admin.
    private function menu(): void
    {
        $menu = [
            'Makanan' => [
                ['Rustic Harvest Pizza', 'Sayur musiman, keju artisan, dan sedikit minyak truffle di atas adonan panggangan kayu.', 125000, 'rustic-harvest', true],
                ['Lasagne', 'Daging cincang, saus tomat, dan keju, dipanggang berlapis.', 98000, 'lasagne', true],
                ['Savory Deluxe Burger', 'Daging sapi pilihan, keju leleh, dan saus racikan dapur dalam roti panggang.', 89000, 'savory-deluxe', false],
                ['Sandwich a la Maison', 'Roti panggang, sayuran segar, tomat, mayones, dan irisan daging.', 65000, 'sandwich', true],
                ['Greek Salad', 'Tomat, paprika hijau, timun, bawang, zaitun, dan keju feta.', 58000, 'greek-salad', false],
                ['Opu Fish', 'Ikan dengan sayuran, saus tomat, dan rempah.', 110000, 'opu-fish', false],
            ],
            'Minuman' => [
                ['Citrus Chill Cocktail', 'Jeruk segar dan es. Ringan, cocok untuk membuka malam.', 75000, 'citrus-chill', false],
                ['Hemingway Daiquiri', 'Rum putih, jus grapefruit, maraschino, dan jeruk nipis.', 95000, 'hemingway', false],
                ['Jack Rose Cocktail', 'Applejack, grenadine, dan lemon. Manis asamnya seimbang.', 95000, 'jack-rose', false],
                ['Sangaree', 'Rum tua, anggur merah, jus jeruk, dan sejumput pala.', 98000, 'sangaree', true],
                ['Punch Mocktail', 'Jeruk, beri, dan buah tropis. Tanpa alkohol.', 48000, 'punch', false],
                ['Watermelon Sake Cocktail', 'Sake dan semangka segar.', 98000, 'watermelon', false],
            ],
            'Penutup' => [
                ['Berry Delight', 'Puding lembut dengan buah beri.', 45000, 'berry-delight', false],
                ['Matcha Serenity', 'Puding matcha yang halus dan tidak terlalu manis.', 45000, 'matcha-serenity', false],
                ['Matcha Eclat', 'Kue matcha lembut dengan isian krim.', 52000, 'matcha-eclat', true],
                ['Tenderberry Bliss', 'Kue krim stroberi dengan alas renyah.', 55000, 'tenderberry', false],
                ['Chocolate Temptation', 'Kue cokelat pekat berisi krim cokelat dan stroberi.', 58000, 'chocolate', false],
                ['Berry Bliss Waffles', 'Wafel hangat, beri segar, cokelat, dan daun mint.', 62000, 'waffles', true],
            ],
        ];

        foreach (array_keys($menu) as $position => $name) {
            $category = Category::create(['name' => $name, 'sort_order' => $position + 1]);
            foreach ($menu[$name] as $index => [$item, $description, $price, $image, $featured]) {
                $category->items()->create([
                    'name' => $item,
                    'description' => $description,
                    'price' => $price,
                    'image' => $image ? "assets/img/menu/$image.jpg" : null,
                    'is_featured' => $featured,
                    'sort_order' => $index + 1,
                ]);
            }
        }
    }
}
