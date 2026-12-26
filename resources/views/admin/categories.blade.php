@extends('layouts.admin')
@section('title', 'Kategori | Admin Toscana')
@section('heading', 'Kategori')

@section('content')
    @if($errors->any())<p class="flash flash-error" role="alert">{{ $errors->first() }}</p>@endif
    <div class="table-wrap">
        <table>
            <thead><tr><th>Nama</th><th>Urutan</th><th class="num">Isi</th><th></th></tr></thead>
            <tbody>
                @foreach($categories as $category)
                    <tr>
                        <td><input form="cat-{{ $category->id }}" name="name" value="{{ $category->name }}" aria-label="Nama kategori" required maxlength="60"></td>
                        <td><input class="short" form="cat-{{ $category->id }}" name="sort_order" type="number" min="0" value="{{ $category->sort_order }}" aria-label="Urutan"></td>
                        <td class="num">{{ $category->items_count }} menu</td>
                        <td class="row-actions">
                            <form id="cat-{{ $category->id }}" method="post" action="{{ route('admin.categories.update', $category) }}">@csrf @method('put')<button class="link">Simpan</button></form>
                            <form method="post" action="{{ route('admin.categories.destroy', $category) }}" data-confirm="Hapus kategori {{ $category->name }}?">@csrf @method('delete')<button class="link">Hapus</button></form>
                        </td>
                    </tr>
                @endforeach
                <tr>
                    <td><input form="cat-new" name="name" placeholder="Kategori baru" aria-label="Nama kategori baru" required maxlength="60"></td>
                    <td><input class="short" form="cat-new" name="sort_order" type="number" min="0" value="{{ $categories->max('sort_order') + 1 }}" aria-label="Urutan"></td>
                    <td></td>
                    <td class="row-actions"><form id="cat-new" method="post" action="{{ route('admin.categories.store') }}">@csrf<button class="btn btn-small">Tambah</button></form></td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection
