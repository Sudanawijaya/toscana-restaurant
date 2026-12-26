<?php

namespace App\Http\Requests;

use App\Services\ReservationService;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public static function slotRules(): array
    {
        return [
            'date' => [
                'required', 'date_format:Y-m-d', 'after_or_equal:today',
                'before_or_equal:'.today()->addDays(config('toscana.max_days_ahead'))->toDateString(),
            ],
            'time' => ['required', Rule::in(app(ReservationService::class)->slots())],
            'guests' => ['required', 'integer', 'min:1', 'max:20'],
        ];
    }

    public function rules(): array
    {
        return self::slotRules() + [
            'dining_table_id' => ['required', 'integer', 'exists:dining_tables,id'],
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:25', 'regex:/^[0-9+\-\s()]{8,}$/'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->hasAny(['date', 'time'])) {
                return;
            }
            if (Carbon::parse($this->input('date').' '.$this->input('time'))->isPast()) {
                $validator->errors()->add('time', 'Jam itu sudah lewat. Pilih jam berikutnya.');
            }
        });
    }
}
