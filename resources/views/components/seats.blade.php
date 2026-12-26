@props(['count'])
{{-- Denah kecil satu meja, jumlah kursinya sesuai kapasitas sebenarnya. --}}
@php
    $top = (int) ceil($count / 2);
    $bottom = $count - $top;
    $columns = max(1, $top);
    $tableWidth = $columns * 22 + 6;
    $width = $tableWidth + 4;
    $seat = fn (int $i, int $n) => 2 + $tableWidth / 2 + ($i - ($n - 1) / 2) * 22 - 7;
@endphp
<svg class="seats" viewBox="0 0 {{ $width }} 58" width="{{ $width }}" height="58" aria-hidden="true">
    @for($i = 0; $i < $top; $i++)<rect x="{{ $seat($i, $top) }}" y="1" width="14" height="8" rx="3"/>@endfor
    <rect class="seats-table" x="2" y="13" width="{{ $tableWidth }}" height="32" rx="2"/>
    @for($i = 0; $i < $bottom; $i++)<rect x="{{ $seat($i, $bottom) }}" y="49" width="14" height="8" rx="3"/>@endfor
</svg>
