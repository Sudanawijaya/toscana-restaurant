<?php

namespace App\Services;

use App\Enums\ReservationStatus;
use App\Models\DiningTable;
use App\Models\Reservation;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReservationService
{
    /** Daftar jam yang bisa dipilih, misalnya 09:00 sampai 20:00. */
    public function slots(): array
    {
        $slot = CarbonImmutable::parse(config('toscana.open'));
        $last = CarbonImmutable::parse(config('toscana.close'))
            ->subMinutes(config('toscana.duration_minutes'));

        for ($slots = []; $slot->lte($last); $slot = $slot->addMinutes(config('toscana.slot_minutes'))) {
            $slots[] = $slot->format('H:i');
        }

        return $slots;
    }

    /** Jam lain di tanggal yang sama yang masih punya meja untuk jumlah tamu ini. */
    public function openSlots(string $date, int $guests): array
    {
        return array_values(array_filter($this->slots(), function (string $time) use ($date, $guests) {
            [$start, $end] = $this->range($date, $time);

            return $start->isFuture() && DiningTable::availableFor($start, $end, $guests)->exists();
        }));
    }

    /** Kalimat singkat tentang buka atau tutup saat ini. */
    public function openStatus(): string
    {
        $open = CarbonImmutable::today()->setTimeFromTimeString(config('toscana.open'));
        $close = CarbonImmutable::today()->setTimeFromTimeString(config('toscana.close'));

        return now()->between($open, $close)
            ? 'Sedang buka, sampai pukul '.$close->format('H.i')
            : 'Sedang tutup, buka lagi pukul '.$open->format('H.i');
    }

    /** Jam terdekat yang masih bisa dipesan, untuk nilai awal form. */
    public function suggested(): CarbonImmutable
    {
        $today = CarbonImmutable::today();
        $evening = $today->setTimeFromTimeString('19:00');

        return $evening->isAfter(now()->addHour()) ? $evening : $evening->addDay();
    }

    public function range(string $date, string $time): array
    {
        $start = CarbonImmutable::parse("$date $time");

        return [$start, $start->addMinutes(config('toscana.duration_minutes'))];
    }

    /**
     * Simpan reservasi. Baris meja dikunci dulu, sehingga dua orang yang
     * menekan tombol bersamaan tidak bisa mendapat meja yang sama.
     */
    public function save(array $data, ?Reservation $reservation = null): Reservation
    {
        [$start, $end] = $this->range($data['date'], $data['time']);
        $status = ReservationStatus::from($data['status'] ?? ReservationStatus::Pending->value);

        return DB::transaction(function () use ($data, $reservation, $start, $end, $status) {
            DiningTable::whereKey($data['dining_table_id'])->lockForUpdate()->first();

            $needsTable = in_array($status->value, ReservationStatus::blocking(), true);
            $table = DiningTable::whereKey($data['dining_table_id'])->withoutClash($start, $end, $reservation?->id);

            // Reservasi yang sudah ada boleh tetap di mejanya walau meja itu belakangan
            // dinonaktifkan atau kursinya dikurangi. Bentrok waktu tetap selalu dicek.
            $keepsPlace = $reservation
                && $reservation->dining_table_id === (int) $data['dining_table_id']
                && $reservation->guests >= (int) $data['guests'];
            if (! $keepsPlace) {
                $table->where('is_active', true)->where('capacity', '>=', (int) $data['guests']);
            }
            $free = $table->exists();

            if ($needsTable && ! $free) {
                throw ValidationException::withMessages([
                    'dining_table_id' => 'Meja ini tidak tersedia untuk waktu dan jumlah tamu tersebut. Silakan pilih meja lain.',
                ]);
            }

            $reservation ??= new Reservation;
            $reservation->fill([
                'dining_table_id' => $data['dining_table_id'],
                'name' => $data['name'],
                'phone' => $data['phone'],
                'guests' => $data['guests'],
                'notes' => $data['notes'] ?? null,
                'starts_at' => $start,
                'ends_at' => $end,
                'status' => $status,
            ]);

            if (array_key_exists('user_id', $data)) {
                $reservation->user_id = $data['user_id'];
            }

            $reservation->save();

            return $reservation;
        });
    }
}
