<?php

namespace Tests\Feature;

use App\Models\MenuItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuPhotoTest extends TestCase
{
    use RefreshDatabase;

    public function test_semua_menu_bawaan_punya_foto_yang_ada_berkasnya(): void
    {
        $this->seed();

        foreach (MenuItem::all() as $item) {
            $this->assertNotNull($item->image, "$item->name belum berfoto");
            $this->assertFileExists(public_path($item->image));
        }
        $this->assertSame(MenuItem::count(), MenuItem::distinct()->count('image'));
    }

    public function test_pembaruan_mengisi_foto_kosong_tanpa_mengubah_foto_lain(): void
    {
        $this->seed();
        MenuItem::where('name', 'Matcha Serenity')->update(['image' => null]);
        MenuItem::where('name', 'Lasagne')->update(['image' => 'uploads/menu/punya-admin.jpg']);

        (require database_path('migrations/2026_12_27_020000_fill_missing_menu_photos.php'))->up();

        $this->assertSame('assets/img/menu/matcha-serenity.jpg', MenuItem::firstWhere('name', 'Matcha Serenity')->image);
        $this->assertSame('uploads/menu/punya-admin.jpg', MenuItem::firstWhere('name', 'Lasagne')->image);
    }
}
