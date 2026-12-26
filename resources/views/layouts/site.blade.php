@extends('layouts.base')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/site.css') }}?v={{ filemtime(public_path('assets/css/site.css')) }}">
@endpush

@section('layout')
    @php
        $hours = str_replace(':', '.', config('toscana.open')).' sampai '.str_replace(':', '.', config('toscana.close'));
        $tel = preg_replace('/[^+\d]/', '', config('toscana.phone'));
        $pages = ['home' => 'Beranda', 'menu' => 'Menu', 'gallery' => 'Galeri', 'about' => 'Tentang', 'contact' => 'Kontak'];
        $current = fn (string ...$names) => request()->routeIs(...$names) ? 'aria-current=page' : '';
    @endphp
    <header class="top">
        <div class="wrap top-row">
            <a class="brand" href="{{ route('home') }}" aria-label="Toscana, ke beranda"><x-mark />Toscana</a>
            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="nav"><x-icon name="bars" /><span class="sr-only">Buka navigasi</span></button>
            <nav class="top-nav" id="nav" aria-label="Utama">
                @foreach($pages as $route => $label)<a href="{{ route($route) }}" {{ $current($route) }}>{{ $label }}</a>@endforeach
            </nav>
            <div class="top-end">
                @auth
                    <details class="account-menu">
                        <summary><x-icon name="user" />{{ Str::limit(Str::words(auth()->user()->name, 1, ''), 14) }}</summary>
                        <div>
                            @if(auth()->user()->isAdmin())<a href="{{ route('admin.dashboard') }}">Panel admin</a>@endif
                            <a href="{{ route('reservations.index') }}">Reservasi saya</a>
                            <a href="{{ route('account.edit') }}">Akun saya</a>
                            <form method="post" action="{{ route('logout') }}">@csrf<button>Keluar</button></form>
                        </div>
                    </details>
                @else
                    <a class="top-login" href="{{ route('login') }}">Masuk</a>
                @endauth
                <a class="btn" href="{{ route('reservations.create') }}">Pesan meja</a>
            </div>
        </div>
    </header>

    <main id="isi">
        @if(session('success') || session('error'))<div class="wrap flash-wrap">@include('partials.flash')</div>@endif
        @yield('content')
    </main>

    <x-hills />
    <footer class="foot">
        <div class="wrap foot-row">
            <div>
                <p class="brand"><x-mark />Toscana</p>
                <p>{{ config('toscana.address') }}</p>
                <p>Buka setiap hari, {{ $hours }} WITA</p>
            </div>
            <nav aria-label="Halaman">
                @foreach($pages as $route => $label)<a href="{{ route($route) }}">{{ $label }}</a>@endforeach
            </nav>
            <nav aria-label="Reservasi dan akun">
                <a href="{{ route('reservations.create') }}">Pesan meja</a>
                <a href="{{ route('reservations.index') }}">Reservasi saya</a>
                @guest<a href="{{ route('register') }}">Buat akun</a>@else<a href="{{ route('account.edit') }}">Akun saya</a>@endguest
            </nav>
            <nav aria-label="Hubungi kami">
                <a href="https://wa.me/{{ config('toscana.whatsapp') }}" target="_blank" rel="noopener">WhatsApp</a>
                <a href="tel:{{ $tel }}">{{ config('toscana.phone') }}</a>
                <a href="mailto:{{ config('toscana.email') }}">{{ config('toscana.email') }}</a>
                <a href="{{ config('toscana.maps_url') }}" target="_blank" rel="noopener">Petunjuk arah</a>
            </nav>
        </div>
    </footer>

    {{-- Navigasi bawah di ponsel, mudah dijangkau jempol. --}}
    <nav class="dock" aria-label="Pintasan">
        <a href="{{ route('home') }}" {{ $current('home') }}><x-icon name="home" />Beranda</a>
        <a href="{{ route('menu') }}" {{ $current('menu') }}><x-icon name="menu" />Menu</a>
        <a href="{{ route('reservations.create') }}" {{ $current('reservations.create') }}><x-icon name="calendar" />Pesan meja</a>
        @auth
            <a href="{{ route('reservations.index') }}" {{ $current('reservations.index') }}><x-icon name="clock" />Reservasi</a>
            <a href="{{ route('account.edit') }}" {{ $current('account.edit') }}><x-icon name="user" />Akun</a>
        @else
            <a href="{{ route('login') }}" {{ $current('login', 'register', 'password.*') }}><x-icon name="user" />Masuk</a>
        @endauth
    </nav>

    <dialog class="lightbox" id="lightbox" aria-label="Foto">
        <figure><img src="data:," alt=""><figcaption></figcaption></figure>
        <div class="lightbox-bar">
            <button type="button" class="btn btn-quiet" data-step="-1">Sebelumnya</button>
            <button type="button" class="btn btn-quiet" data-step="1">Berikutnya</button>
            <form method="dialog"><button class="btn">Tutup</button></form>
        </div>
    </dialog>
@endsection
