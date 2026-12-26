@extends('layouts.site')
@section('title', 'Atur ulang sandi | Toscana Restaurant')

@section('content')
    <x-auth>
        <h1>Lupa sandi</h1>
        <p class="auth-lead">Tulis email akun Anda. Kami kirimkan tautan untuk membuat sandi baru.</p>
        <form method="post" action="{{ route('password.email') }}">
            @csrf
            <x-field name="email" label="Email" type="email" required autocomplete="email" autofocus />
            <button class="btn btn-wide">Kirim tautan</button>
        </form>
        <p class="auth-alt"><a href="{{ route('login') }}">Kembali ke halaman masuk</a></p>
    </x-auth>
@endsection
