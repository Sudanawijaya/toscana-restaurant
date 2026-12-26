<?php

namespace App\Models;

use App\Enums\ReservationStatus;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DiningTable extends Model
{
    protected $fillable = ['number', 'capacity', 'area', 'is_active'];

    protected $casts = ['capacity' => 'integer', 'is_active' => 'boolean'];

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    /** Urut 1, 2, 10 dan bukan 1, 10, 2. */
    public function scopeByNumber(Builder $query): void
    {
        $query->orderByRaw('LENGTH(number)')->orderBy('number');
    }

    /** Tidak ada reservasi aktif yang bertumpuk pada rentang waktu itu. */
    public function scopeWithoutClash(
        Builder $query,
        CarbonInterface $start,
        CarbonInterface $end,
        ?int $ignoreReservationId = null
    ): void {
        $query->whereDoesntHave('reservations', fn (Builder $q) => $q
            ->whereIn('status', ReservationStatus::blocking())
            ->where('starts_at', '<', $end)
            ->where('ends_at', '>', $start)
            ->when($ignoreReservationId, fn (Builder $q, int $id) => $q->whereKeyNot($id)));
    }

    /** Meja aktif, cukup kursinya, dan tidak bentrok. */
    public function scopeAvailableFor(Builder $query, CarbonInterface $start, CarbonInterface $end, int $guests): void
    {
        $query->where('is_active', true)->where('capacity', '>=', $guests)->withoutClash($start, $end);
    }
}
