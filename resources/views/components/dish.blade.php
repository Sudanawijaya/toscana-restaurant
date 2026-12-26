@props(['item', 'href' => null])
<div class="dish-photo">@if($item->imageUrl())<img src="{{ $item->imageUrl() }}" alt="" width="720" height="720" loading="lazy">@else<x-icon name="menu" />@endif</div>
<div class="dish-text">
    <h3>@if($href)<a href="{{ $href }}">{{ $item->name }}</a>@else{{ $item->name }}@endif</h3>
    @if($item->description)<p>{{ $item->description }}</p>@endif
    <p class="price">{{ $item->formattedPrice() }}</p>
</div>
