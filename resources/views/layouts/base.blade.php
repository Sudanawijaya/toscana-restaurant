<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Toscana Restaurant, Denpasar')</title>
    <meta name="description" content="@yield('description', 'Toscana Restaurant di Tukad Pakerisan, Denpasar. Lihat menu dan pesan meja secara langsung.')">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preload" href="{{ asset('assets/fonts/ysabeau-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    <script>document.documentElement.classList.add('js')</script>
    <link rel="stylesheet" href="{{ asset('assets/css/base.css') }}?v={{ filemtime(public_path('assets/css/base.css')) }}">
    @stack('styles')
</head>
<body class="@yield('body-class')">
    <a class="skip" href="#isi">Langsung ke isi</a>
    @yield('layout')

    <dialog class="confirm" id="confirm-dialog" aria-labelledby="confirm-text">
        <form method="dialog">
            <p id="confirm-text"></p>
            <div class="confirm-actions">
                <button class="btn btn-quiet" value="no" autofocus>Kembali</button>
                <button class="btn" value="yes" data-confirm-yes>Lanjutkan</button>
            </div>
        </form>
    </dialog>
    <script src="{{ asset('assets/js/app.js') }}?v={{ filemtime(public_path('assets/js/app.js')) }}" defer></script>
</body>
</html>
