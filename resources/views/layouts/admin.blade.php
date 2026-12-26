@extends('layouts.base')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}?v={{ filemtime(public_path('assets/css/admin.css')) }}">
@endpush

@section('layout')
    <div class="shell">
        <header class="side">
            <a class="side-brand" href="{{ route('admin.dashboard') }}"><x-mark />Toscana</a>
            <nav aria-label="Panel admin">
                @foreach([
                    ['admin.dashboard', 'admin.dashboard', 'Hari ini'],
                    ['admin.reservations.index', 'admin.reservations.*', 'Reservasi'],
                    ['admin.menu.index', 'admin.menu.*', 'Menu'],
                    ['admin.categories.index', 'admin.categories.*', 'Kategori'],
                    ['admin.tables.index', 'admin.tables.*', 'Meja'],
                    ['admin.reviews.index', 'admin.reviews.*', 'Ulasan'],
                    ['admin.users.index', 'admin.users.*', 'Pengguna'],
                ] as [$route, $pattern, $label])
                    <a href="{{ route($route) }}" @if(request()->routeIs($pattern)) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>
            <div class="side-end">
                <a href="{{ route('home') }}">Lihat website</a>
                <a href="{{ route('account.edit') }}">{{ auth()->user()->name }}</a>
                <form method="post" action="{{ route('logout') }}">@csrf<button class="link">Keluar</button></form>
            </div>
        </header>
        <main id="isi">
            <div class="page-head">
                <h1>@yield('heading')</h1>
                <div class="page-actions">@yield('actions')</div>
            </div>
            @include('partials.flash')
            @yield('content')
        </main>
    </div>
@endsection
