@extends('layouts.site')
@section('title', 'Menu | Toscana Restaurant')

@section('content')
    <div class="wrap page">
        <h1>Menu</h1>
        @if($categories->isNotEmpty())
            <div class="menu-bar">
                <nav aria-label="Kategori menu">@foreach($categories as $category)<a href="#{{ $category->slug }}">{{ $category->name }}</a>@endforeach</nav>
                <label class="menu-search" hidden><x-icon name="search" /><span class="sr-only">Cari menu</span><input type="search" placeholder="Cari, misalnya pizza" data-menu-search></label>
            </div>
            <p class="menu-none" role="status" data-menu-none></p>
        @endif

        @forelse($categories as $category)
            <section class="course" id="{{ $category->slug }}">
                <h2>{{ $category->name }}</h2>
                <ul class="dishes">
                    @foreach($category->items as $item)<li id="menu-{{ $item->id }}"><x-dish :item="$item" /></li>@endforeach
                </ul>
            </section>
        @empty
            <p>Menu sedang kami perbarui. Silakan hubungi kami untuk pilihan hari ini.</p>
        @endforelse

        <div class="after-menu">
            <p>Punya alergi atau pantangan? Tuliskan di kolom catatan saat memesan meja, atau beri tahu pelayan kami.</p>
            <a class="btn" href="{{ route('reservations.create') }}">Pesan meja</a>
        </div>
    </div>
@endsection
