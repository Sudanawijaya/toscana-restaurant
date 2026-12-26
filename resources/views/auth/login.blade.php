@extends('layouts.site')
@section('title', 'Masuk | Toscana Restaurant')

@section('content')
    <x-auth>
        <h1>Masuk</h1>
        <form method="post" action="{{ route('login') }}">
            @csrf
            <x-field name="login" label="Email atau nama pengguna" required autocomplete="username" autofocus />
            <x-field name="password" label="Sandi" type="password" required autocomplete="current-password" />
            <label class="check"><input type="checkbox" name="remember" value="1"> Tetap masuk di perangkat ini</label>
            <button class="btn btn-wide">Masuk</button>
        </form>
        <p class="auth-alt"><a href="{{ route('password.request') }}">Lupa sandi?</a></p>
        <p class="auth-alt">Belum punya akun? <a href="{{ route('register') }}">Buat akun</a></p>
    </x-auth>
@endsection
