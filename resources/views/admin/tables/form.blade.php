@extends('layouts.admin')
@section('title', 'Meja | Admin Toscana')
@section('heading', $table->exists ? "Meja {$table->number}" : 'Tambah meja')

@section('content')
    <form class="sheet" method="post" action="{{ $table->exists ? route('admin.tables.update', $table) : route('admin.tables.store') }}">
        @csrf
        @if($table->exists) @method('put') @endif
        <div class="cols">
            <x-field name="number" label="Nomor meja" :value="$table->number" required maxlength="10" />
            <x-field name="capacity" label="Jumlah kursi" type="number" min="1" max="20" :value="$table->capacity" required />
        </div>
        <x-field name="area" label="Area" :value="$table->area" required maxlength="60" list="areas" hint="Meja dikelompokkan menurut area di halaman reservasi." />
        <datalist id="areas">@foreach($areas as $area)<option value="{{ $area }}">@endforeach</datalist>
        <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('_token') ? old('is_active') : $table->is_active)> Bisa dipesan tamu</label>
        <div class="form-actions"><button class="btn">Simpan meja</button><a href="{{ route('admin.tables.index') }}">Batal</a></div>
    </form>
@endsection
