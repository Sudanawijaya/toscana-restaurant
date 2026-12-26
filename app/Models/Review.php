<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    protected $fillable = ['reservation_id', 'name', 'rating', 'body', 'is_published'];

    protected $casts = ['rating' => 'integer', 'is_published' => 'boolean'];

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }
}
