@extends('layouts.site')
@section('title', 'Pesan meja | Toscana Restaurant')

@section('content')
    @php $anyFree = $tables !== null && $tables->flatten()->contains('is_free', true); @endphp
    <div class="wrap page booking">
        <h1>Pesan meja</h1>
        <ol class="progress" aria-label="Langkah pemesanan">
            <li @if(! $anyFree) aria-current="step" @else class="is-done" @endif>Waktu</li>
            <li @if($anyFree) aria-current="step" @endif>Meja</li>
            <li @if($anyFree) aria-current="step" @endif>Data diri</li>
        </ol>

        @include('partials.ask', ['guests' => $search['guests'], 'date' => $search['date'], 'time' => $search['time'], 'button' => $tables === null ? 'Cari meja' : 'Ubah waktu'])
        @if($searchError)<p class="flash flash-error" role="alert">{{ $searchError }}</p>@endif

        @if($tables !== null && ! $anyFree)
            <section class="full" id="pilih-meja">
                <h2>Penuh pada jam ini</h2>
                <p>Tidak ada meja kosong untuk {{ $search['guests'] }} orang pada {{ $start->translatedFormat('l, j F') }} pukul {{ $start->format('H.i') }}.</p>
                @if($alternatives)
                    <p>Hari itu masih ada meja pada jam berikut:</p>
                    <ul class="other-times">
                        @foreach($alternatives as $slot)<li><a class="btn btn-quiet" href="{{ route('reservations.create', ['guests' => $search['guests'], 'date' => $search['date'], 'time' => $slot]) }}#pilih-meja">{{ str_replace(':', '.', $slot) }}</a></li>@endforeach
                    </ul>
                @else
                    <p>Coba tanggal lain, atau <a href="https://wa.me/{{ config('toscana.whatsapp') }}" target="_blank" rel="noopener">tanya kami lewat WhatsApp</a>.</p>
                @endif
            </section>
        @elseif($tables !== null)
            <form method="{{ auth()->check() ? 'post' : 'get' }}" action="{{ auth()->check() ? route('reservations.store') : route('reservations.create') }}" class="booking-form" id="pilih-meja">
                @auth @csrf @endauth
                @foreach(['date', 'time', 'guests'] as $key)<input type="hidden" name="{{ $key }}" value="{{ $search[$key] }}">@endforeach

                <div class="floor">
                    <h2>Pilih meja</h2>
                    <p>Yang paling pas untuk {{ $search['guests'] }} orang sudah kami pilihkan. Ketuk meja lain untuk mengganti.</p>
                    @error('dining_table_id')<p class="flash flash-error" role="alert">{{ $message }}</p>@enderror
                    @error('time')<p class="flash flash-error" role="alert">{{ $message }}</p>@enderror

                    @foreach($tables as $area => $group)
                        <fieldset>
                            <legend>{{ $area }}</legend>
                            <div class="tables">
                                @foreach($group as $table)
                                    <label class="table-pick {{ $table->is_free ? '' : 'is-taken' }}">
                                        <input type="radio" name="dining_table_id" value="{{ $table->id }}" required data-label="Meja {{ $table->number }}, {{ $area }}"
                                            @disabled(! $table->is_free) @checked($table->id === $picked)>
                                        <x-seats :count="$table->capacity" />
                                        <span class="table-name">Meja {{ $table->number }}</span>
                                        <span class="table-info">
                                            @if($table->is_free) {{ $table->capacity }} kursi
                                            @elseif($table->capacity < $search['guests']) Hanya {{ $table->capacity }} kursi
                                            @else Sudah dipesan @endif
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                    @endforeach
                </div>

                <div class="details">
                    <h2>Pesanan Anda</h2>
                    @php $pickedTable = $tables->flatten()->firstWhere('id', $picked); @endphp
                    <dl class="summary">
                        <div><dt>Tanggal</dt><dd>{{ $start->translatedFormat('l, j F Y') }}</dd></div>
                        <div><dt>Jam</dt><dd>{{ $start->format('H.i') }} sampai {{ $start->addMinutes(config('toscana.duration_minutes'))->format('H.i') }}</dd></div>
                        <div><dt>Tamu</dt><dd>{{ $search['guests'] }} orang</dd></div>
                        <div><dt>Meja</dt><dd data-picked aria-live="polite">Meja {{ $pickedTable->number }}, {{ $pickedTable->area }}</dd></div>
                    </dl>
                    @auth
                        <x-field name="name" label="Atas nama" :value="auth()->user()->name" required autocomplete="name" />
                        <x-field name="phone" label="Nomor telepon" type="tel" :value="auth()->user()->phone" required autocomplete="tel" placeholder="0812 3456 7890" hint="Hanya untuk menghubungi Anda soal reservasi ini." />
                        <x-field name="notes" label="Catatan (boleh kosong)">
                            <textarea id="notes" name="notes" rows="2" maxlength="500" placeholder="Alergi, kursi bayi, ulang tahun">{{ old('notes') }}</textarea>
                        </x-field>
                        <button class="btn btn-wide">Pesan sekarang</button>
                        <p class="hint">Tidak ada biaya di muka. Bisa dibatalkan sampai {{ config('toscana.cancel_before_hours') }} jam sebelumnya.</p>
                    @else
                        <p>Satu langkah lagi. Masuk atau buat akun supaya reservasi ini tersimpan atas nama Anda.</p>
                        <button class="btn btn-wide" name="lanjut" value="daftar">Buat akun dan lanjutkan</button>
                        <button class="btn btn-quiet btn-wide" name="lanjut" value="masuk">Saya sudah punya akun</button>
                        <p class="hint">Pilihan Anda di atas tetap tersimpan.</p>
                    @endauth
                </div>
            </form>
        @endif
    </div>
@endsection
