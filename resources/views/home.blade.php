@extends('layouts.site')

@section('content')
    <section class="wrap hero">
        <div class="hero-text">
            <h1>Masakan Italia yang hangat di Tukad Pakerisan</h1>
            <div>
                <p>Pizza, lasagne, dan hidangan penutup dari dapur kami sendiri. Pilih mejanya dari sini, tidak perlu menelepon.</p>
                <p class="hero-open"><x-icon name="clock" />{{ $openStatus }}</p>
            </div>
        </div>
        <img src="{{ asset('assets/img/ruang.jpg') }}" alt="Ruang makan Toscana dengan kursi merah dan dapur terbuka" width="1520" height="781" fetchpriority="high">
        @include('partials.ask', ['guests' => 2, 'date' => $suggested->toDateString(), 'time' => $suggested->format('H:i')])
    </section>

    @if($favorites->isNotEmpty())
        <section class="wrap block">
            <div class="block-head">
                <h2>Menu pilihan</h2>
                <a href="{{ route('menu') }}">Lihat semua {{ $menuCount }} menu</a>
            </div>
            <ul class="dishes dishes-lead">
                @foreach($favorites as $item)<li><x-dish :item="$item" :href="route('menu').'#menu-'.$item->id" /></li>@endforeach
            </ul>
        </section>
    @endif

    <section class="band">
        <div class="wrap how">
            <div>
                <h2>Pesan meja dalam tiga langkah</h2>
                <ol class="how-steps">
                    <li><h3>Tentukan waktunya</h3><p>Isi jumlah orang, tanggal, dan jam kedatangan.</p></li>
                    <li><h3>Pilih meja</h3><p>Meja yang pas sudah kami pilihkan. Anda bebas menggantinya.</p></li>
                    <li><h3>Tinggal datang</h3><p>Meja langsung kami tahan atas nama Anda. Statusnya bisa dicek kapan saja di Reservasi saya.</p></li>
                </ol>
            </div>
            @if($floor->isNotEmpty())
                <div class="free-now">
                    <h3>{{ $free->count() ? "{$free->count()} dari {$floor->count()} meja masih kosong" : 'Semua meja sudah terisi' }}</h3>
                    <p>{{ $suggested->translatedFormat('l, j F') }} pukul {{ $suggested->format('H.i') }}</p>
                    <ul aria-label="Keadaan meja">
                        @foreach($floor as $table)
                            <li @class(['is-taken' => ! $free->contains($table->id)])><x-seats :count="$table->capacity" /><span>Meja {{ $table->number }}<small>{{ $free->contains($table->id) ? $table->capacity.' kursi' : 'Terisi' }}</small></span></li>
                        @endforeach
                    </ul>
                    <a class="btn btn-wide" href="{{ route('reservations.create', ['guests' => 2, 'date' => $suggested->toDateString(), 'time' => $suggested->format('H:i')]) }}#pilih-meja">Pilih meja untuk waktu ini</a>
                </div>
            @endif
        </div>
    </section>

    <section class="kitchen">
        <figure class="kitchen-main"><img src="{{ asset('assets/img/api.jpg') }}" alt="Juru masak tertawa saat wajannya menyala" width="900" height="986" loading="lazy"></figure>
        <div class="kitchen-text">
            <h2>Dapurnya terbuka, silakan lihat</h2>
            <p>Sayuran dipotong setiap hari di dapur sendiri. Saus tomat dimasak lama dengan api kecil, dan adonan pizza dibakar sampai tepinya sedikit gosong. Dari hampir semua kursi, Anda bisa melihat semuanya dikerjakan.</p>
            <a class="btn btn-light" href="{{ route('about') }}">Tentang Toscana</a>
        </div>
        <figure class="kitchen-second"><img src="{{ asset('assets/img/talenan.jpg') }}" alt="Tangan juru masak memotong sayuran di talenan" width="900" height="986" loading="lazy"></figure>
    </section>

    <section class="wrap block">
        <div class="block-head">
            <h2>Untuk acara Anda</h2>
            <p>Lebih dari 8 orang? Tanya dulu lewat WhatsApp, nanti kami siapkan mejanya.</p>
        </div>
        <ul class="events">
            @foreach([
                ['kursi', 'Makan berdua', 'Meja kecil di dekat jendela.'],
                ['meja-panjang', 'Kumpul keluarga', 'Meja panjang untuk makan bersama.'],
                ['cokelat', 'Ulang tahun', 'Boleh bawa kue sendiri.'],
                ['ruang-malam', 'Acara kantor', 'Ruang privat untuk rapat dan makan malam.'],
            ] as [$photo, $title, $text])
                <li>
                    <img src="{{ asset("assets/img/$photo.jpg") }}" alt="" loading="lazy">
                    <h3>{{ $title }}</h3>
                    <p>{{ $text }}</p>
                    <a href="https://wa.me/{{ config('toscana.whatsapp') }}?text={{ rawurlencode("Halo Toscana, saya ingin menanyakan acara: $title.") }}" target="_blank" rel="noopener">Tanya lewat WhatsApp<span class="sr-only"> tentang {{ $title }}</span></a>
                </li>
            @endforeach
        </ul>
    </section>

    @if($reviews->isNotEmpty())
        <section class="band">
            <div class="wrap">
                <h2>Kata tamu kami</h2>
                <div class="voices">
                    @foreach($reviews as $review)
                        <figure><x-stars :rating="$review->rating" /><blockquote>{{ $review->body }}</blockquote><figcaption>{{ $review->name }}</figcaption></figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="wrap block visit">
        <div>
            <h2>Alamat dan jam buka</h2>
            @include('partials.info')
            <a class="btn" href="{{ config('toscana.maps_url') }}" target="_blank" rel="noopener">Buka di Google Maps</a>
        </div>
        <img src="{{ asset('assets/img/piring.jpg') }}" alt="Hidangan utama disajikan di meja yang ramai" width="1527" height="785" loading="lazy">
    </section>
@endsection
