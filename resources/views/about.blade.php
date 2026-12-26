@extends('layouts.site')
@section('title', 'Tentang | Toscana Restaurant')

@section('content')
    <div class="wrap page about">
        <div class="about-intro">
            <h1>Makanan sederhana dari bahan yang baik</h1>
            <p>Nama kami diambil dari Toscana, daerah di Italia yang terkenal dengan cara memasaknya yang sederhana. Itu juga cara kami: tidak banyak trik, tetapi setiap bagian dikerjakan dengan benar.</p>
        </div>
        <img class="about-room" src="{{ asset('assets/img/ruang.jpg') }}" alt="Ruang utama Toscana dengan kursi merah dan lampu gantung" width="1520" height="781" fetchpriority="high">
        <p class="about-facts">Kami punya <b>{{ $tableCount }} meja</b> dengan <b>{{ $seatCount }} kursi</b>, menyajikan <b>{{ $menuCount }} hidangan dan minuman</b>, dan buka <b>setiap hari</b>.</p>

        <section class="story">
            <img src="{{ asset('assets/img/api.jpg') }}" alt="Juru masak tertawa saat wajannya menyala" width="900" height="986" loading="lazy">
            <div>
                <h2>Dapurnya sengaja kami buka</h2>
                <p>Dari hampir semua kursi, Anda bisa melihat pizza masuk ke panggangan dan saus dituang ke piring terakhir. Kalau penasaran dengan cara masaknya, tanya saja.</p>
            </div>
        </section>
        <section class="story story-flip">
            <img src="{{ asset('assets/img/talenan.jpg') }}" alt="Tangan juru masak memotong sayuran di talenan" width="900" height="986" loading="lazy">
            <div>
                <h2>Bahan dulu, resep belakangan</h2>
                <p>Sayuran dipotong setiap hari di dapur sendiri. Saus tomat dimasak lama dengan api kecil. Adonan pizza dibakar sampai tepinya sedikit gosong, karena di situ rasanya.</p>
                <a class="btn" href="{{ route('menu') }}">Lihat menu</a>
            </div>
        </section>
    </div>
@endsection
