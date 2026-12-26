@extends('layouts.admin')
@section('title', 'Pengguna | Admin Toscana')
@section('heading', 'Pengguna')

@section('content')
    <form class="filters" method="get">
        <input type="search" name="q" value="{{ $term }}" placeholder="Nama, nama pengguna, atau email" aria-label="Cari pengguna">
        <button class="btn btn-quiet">Cari</button>
        @if($term)<a href="{{ route('admin.users.index') }}">Hapus pencarian</a>@endif
    </form>
    @if($users->isEmpty())
        <p class="empty">Tidak ada pengguna yang cocok.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead><tr><th>Nama</th><th>Kontak</th><th>Peran</th><th class="num">Reservasi</th><th></th></tr></thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td><b>{{ $user->name }}</b><br><span class="mute">{{ $user->username }}</span></td>
                            <td>{{ $user->email }}@if($user->phone)<br>{{ $user->phone }}@endif</td>
                            <td>{{ $user->isAdmin() ? 'Admin' : 'Tamu' }}</td>
                            <td class="num">{{ $user->reservations_count }}</td>
                            <td class="row-actions">
                                <a href="{{ route('admin.users.edit', $user) }}">Ubah</a>
                                @unless($user->is(auth()->user()))
                                    <form method="post" action="{{ route('admin.users.destroy', $user) }}" data-confirm="Hapus akun {{ $user->name }}? Riwayat reservasinya tetap tersimpan.">@csrf @method('delete')<button class="link">Hapus</button></form>
                                @endunless
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $users->links() }}
    @endif
@endsection
