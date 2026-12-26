@extends('layouts.admin')
@section('title', 'Reservasi | Admin Toscana')
@section('heading', 'Reservasi')
@section('actions')<a class="btn" href="{{ route('admin.reservations.create') }}">Catat reservasi</a>@endsection

@section('content')
    <form class="filters" method="get">
        <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Nama, telepon, atau kode" aria-label="Cari">
        <input type="date" name="tanggal" value="{{ $filters['tanggal'] ?? '' }}" aria-label="Tanggal">
        <select name="status" aria-label="Status">
            <option value="">Semua status</option>
            @foreach($statuses as $status)<option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>@endforeach
        </select>
        <button class="btn btn-quiet">Terapkan</button>
        @if(array_filter($filters))<a href="{{ route('admin.reservations.index') }}">Hapus filter</a>@endif
    </form>
    @error('dining_table_id')<p class="flash flash-error" role="alert">{{ $message }}</p>@enderror

    @if($reservations->isEmpty())
        <p class="empty">Tidak ada reservasi yang cocok.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead><tr><th>Waktu</th><th>Tamu</th><th>Meja</th><th class="num">Orang</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @foreach($reservations as $reservation)
                        <tr>
                            <td>{{ $reservation->starts_at->translatedFormat('D, j M Y') }}<br><b>{{ $reservation->starts_at->format('H.i') }}</b></td>
                            <td><b>{{ $reservation->name }}</b> <small>{{ $reservation->code }}</small><br>{{ $reservation->phone }}@if($reservation->notes)<br><em>{{ Str::limit($reservation->notes, 80) }}</em>@endif</td>
                            <td>{{ $reservation->table->number }}</td>
                            <td class="num">{{ $reservation->guests }}</td>
                            <td>
                                <form method="post" action="{{ route('admin.reservations.status', $reservation) }}">
                                    @csrf @method('patch')
                                    <select class="status-select status-{{ $reservation->status->value }}" name="status" data-autosubmit aria-label="Status {{ $reservation->code }}">
                                        @foreach($statuses as $status)<option value="{{ $status->value }}" @selected($reservation->status === $status)>{{ $status->label() }}</option>@endforeach
                                    </select>
                                    <noscript><button>Simpan</button></noscript>
                                </form>
                            </td>
                            <td class="row-actions"><a href="{{ route('admin.reservations.edit', $reservation) }}">Ubah</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $reservations->links() }}
    @endif
@endsection
