@extends('layouts.site')
@section('title', 'Akun | Toscana Restaurant')

@section('content')
    <div class="wrap page narrow account">
        <h1>Akun saya</h1>
        <div class="account-exit">
            @if($user->isAdmin())<a class="btn btn-quiet" href="{{ route('admin.dashboard') }}">Panel admin</a>@endif
            <a class="btn btn-quiet" href="{{ route('reservations.index') }}">Reservasi saya</a>
            <form method="post" action="{{ route('logout') }}">@csrf<button class="btn btn-quiet">Keluar</button></form>
        </div>
        <form method="post" action="{{ route('account.update') }}">
            @csrf @method('put')
            <h2>Data diri</h2>
            <x-field name="name" label="Nama" :value="$user->name" required autocomplete="name" />
            <x-field name="email" label="Email" type="email" :value="$user->email" required autocomplete="email" />
            <x-field name="phone" label="Nomor telepon" type="tel" :value="$user->phone" autocomplete="tel" />
            <button class="btn">Simpan data</button>
        </form>
        <form method="post" action="{{ route('account.password') }}">
            @csrf @method('put')
            <h2>Ganti sandi</h2>
            <x-field name="current_password" label="Sandi saat ini" type="password" required autocomplete="current-password" />
            <x-field name="password" label="Sandi baru" type="password" required autocomplete="new-password" hint="Paling pendek 8 karakter." />
            <x-field name="password_confirmation" label="Ulangi sandi baru" type="password" required autocomplete="new-password" />
            <button class="btn">Ganti sandi</button>
        </form>
    </div>
@endsection
