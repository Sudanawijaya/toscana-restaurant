<?php

return [
    'name' => 'Toscana Restaurant',
    'address' => 'Jl. Tukad Pakerisan, Denpasar, Bali 80222',
    'maps_url' => 'https://maps.app.goo.gl/KniFL1sQeafFPJTm7',
    'phone' => '+62 812-4601-4055',
    'whatsapp' => '6281246014055',
    'email' => 'toscanarestaurant@gmail.com',

    // Aturan reservasi. Ubah di sini, seluruh form dan validasi ikut menyesuaikan.
    'open' => '09:00',
    'close' => '22:00',
    'slot_minutes' => 30,       // jarak antar pilihan jam
    'duration_minutes' => 120,  // lama satu meja dipakai
    'max_days_ahead' => 60,     // paling jauh memesan
    'cancel_before_hours' => 2, // batas tamu membatalkan sendiri
];
