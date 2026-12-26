@extends('layouts.admin')
@section('title', 'Reservasi | Admin Toscana')
@section('heading', $reservation->exists ? "Ubah {$reservation->code}" : 'Catat reservasi')

@section('content')
    <form class="sheet" method="post" action="{{ $reservation->exists ? route('admin.reservations.update', $reservation) : route('admin.reservations.store') }}">
        @csrf
        @if($reservation->exists) @method('put') @endif
        <div class="cols">
            <x-field name="date" label="Tanggal" type="date" :value="$reservation->starts_at->toDateString()" required />
            <x-field name="time" label="Jam">
                <select id="time" name="time">@foreach($slots as $slot)<option value="{{ $slot }}" @selected(old('time', $reservation->starts_at->format('H:i')) === $slot)>{{ str_replace(':', '.', $slot) }}</option>@endforeach</select>
            </x-field>
            <x-field name="guests" label="Jumlah tamu" type="number" min="1" max="20" :value="$reservation->guests" required />
        </div>
        <x-field name="dining_table_id" label="Meja">
            <select id="dining_table_id" name="dining_table_id" required>
                <option value="">Pilih meja</option>
                @foreach($tables->groupBy('area') as $area => $group)
                    <optgroup label="{{ $area }}">@foreach($group as $table)<option value="{{ $table->id }}" @selected(old('dining_table_id', $reservation->dining_table_id) == $table->id)>Meja {{ $table->number }}, {{ $table->capacity }} kursi</option>@endforeach</optgroup>
                @endforeach
            </select>
        </x-field>
        <div class="cols">
            <x-field name="name" label="Nama tamu" :value="$reservation->name" required />
            <x-field name="phone" label="Nomor telepon" type="tel" :value="$reservation->phone" required />
        </div>
        <x-field name="notes" label="Catatan"><textarea id="notes" name="notes" rows="3" maxlength="500">{{ old('notes', $reservation->notes) }}</textarea></x-field>
        <x-field name="status" label="Status">
            <select id="status" name="status">@foreach($statuses as $status)<option value="{{ $status->value }}" @selected(old('status', $reservation->status->value) === $status->value)>{{ $status->label() }}</option>@endforeach</select>
        </x-field>
        <div class="form-actions"><button class="btn">Simpan reservasi</button><a href="{{ route('admin.reservations.index') }}">Batal</a></div>
    </form>
    @if($reservation->exists)
        <form class="danger" method="post" action="{{ route('admin.reservations.destroy', $reservation) }}" data-confirm="Hapus reservasi {{ $reservation->code }} secara permanen? Untuk tamu yang batal, cukup ubah statusnya.">@csrf @method('delete')<button class="link">Hapus permanen</button></form>
    @endif
@endsection
