@php
    // Hari ini tidak ditawarkan lagi kalau jam terakhirnya sudah lewat.
    $firstDay = now()->format('H:i') >= end($slots) ? 1 : 0;
    $dayName = fn (int $offset) => [0 => 'Hari ini, ', 1 => 'Besok, '][$offset] ?? '';
    $parts = collect($slots)->groupBy(fn ($slot) => match (true) {
        $slot < '11:00' => 'Pagi', $slot < '15:00' => 'Siang', $slot < '18:00' => 'Sore', default => 'Malam',
    });
@endphp
<form class="ask" action="{{ route('reservations.create') }}#pilih-meja" method="get" data-today="{{ today()->toDateString() }}" data-now="{{ now()->format('H:i') }}">
    <label>
        <span>Berapa orang?</span>
        <select name="guests">
            @foreach(range(1, 8) as $n)<option value="{{ $n }}" @selected($n == $guests)>{{ $n }} orang</option>@endforeach
        </select>
    </label>
    <label>
        <span>Tanggal berapa?</span>
        <select name="date">
            @foreach(range($firstDay, config('toscana.max_days_ahead')) as $offset)
                @php $option = today()->addDays($offset); @endphp
                <option value="{{ $option->toDateString() }}" @selected($option->toDateString() === $date)>{{ $dayName($offset) }}{{ $option->translatedFormat($offset < 2 ? 'j F' : 'l, j F') }}</option>
            @endforeach
        </select>
    </label>
    <label>
        <span>Jam berapa?</span>
        <select name="time">
            @foreach($parts as $part => $times)
                <optgroup label="{{ $part }}">
                    @foreach($times as $slot)<option value="{{ $slot }}" @selected($slot === $time)>{{ str_replace(':', '.', $slot) }}</option>@endforeach
                </optgroup>
            @endforeach
        </select>
    </label>
    <button @class(['btn', 'btn-quiet' => ($button ?? '') === 'Ubah waktu'])>{{ $button ?? 'Cari meja' }}</button>
</form>
