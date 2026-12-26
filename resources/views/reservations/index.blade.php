@extends('layouts.site')
@section('title', 'Reservasi saya | Toscana Restaurant')

@section('content')
    <div class="wrap page narrow">
        <div class="block-head">
            <h1>Reservasi saya</h1>
            @if($upcoming->isNotEmpty())<a href="{{ route('reservations.create') }}">Pesan meja lagi</a>@endif
        </div>
        @if($errors->any())<p class="flash flash-error" role="alert">{{ $errors->first() }}</p>@endif

        @forelse($upcoming as $reservation)
            <article class="ticket">
                <div class="ticket-when">
                    <span>{{ $reservation->starts_at->translatedFormat('l') }}</span>
                    <strong>{{ $reservation->starts_at->translatedFormat('j F') }}</strong>
                    <span>pukul {{ $reservation->starts_at->format('H.i') }}</span>
                </div>
                <div class="ticket-body">
                    <x-status :status="$reservation->status" />
                    <h2>Meja {{ $reservation->table->number }} untuk {{ $reservation->guests }} orang</h2>
                    <p>{{ $reservation->table->area }}, atas nama {{ $reservation->name }}. Kode {{ $reservation->code }}.</p>
                    <p class="hint">
                        @if($reservation->status === App\Enums\ReservationStatus::Pending) Meja sudah kami tahan. Status di sini berubah setelah kami konfirmasi.
                        @else Sampai jumpa. Sebutkan nama atau kode Anda saat datang. @endif
                    </p>
                    @if($reservation->notes)<p class="hint">Catatan: {{ $reservation->notes }}</p>@endif
                    @if($reservation->canBeCancelledByGuest())
                        <form method="post" action="{{ route('reservations.cancel', $reservation) }}" data-confirm="Batalkan reservasi {{ $reservation->code }}? Meja akan dibuka untuk tamu lain." data-confirm-label="Ya, batalkan">
                            @csrf @method('patch')
                            <button class="link">Batalkan reservasi</button>
                        </form>
                    @endif
                </div>
            </article>
        @empty
            <div class="empty">
                <p>Belum ada reservasi mendatang.</p>
                <a class="btn" href="{{ route('reservations.create') }}">Pesan meja</a>
            </div>
        @endforelse

        @if($past->isNotEmpty())
            <h2 class="history-title">Riwayat</h2>
            <ul class="history">
                @foreach($past as $reservation)
                    <li>
                        <span>{{ $reservation->starts_at->translatedFormat('j F Y, H.i') }}</span><span>Meja {{ $reservation->table->number }}, {{ $reservation->guests }} orang</span><x-status :status="$reservation->status" />
                        @if($canReview && $reservation->review)
                            <p class="own-review"><x-stars :rating="$reservation->review->rating" /> {{ $reservation->review->body }}</p>
                        @elseif($canReview && $reservation->status === App\Enums\ReservationStatus::Completed)
                            <details class="write-review">
                                <summary>Tulis ulasan</summary>
                                <form method="post" action="{{ route('reviews.store', $reservation) }}">
                                    @csrf
                                    <fieldset class="rate"><legend>Berapa bintang?</legend>@for($n = 5; $n >= 1; $n--)<input type="radio" id="r{{ $reservation->id }}-{{ $n }}" name="rating" value="{{ $n }}" required><label for="r{{ $reservation->id }}-{{ $n }}"><span class="sr-only">{{ $n }} bintang</span>★</label>@endfor</fieldset>
                                    <div class="field"><label for="body-{{ $reservation->id }}">Bagaimana makan Anda?</label><textarea id="body-{{ $reservation->id }}" name="body" rows="3" minlength="10" maxlength="400" required></textarea></div>
                                    <button class="btn">Kirim ulasan</button>
                                </form>
                            </details>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection
