<?php

namespace Tests\Feature;

use Tests\TestCase;

class ReservationSlotTest extends TestCase
{
    public function test_last_booking_can_end_exactly_at_closing_time(): void
    {
        config([
            'toscana.open' => '10:00',
            'toscana.close' => '12:00',
            'toscana.slot_minutes' => 30,
            'toscana.duration_minutes' => 60,
        ]);

        $service = app(\App\Services\ReservationService::class);
        $this->assertSame(['10:00', '10:30', '11:00'], $service->slots());

        config(['toscana.duration_minutes' => 121]);
        $this->assertSame([], $service->slots());
    }
}
