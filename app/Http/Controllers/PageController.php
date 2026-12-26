<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\DiningTable;
use App\Models\MenuItem;
use App\Models\Review;
use App\Services\ReservationService;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class PageController extends Controller
{
    /** Foto galeri: nama file di public/assets/img => keterangan. */
    public const GALLERY = [
        'ruang' => 'Ruang utama dan dapur terbuka',
        'api' => 'Wajan menyala di dapur',
        'spritz' => 'Citrus Chill dituang di meja',
        'pizza' => 'Rustic Harvest Pizza',
        'meja-panjang' => 'Makan siang ramai-ramai',
        'kursi' => 'Meja yang sudah disiapkan',
        'piring' => 'Piring pertama malam itu',
        'cokelat' => 'Chocolate Temptation',
        'talenan' => 'Menyiapkan bahan',
        'bersulang' => 'Bersulang',
        'iga' => 'Papan panggangan untuk dibagi',
        'kue-raspberi' => 'Tenderberry Bliss',
        'bar' => 'Tiga gelas di bar',
        'ruang-malam' => 'Ruang privat',
        'salad' => 'Greek Salad',
        'pagi' => 'Pagi di dekat jendela',
    ];

    public function home(ReservationService $service): View
    {
        $items = $this->categories()->flatMap->items;
        $featured = $items->where('is_featured', true);
        $suggested = $service->suggested();
        [$start, $end] = $service->range($suggested->toDateString(), $suggested->format('H:i'));

        return view('home', [
            // Diatur admin lewat centang "Tampilkan di beranda".
            'favorites' => ($featured->isNotEmpty() ? $featured : $items)->take(5),
            'menuCount' => $items->count(),
            // Beranda tetap terbuka walau migrasi tabel ulasan belum dijalankan.
            'reviews' => rescue(fn () => Review::where('is_published', true)->latest()->take(3)->get(), collect(), false),
            'floor' => DiningTable::where('is_active', true)->byNumber()->get(),
            'free' => DiningTable::availableFor($start, $end, 1)->pluck('id'),
            'slots' => $service->slots(),
            'suggested' => $suggested,
            'openStatus' => $service->openStatus(),
        ]);
    }

    public function menu(): View
    {
        return view('menu', ['categories' => $this->categories()]);
    }

    public function about(): View
    {
        return view('about', [
            'tableCount' => DiningTable::where('is_active', true)->count(),
            'seatCount' => DiningTable::where('is_active', true)->sum('capacity'),
            'menuCount' => MenuItem::where('is_available', true)->count(),
        ]);
    }

    public function gallery(): View
    {
        return view('gallery', ['gallery' => self::GALLERY]);
    }

    public function contact(): View
    {
        return view('contact');
    }

    private function categories(): Collection
    {
        return Category::with(['items' => fn ($q) => $q->where('is_available', true)])
            ->orderBy('sort_order')->get()
            ->filter(fn (Category $category) => $category->items->isNotEmpty())->values();
    }
}
