<?php

namespace App\Console\Commands;

use App\Enums\ReservationStatus;
use App\Models\DiningTable;
use App\Models\Reservation;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class ImportOldDatabase extends Command
{
    protected $signature = 'toscana:impor-lama {--database=restaurant : Nama database lama}';

    protected $description = 'Salin user, meja, dan booking dari database website lama. Database lama hanya dibaca.';

    private int $skipped = 0;

    public function handle(): int
    {
        config(['database.connections.lama' => array_merge(
            config('database.connections.mysql'),
            ['database' => $this->option('database'), 'strict' => false],
        )]);

        try {
            DB::connection('lama')->getPdo();
        } catch (Throwable $e) {
            $this->error('Database lama tidak bisa dibuka: '.$e->getMessage());

            return self::FAILURE;
        }

        DB::transaction(function () {
            $users = $this->users();
            $tables = $this->tables();
            $this->bookings($users, $tables);
        });

        if ($this->skipped) {
            $this->warn("{$this->skipped} baris dilewati karena datanya tidak lengkap atau sudah ada.");
        }

        return self::SUCCESS;
    }

    /** @return array<int, int> id_customer lama => id user baru */
    private function users(): array
    {
        $map = [];
        $count = 0;
        foreach ($this->rows('users') as $row) {
            $username = trim($row->username ?? '');
            $email = strtolower(trim($row->email ?? ''));
            if ($username === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->skipped++;

                continue;
            }

            $user = User::where('email', $email)->orWhere('username', $username)->first();
            if (! $user) {
                $user = new User([
                    'name' => $username, 'username' => $username, 'email' => $email,
                    'password' => (string) $row->password, // di-hash otomatis oleh model
                ]);
                // Akun admin lama ikut jadi customer. Naikkan lewat panel bila memang perlu.
                $user->role = 'customer';
                $user->save();
                $count++;
            } else {
                $this->skipped++;
            }
            $map[$row->id_user] = $user->id;
        }

        $customers = [];
        foreach ($this->rows('customer') as $row) {
            if (isset($row->id_user, $map[$row->id_user])) {
                $customers[$row->id_customer] = $map[$row->id_user];
            }
        }
        $this->info("$count user disalin, sandinya sekarang di-hash.");

        return $customers;
    }

    /** @return array<int, int> id_table lama => id meja baru */
    private function tables(): array
    {
        $map = [];
        $count = 0;
        foreach ($this->rows('meja') as $row) {
            $table = DiningTable::firstOrCreate(['number' => (string) $row->no], [
                'capacity' => max(1, min(20, (int) $row->kapasitas)),
                'area' => mb_substr(trim($row->spesial ?? '') ?: 'Ruang utama', 0, 60),
            ]);
            $count += $table->wasRecentlyCreated ? 1 : 0;
            $map[$row->id_table] = $table->id;
        }
        $this->info("$count meja baru disalin.");

        return $map;
    }

    private function bookings(array $customers, array $tables): void
    {
        $count = 0;
        foreach ($this->rows('booking_table') as $row) {
            $start = $this->parseStart($row->tanggal_book ?? '', $row->jam ?? '');
            $tableId = $tables[$row->id_table] ?? null;

            if (! $start || ! $tableId || Reservation::where('dining_table_id', $tableId)->where('starts_at', $start)->exists()) {
                $this->skipped++;

                continue;
            }

            Reservation::create([
                'user_id' => $customers[$row->id_customer] ?? null,
                'dining_table_id' => $tableId,
                'name' => mb_substr($row->name ?: 'Tanpa nama', 0, 100),
                'phone' => mb_substr($row->phone ?: '-', 0, 25),
                'guests' => max(1, min(20, (int) preg_replace('/\D.*/', '', (string) $row->orang))),
                'notes' => $row->message ? mb_substr($row->message, 0, 500) : null,
                'starts_at' => $start,
                'ends_at' => $start->addMinutes(config('toscana.duration_minutes')),
                'status' => $start->isPast() ? ReservationStatus::Completed : ReservationStatus::Pending,
            ]);
            $count++;
        }
        $this->info("$count booking disalin.");
    }

    /** Website lama menyimpan jam seperti "07 : 00 pm", jadi spasinya dirapikan dulu. */
    private function parseStart(string $date, string $time): ?CarbonImmutable
    {
        $time = preg_replace('/\s*:\s*/', ':', trim($time));
        if (preg_match('/^(\d{1,2}:\d{2})(?::\d{2})?\s*(am|pm)$/i', $time, $m) && (int) $m[1] > 12) {
            $time = $m[1];
        }

        return rescue(fn () => $date && $time
            ? CarbonImmutable::parse(CarbonImmutable::parse($date)->toDateString().' '.$time) : null, null, false);
    }

    private function rows(string $table): iterable
    {
        if (! Schema::connection('lama')->hasTable($table)) {
            $this->warn("Tabel $table tidak ada, dilewati.");

            return [];
        }

        return DB::connection('lama')->table($table)->get();
    }
}
