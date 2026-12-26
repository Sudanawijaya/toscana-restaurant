<?php

namespace App\Http\Requests;

use App\Enums\ReservationStatus;
use App\Services\ReservationService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Admin boleh mengubah reservasi yang tanggalnya sudah lewat. */
class AdminReservationRequest extends FormRequest
{
    public function rules(): array
    {
        $slots = app(ReservationService::class)->slots();
        // Reservasi lama bisa memakai jam di luar pilihan sekarang; biarkan tetap tersimpan.
        if ($current = $this->route('reservation')) {
            $slots[] = $current->starts_at->format('H:i');
        }

        return [
            'date' => ['required', 'date_format:Y-m-d'],
            'time' => ['required', Rule::in($slots)],
            'guests' => ['required', 'integer', 'min:1', 'max:20'],
            'dining_table_id' => ['required', 'integer', 'exists:dining_tables,id'],
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:25', 'regex:/^[0-9+\-\s()]{8,}$/'],
            'notes' => ['nullable', 'string', 'max:500'],
            'status' => ['required', Rule::enum(ReservationStatus::class)],
        ];
    }
}
