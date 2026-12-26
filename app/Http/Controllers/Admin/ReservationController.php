<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ReservationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminReservationRequest;
use App\Models\DiningTable;
use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function __construct(private ReservationService $service)
    {
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::enum(ReservationStatus::class)],
            'tanggal' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $reservations = Reservation::with('table')
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($filters['tanggal'] ?? null, fn ($q, $date) => $q->whereDate('starts_at', $date))
            ->when($filters['q'] ?? null, fn ($q, $term) => $q->where(fn ($q) => $q
                ->where('name', 'like', "%$term%")
                ->orWhere('phone', 'like', "%$term%")
                ->orWhere('code', 'like', "%$term%")))
            ->orderByDesc('starts_at')->paginate(15)->withQueryString();

        return view('admin.reservations.index', [
            'reservations' => $reservations,
            'filters' => $filters,
            'statuses' => ReservationStatus::cases(),
        ]);
    }

    public function create(): View
    {
        $start = $this->service->suggested();

        return $this->form(new Reservation([
            'starts_at' => $start, 'guests' => 2, 'status' => ReservationStatus::Confirmed,
        ]));
    }

    public function store(AdminReservationRequest $request): RedirectResponse
    {
        $reservation = $this->service->save($request->validated());

        return redirect()->route('admin.reservations.index')->with('success', "Reservasi {$reservation->code} dibuat.");
    }

    public function edit(Reservation $reservation): View
    {
        return $this->form($reservation);
    }

    public function update(AdminReservationRequest $request, Reservation $reservation): RedirectResponse
    {
        $this->service->save($request->validated(), $reservation);

        return redirect()->route('admin.reservations.index')->with('success', "Reservasi {$reservation->code} diperbarui.");
    }

    public function status(Request $request, Reservation $reservation): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::enum(ReservationStatus::class)]]);

        // Lewat service supaya mengaktifkan lagi reservasi batal tetap dicek bentroknya.
        $this->service->save([
            'date' => $reservation->starts_at->toDateString(),
            'time' => $reservation->starts_at->format('H:i'),
            'guests' => $reservation->guests,
            'dining_table_id' => $reservation->dining_table_id,
            'name' => $reservation->name,
            'phone' => $reservation->phone,
            'notes' => $reservation->notes,
            'status' => $data['status'],
        ], $reservation);

        return back()->with('success', "{$reservation->code}: {$reservation->status->label()}.");
    }

    public function destroy(Reservation $reservation): RedirectResponse
    {
        $reservation->delete();

        return redirect()->route('admin.reservations.index')->with('success', "Reservasi {$reservation->code} dihapus.");
    }

    private function form(Reservation $reservation): View
    {
        $slots = collect($this->service->slots())
            ->push($reservation->starts_at->format('H:i'))->unique()->sort()->values();

        return view('admin.reservations.form', [
            'reservation' => $reservation,
            'slots' => $slots,
            'tables' => DiningTable::where('is_active', true)
                ->orWhere('id', $reservation->dining_table_id)->byNumber()->get(),
            'statuses' => ReservationStatus::cases(),
        ]);
    }
}
