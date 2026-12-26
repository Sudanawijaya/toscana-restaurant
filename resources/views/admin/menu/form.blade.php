@extends('layouts.admin')
@section('title', 'Menu | Admin Toscana')
@section('heading', $item->exists ? $item->name : 'Tambah menu')

@section('content')
    <form class="sheet" method="post" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.menu.update', $item) : route('admin.menu.store') }}">
        @csrf
        @if($item->exists) @method('put') @endif
        <x-field name="name" label="Nama" :value="$item->name" required maxlength="100" />
        <x-field name="description" label="Deskripsi"><textarea id="description" name="description" rows="2" maxlength="255">{{ old('description', $item->description) }}</textarea></x-field>
        <div class="cols">
            <x-field name="category_id" label="Kategori">
                <select id="category_id" name="category_id" required>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', $item->category_id) == $category->id)>{{ $category->name }}</option>@endforeach</select>
            </x-field>
            <x-field name="price" label="Harga (rupiah)" type="number" min="0" step="500" :value="$item->price" required hint="Tulis angka saja, misalnya 95000." />
            <x-field name="sort_order" label="Urutan" type="number" min="0" :value="$item->sort_order ?? 0" />
        </div>
        <x-field name="photo" label="Foto" hint="JPG, PNG, atau WebP. Paling besar 2 MB, sebaiknya persegi.">
            <img class="preview" id="photo-preview" src="{{ $item->imageUrl() }}" alt="" width="120" height="120" @if(! $item->imageUrl()) hidden @endif>
            <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" data-preview="photo-preview">
        </x-field>
        @if($item->image)<label class="check"><input type="checkbox" name="remove_photo" value="1"> Hapus foto ini</label>@endif
        <label class="check"><input type="checkbox" name="is_available" value="1" @checked(old('_token') ? old('is_available') : $item->is_available)> Tersedia dan tampil di menu</label>
        <label class="check"><input type="checkbox" name="is_featured" value="1" @checked(old('_token') ? old('is_featured') : $item->is_featured)> Tampilkan di beranda</label>
        <div class="form-actions"><button class="btn">Simpan menu</button><a href="{{ route('admin.menu.index') }}">Batal</a></div>
    </form>
@endsection
