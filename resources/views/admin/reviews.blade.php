@extends('layouts.admin')
@section('title', 'Ulasan | Admin Toscana')
@section('heading', 'Ulasan')

@section('content')
    @if($reviews->isEmpty())
        <p class="empty">Belum ada ulasan. Tamu bisa menulisnya setelah reservasinya ditandai selesai.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead><tr><th>Tamu</th><th>Ulasan</th><th>Tampil</th><th></th></tr></thead>
                <tbody>
                    @foreach($reviews as $review)
                        <tr>
                            <td><b>{{ $review->name }}</b><br><span class="mute">{{ $review->reservation->code }}</span></td>
                            <td><x-stars :rating="$review->rating" /><br>{{ $review->body }}</td>
                            <td>{{ $review->is_published ? 'Ya' : 'Belum' }}</td>
                            <td class="row-actions">
                                <form method="post" action="{{ route('admin.reviews.update', $review) }}">@csrf @method('put')<input type="hidden" name="is_published" value="{{ $review->is_published ? 0 : 1 }}"><button class="link">{{ $review->is_published ? 'Sembunyikan' : 'Tampilkan' }}</button></form>
                                <form method="post" action="{{ route('admin.reviews.destroy', $review) }}" data-confirm="Hapus ulasan dari {{ $review->name }}?">@csrf @method('delete')<button class="link">Hapus</button></form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $reviews->links() }}
    @endif
@endsection
