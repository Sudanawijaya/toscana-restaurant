<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ReservationStatus;
use App\Http\Controllers\Controller;
use App\Models\DiningTable;
use App\Models\MenuItem;
use App\Models\Reservation;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $day = rescue(fn () => CarbonImmutable::createFromFormat('Y-m-d', $request->query('tanggal', ''))->startOfDay(),
            CarbonImmutable::today(), false);

        $bookings = Reservation::with('table')
            ->whereBetween('starts_at', [$day, $day->endOfDay()])
            ->whereNotIn('status', [ReservationStatus::Cancelled->value, ReservationStatus::NoShow->value])
            ->orderBy('starts_at')->get();

        $open = $day->setTimeFromTimeString(config('toscana.open'));
        $close = $day->setTimeFromTimeString(config('toscana.close'));

        return view('admin.dashboard', [
            'upcomingCount' => Reservation::whereIn('status', ReservationStatus::blocking())->where('starts_at', '>=', now())->count(),
            'menuCount' => MenuItem::where('is_available', true)->count(),
            'defaultPassword' => Hash::check('toscana-admin', $request->user()->password),
            'day' => $day,
            'open' => $open,
            'close' => $close,
            'minutes' => $open->diffInMinutes($close),
            'tables' => DiningTable::where('is_active', true)->byNumber()->get(),
            'bookings' => $bookings->groupBy('dining_table_id'),
            'bookingCount' => $bookings->count(),
            'guestCount' => $bookings->sum('guests'),
            'pending' => Reservation::with('table')
                ->where('status', ReservationStatus::Pending->value)
                ->where('starts_at', '>=', now())->orderBy('starts_at')->take(8)->get(),
            'pendingCount' => Reservation::where('status', ReservationStatus::Pending->value)
                ->where('starts_at', '>=', now())->count(),
        ]);
    }
}
