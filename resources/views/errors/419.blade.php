@extends('layouts.site')
@section('title', 'Sesi sudah berakhir | Toscana Restaurant')

@section('content')
    <div class="wrap page narrow oops">
        <h1>Sesi sudah berakhir</h1>
        <p>Muat ulang halaman sebelumnya, lalu coba lagi.</p>
        <a class="btn" href="{{ route('home') }}">Ke beranda</a>
    </div>
@endsection
