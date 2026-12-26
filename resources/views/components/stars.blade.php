@props(['rating'])
<span class="stars" role="img" aria-label="{{ $rating }} dari 5 bintang">@for($i = 1; $i <= 5; $i++)<span @class(['on' => $i <= $rating])>★</span>@endfor</span>
