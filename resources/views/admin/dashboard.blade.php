@extends('layouts.admin')
@section('title', 'Hari ini | Admin Toscana')
@section('heading', $day->isToday() ? 'Hari ini' : $day->translatedFormat('l, j F'))
@section('actions')
    <a class="btn" href="{{ route('admin.reservations.create') }}">Catat reservasi</a>
@endsection

@section('content')
    @if($defaultPassword)
        <p class="flash flash-error">Akun ini masih memakai sandi bawaan. <a href="{{ route('account.edit') }}">Ganti sandinya sekarang</a>.</p>
    @endif

    @error('dining_table_id')<p class="flash flash-error" role="alert">{{ $message }}</p>@enderror

    <dl class="tiles">
        <div><dt>Reservasi {{ $day->isToday() ? 'hari ini' : $day->translatedFormat('j F') }}</dt><dd>{{ $bookingCount }}</dd></div>
        <div><dt>Tamu {{ $day->isToday() ? 'hari ini' : $day->translatedFormat('j F') }}</dt><dd>{{ $guestCount }}</dd></div>
        <div><dt>Menunggu konfirmasi</dt><dd>{{ $pendingCount }}</dd></div>
        <div><dt>Reservasi mendatang</dt><dd>{{ $upcomingCount }}</dd></div>
        <div><dt>Menu aktif</dt><dd>{{ $menuCount }}</dd></div>
    </dl>

    <div class="day-bar">
        <h2>Pemakaian meja, {{ $day->translatedFormat('l j F Y') }}</h2>
        <nav aria-label="Ganti hari">
            <a href="{{ route('admin.dashboard', ['tanggal' => $day->subDay()->toDateString()]) }}">Hari sebelumnya</a>
            @unless($day->isToday())<a href="{{ route('admin.dashboard') }}">Hari ini</a>@endunless
            <a href="{{ route('admin.dashboard', ['tanggal' => $day->addDay()->toDateString()]) }}">Hari berikutnya</a>
        </nav>
    </div>

    <section class="timeline" aria-label="Pemakaian meja per jam" tabindex="0">
        <div class="timeline-inner">
            <div class="tl-row tl-hours" aria-hidden="true">
                <span></span>
                <div>
                    @for($hour = $open; $hour->lt($close); $hour = $hour->addHour())
                        <span style="left: {{ round($open->diffInMinutes($hour) / $minutes * 100, 3) }}%">{{ $hour->format('H') }}</span>
                    @endfor
                </div>
            </div>
            @forelse($tables as $table)
                <div class="tl-row">
                    <span class="tl-table">Meja {{ $table->number }} <small>{{ $table->capacity }} kursi</small></span>
                    <div class="tl-track" style="--hours: {{ $minutes / 60 }}">
                        @foreach($bookings->get($table->id, []) as $booking)
                            @php
                                $left = max(0, $open->diffInMinutes($booking->starts_at, false) / $minutes * 100);
                                $right = min(100, $open->diffInMinutes($booking->ends_at, false) / $minutes * 100);
                            @endphp
                            <a class="tl-booking is-{{ $booking->status->value }}" href="{{ route('admin.reservations.edit', $booking) }}"
                                style="left: {{ round($left, 3) }}%; width: {{ round(max(3, $right - $left), 3) }}%"
                                title="{{ $booking->starts_at->format('H.i') }}, {{ $booking->name }}, {{ $booking->guests }} orang, {{ $booking->status->label() }}">
                                <b>{{ $booking->name }}</b> {{ $booking->guests }}
                            </a>
                        @endforeach
                        @if($day->isToday() && now()->between($open, $close))
                            <i class="tl-now" style="left: {{ round($open->diffInMinutes(now()) / $minutes * 100, 3) }}%"></i>
                        @endif
                    </div>
                </div>
            @empty
                <p class="empty">Belum ada meja. <a href="{{ route('admin.tables.create') }}">Tambah meja</a></p>
            @endforelse
        </div>
    </section>
    <p class="legend"><span class="key key-pending"></span>Menunggu <span class="key key-confirmed"></span>Dikonfirmasi <span class="key key-completed"></span>Selesai</p>

    <section>
        <h2>Menunggu konfirmasi @if($pendingCount)<span class="count">{{ $pendingCount }}</span>@endif</h2>
        @if($pending->isEmpty())
            <p class="empty">Semua reservasi sudah ditangani.</p>
        @else
            <ul class="queue">
                @foreach($pending as $reservation)
                    <li>
                        <span class="queue-when">{{ $reservation->starts_at->translatedFormat('D, j M') }} <b>{{ $reservation->starts_at->format('H.i') }}</b></span>
                        <span><b>{{ $reservation->name }}</b><br>Meja {{ $reservation->table->number }}, {{ $reservation->guests }} orang, {{ $reservation->phone }}@if($reservation->notes)<br><em>{{ $reservation->notes }}</em>@endif</span>
                        <span class="queue-actions">
                            <form method="post" action="{{ route('admin.reservations.status', $reservation) }}">@csrf @method('patch')<button class="btn btn-small">Konfirmasi</button><input type="hidden" name="status" value="confirmed"></form>
                            <form method="post" action="{{ route('admin.reservations.status', $reservation) }}" data-confirm="Tolak reservasi {{ $reservation->name }}?">@csrf @method('patch')<input type="hidden" name="status" value="cancelled"><button class="btn btn-quiet btn-small">Tolak</button></form>
                        </span>
                    </li>
                @endforeach
            </ul>
            @if($pendingCount > $pending->count())<p><a href="{{ route('admin.reservations.index', ['status' => 'pending']) }}">Lihat semua yang menunggu</a></p>@endif
        @endif
    </section>
@endsection
