@extends('layouts.site')
@section('title', 'Galeri | Toscana Restaurant')

@section('content')
    <div class="wrap page">
    <div class="block-head"><h1>Galeri</h1><p>Ketuk foto untuk memperbesar.</p></div>
    <div class="mosaic" data-lightbox>
        @foreach($gallery as $file => $caption)
            <a href="{{ asset("assets/img/$file.jpg") }}" data-caption="{{ $caption }}"><img src="{{ asset("assets/img/$file.jpg") }}" alt="{{ $caption }}" loading="lazy"></a>
        @endforeach
    </div>
    </div>
@endsection
