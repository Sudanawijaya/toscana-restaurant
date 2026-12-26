@extends('layouts.site')
@section('title', 'Sandi baru | Toscana Restaurant')

@section('content')
    <x-auth>
        <h1>Sandi baru</h1>
        <form method="post" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <x-field name="email" label="Email" type="email" :value="$email" required autocomplete="email" />
            <x-field name="password" label="Sandi baru" type="password" required autocomplete="new-password" hint="Paling pendek 8 karakter." />
            <x-field name="password_confirmation" label="Ulangi sandi baru" type="password" required autocomplete="new-password" />
            <button class="btn btn-wide">Simpan sandi</button>
        </form>
    </x-auth>
@endsection
