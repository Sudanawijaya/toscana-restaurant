@props(['photo' => 'kursi'])
<div class="wrap page auth">
    <div class="auth-form">
        @if(str_contains((string) session('url.intended'), '/reservasi?'))<p class="flash">Pilihan meja Anda tetap tersimpan. Setelah ini, Anda tinggal mengisi nama dan nomor telepon.</p>@endif
        {{ $slot }}
    </div>
    <img src="{{ asset("assets/img/$photo.jpg") }}" alt="" width="900" height="986">
</div>
