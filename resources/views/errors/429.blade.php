@extends('layouts.site')
@section('title', 'Terlalu banyak percobaan | Toscana Restaurant')

@section('content')
    <div class="wrap page narrow oops">
        <h1>Terlalu banyak percobaan</h1>
        <p>Tunggu sebentar sebelum mencoba lagi.</p>
        <a class="btn" href="{{ route('home') }}">Ke beranda</a>
    </div>
@endsection
