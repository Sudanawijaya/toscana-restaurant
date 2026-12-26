@extends('layouts.admin')
@section('title', 'Menu | Admin Toscana')
@section('heading', 'Menu')
@section('actions')<a class="btn" href="{{ route('admin.menu.create') }}">Tambah menu</a>@endsection

@section('content')
    @forelse($categories as $category)
        <section>
            <h2>{{ $category->name }}</h2>
            @if($category->items->isEmpty())
                <p class="empty">Belum ada isi. <a href="{{ route('admin.menu.create', ['kategori' => $category->id]) }}">Tambah ke {{ $category->name }}</a></p>
            @else
                <div class="table-wrap">
                    <table>
                        <thead><tr><th class="thumb"><span class="sr-only">Foto</span></th><th>Nama</th><th class="num">Harga</th><th>Tampil</th><th></th></tr></thead>
                        <tbody>
                            @foreach($category->items as $item)
                                <tr @class(['is-off' => ! $item->is_available])>
                                    <td class="thumb">@if($item->imageUrl())<img src="{{ $item->imageUrl() }}" alt="" width="48" height="48" loading="lazy">@endif</td>
                                    <td><b>{{ $item->name }}</b><br><span class="mute">{{ $item->description }}</span></td>
                                    <td class="num">{{ $item->formattedPrice() }}</td>
                                    <td>{{ $item->is_available ? ($item->is_featured ? 'Menu dan beranda' : 'Menu') : 'Disembunyikan' }}</td>
                                    <td class="row-actions">
                                        <a href="{{ route('admin.menu.edit', $item) }}">Ubah</a>
                                        <form method="post" action="{{ route('admin.menu.destroy', $item) }}" data-confirm="Hapus {{ $item->name }} dari menu?">@csrf @method('delete')<button class="link">Hapus</button></form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    @empty
        <p class="empty">Buat <a href="{{ route('admin.categories.index') }}">kategori</a> dulu, lalu isi menunya.</p>
    @endforelse
@endsection
