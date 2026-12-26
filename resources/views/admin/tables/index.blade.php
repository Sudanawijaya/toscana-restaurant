@extends('layouts.admin')
@section('title', 'Meja | Admin Toscana')
@section('heading', 'Meja')
@section('actions')<a class="btn" href="{{ route('admin.tables.create') }}">Tambah meja</a>@endsection

@section('content')
    @if($tables->isEmpty())
        <p class="empty">Belum ada meja, jadi tamu belum bisa memesan.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead><tr><th>Meja</th><th>Area</th><th class="num">Kursi</th><th class="num">Reservasi mendatang</th><th>Dibuka</th><th></th></tr></thead>
                <tbody>
                    @foreach($tables as $table)
                        <tr @class(['is-off' => ! $table->is_active])>
                            <td><b>{{ $table->number }}</b></td>
                            <td>{{ $table->area }}</td>
                            <td class="num">{{ $table->capacity }}</td>
                            <td class="num">{{ $table->upcoming_count }}</td>
                            <td>{{ $table->is_active ? 'Ya' : 'Tidak' }}</td>
                            <td class="row-actions">
                                <a href="{{ route('admin.tables.edit', $table) }}">Ubah</a>
                                <form method="post" action="{{ route('admin.tables.destroy', $table) }}" data-confirm="Hapus meja {{ $table->number }}?">@csrf @method('delete')<button class="link">Hapus</button></form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
