@extends('layouts.site')
@section('title', 'Kontak | Toscana Restaurant')

@section('content')
    <section class="wrap page contact">
        <div>
            <h1>Kontak dan lokasi</h1>
            @include('partials.info')
            <div class="contact-actions">
                <a class="btn" href="https://wa.me/{{ config('toscana.whatsapp') }}" target="_blank" rel="noopener"><x-icon name="chat" />Kirim WhatsApp</a>
                <a class="btn btn-quiet" href="{{ config('toscana.maps_url') }}" target="_blank" rel="noopener"><x-icon name="pin" />Petunjuk arah</a>
            </div>
            <p>Atau lewat email ke <a href="mailto:{{ config('toscana.email') }}">{{ config('toscana.email') }}</a></p>
        </div>
        <iframe title="Peta lokasi Toscana Restaurant" src="https://www.google.com/maps?q={{ rawurlencode(config('toscana.address')) }}&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </section>

    <section class="wrap block faq">
        <h2>Pertanyaan yang sering muncul</h2>
        <div>
            @foreach([
                'Bagaimana cara memesan meja?' => 'Buka Pesan meja, isi jumlah orang, tanggal, dan jam, lalu pilih mejanya. Anda perlu akun supaya reservasinya bisa dilihat dan dibatalkan sendiri.',
                'Berapa lama meja disediakan?' => 'Satu reservasi berlaku '.(config('toscana.duration_minutes') / 60).' jam. Jika ingin lebih lama, tuliskan di catatan dan kami usahakan.',
                'Bisakah saya membatalkan?' => 'Bisa, langsung dari halaman Reservasi saya, paling lambat '.config('toscana.cancel_before_hours').' jam sebelum waktunya.',
                'Seberapa jauh saya bisa memesan?' => 'Sampai '.config('toscana.max_days_ahead').' hari ke depan.',
                'Apakah bisa untuk rombongan besar?' => 'Untuk rombongan lebih dari 8 orang, hubungi kami lewat WhatsApp supaya kami bisa menyusun beberapa meja.',
            ] as $question => $answer)
                <details><summary>{{ $question }}</summary><p>{{ $answer }}</p></details>
            @endforeach
        </div>
    </section>
@endsection
