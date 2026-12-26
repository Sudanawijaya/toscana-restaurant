<?php

namespace App\Http\Controllers;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /** Hanya tamu yang benar-benar sudah datang yang bisa menulis ulasan. */
    public function store(Request $request, Reservation $reservation): RedirectResponse
    {
        abort_unless($reservation->user_id === $request->user()->id, 404);
        abort_unless($reservation->status === ReservationStatus::Completed && ! $reservation->review()->exists(), 403);

        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'body' => ['required', 'string', 'min:10', 'max:400'],
        ]);

        $reservation->review()->create($data + ['name' => $request->user()->name]);

        return back()->with('success', 'Terima kasih. Ulasan Anda tampil setelah kami baca.');
    }
}
