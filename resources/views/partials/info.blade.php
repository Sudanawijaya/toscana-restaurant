<dl class="info">
    <div><dt><x-icon name="pin" /><span class="sr-only">Alamat</span></dt><dd>{{ config('toscana.address') }}</dd></div>
    <div><dt><x-icon name="clock" /><span class="sr-only">Jam buka</span></dt><dd>Setiap hari, {{ str_replace(':', '.', config('toscana.open')) }} sampai {{ str_replace(':', '.', config('toscana.close')) }} WITA</dd></div>
    <div><dt><x-icon name="phone" /><span class="sr-only">Telepon</span></dt><dd><a href="tel:{{ preg_replace('/[^+\d]/', '', config('toscana.phone')) }}">{{ config('toscana.phone') }}</a></dd></div>
</dl>
