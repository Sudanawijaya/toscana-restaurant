<?php

namespace App\Models;

use App\Enums\ReservationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Reservation extends Model
{
    protected $fillable = [
        'user_id', 'dining_table_id', 'name', 'phone',
        'guests', 'starts_at', 'ends_at', 'notes', 'status',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'guests' => 'integer',
        'status' => ReservationStatus::class,
    ];

    protected static function booted(): void
    {
        static::creating(function (self $reservation) {
            do {
                $code = 'TS-'.Str::upper(Str::random(6));
            } while (static::where('code', $code)->exists());

            $reservation->code = $code;
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function table(): BelongsTo
    {
        return $this->belongsTo(DiningTable::class, 'dining_table_id');
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    public function canBeCancelledByGuest(): bool
    {
        return in_array($this->status->value, ReservationStatus::blocking(), true)
            && now()->addHours(config('toscana.cancel_before_hours'))->lte($this->starts_at);
    }
}
