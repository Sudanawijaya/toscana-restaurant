{{-- Berdiri sendiri, tanpa database dan sesi, karena bisa tampil saat keduanya bermasalah. --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sedang kami rapikan | Toscana Restaurant</title>
    <link rel="stylesheet" href="/assets/css/base.css">
</head>
<body style="min-height: 100vh; display: grid; align-content: center; padding: 2rem var(--gutter)">
    <h1 style="font-size: clamp(2.2rem, 5vw, 3.5rem); max-width: 14em">Sedang kami rapikan</h1>
    <p style="margin: 1.5rem 0">Website akan kembali sebentar lagi. {{ config('toscana.phone') }}</p>
    <p><a class="btn" href="/">Ke beranda</a></p>
</body>
</html>
