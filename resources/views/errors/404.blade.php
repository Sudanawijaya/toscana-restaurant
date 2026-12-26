@extends('layouts.site')
@section('title', 'Halaman tidak ditemukan | Toscana Restaurant')

@section('content')
    <div class="wrap page narrow oops">
        <h1>Halaman tidak ditemukan</h1>
        <p>Alamatnya mungkin berubah atau salah ketik.</p>
        <a class="btn" href="{{ route('home') }}">Ke beranda</a>
    </div>
@endsection
