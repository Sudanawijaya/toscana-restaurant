@extends('layouts.admin')
@section('title', 'Pengguna | Admin Toscana')
@section('heading', $user->name)

@section('content')
    <form class="sheet" method="post" action="{{ route('admin.users.update', $user) }}">
        @csrf @method('put')
        <div class="cols">
            <x-field name="name" label="Nama" :value="$user->name" required />
            <x-field name="username" label="Nama pengguna" :value="$user->username" required />
        </div>
        <div class="cols">
            <x-field name="email" label="Email" type="email" :value="$user->email" required />
            <x-field name="phone" label="Nomor telepon" type="tel" :value="$user->phone" />
        </div>
        <x-field name="role" label="Peran" hint="Admin bisa membuka seluruh panel ini.">
            <select id="role" name="role"><option value="customer" @selected(old('role', $user->role) === 'customer')>Tamu</option><option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option></select>
        </x-field>
        <div class="form-actions"><button class="btn">Simpan pengguna</button><a href="{{ route('admin.users.index') }}">Batal</a></div>
    </form>
@endsection
