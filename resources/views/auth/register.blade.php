@extends('layouts.site')
@section('title', 'Buat akun | Toscana Restaurant')

@section('content')
    <x-auth>
        <h1>Buat akun</h1>
        <form method="post" action="{{ route('register') }}">
            @csrf
            <x-field name="name" label="Nama" required autocomplete="name" autofocus />
            <x-field name="email" label="Email" type="email" required autocomplete="email" placeholder="nama@email.com" />
            <x-field name="password" label="Buat sandi" type="password" required autocomplete="new-password" hint="Paling pendek 8 karakter." />
            <button class="btn btn-wide">Buat akun</button>
        </form>
        <p class="auth-alt">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
    </x-auth>
@endsection
