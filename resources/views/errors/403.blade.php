@extends('layouts.site')
@section('title', 'Halaman ini khusus admin | Toscana Restaurant')

@section('content')
    <div class="wrap page narrow oops">
        <h1>Halaman ini khusus admin</h1>
        <p>Akun Anda tidak punya akses ke sini.</p>
        <a class="btn" href="{{ route('home') }}">Ke beranda</a>
    </div>
@endsection
