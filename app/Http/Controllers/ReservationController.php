<?php

namespace App\Http\Controllers;

use App\Enums\ReservationStatus;
use App\Http\Requests\ReservationRequest;
use App\Models\DiningTable;
use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function __construct(private ReservationService $service)
    {
    }

    public function create(Request $request): View|RedirectResponse
    {
        $suggested = $this->service->suggested();
        $search = [
            'date' => $request->query('date', $suggested->toDateString()),
            'time' => $request->query('time', $suggested->format('H:i')),
            'guests' => $request->query('guests', '2'),
        ];

        $validator = Validator::make($search, ReservationRequest::slotRules());
        $tables = null;
        $start = null;
        $searchError = null;
        $picked = null;
        $alternatives = [];

        if ($request->has('date')) {
            if ($validator->fails()) {
                $searchError = $validator->errors()->first();
            } else {
                [$start, $end] = $this->service->range($search['date'], $search['time']);
                if ($start->isPast()) {
                    $searchError = 'Jam itu sudah lewat. Pilih jam berikutnya.';
                } else {
                    $free = DiningTable::availableFor($start, $end, (int) $search['guests'])->pluck('id');
                    $tables = DiningTable::where('is_active', true)
                        ->byNumber()->get()
                        ->each(function (DiningTable $table) use ($free) {
                            $table->is_free = $free->contains($table->id);
                        })
                        ->groupBy('area');

                    // Meja terkecil yang cukup sudah terpilih, supaya tamu tidak harus menebak.
                    $open = $tables->flatten()->where('is_free', true);
                    $wanted = (int) old('dining_table_id', $request->query('dining_table_id'));
                    $picked = ($open->firstWhere('id', $wanted) ?? $open->sortBy('capacity')->first())?->id;
                    $alternatives = $picked ? [] : $this->service->openSlots($search['date'], (int) $search['guests']);
                }
            }

            // Tamu yang belum login akan kembali ke pilihan yang sama setelah masuk.
            if (! $searchError && ! $request->user()) {
                redirect()->setIntendedUrl($request->fullUrlWithoutQuery('lanjut'));

                if (in_array($request->query('lanjut'), ['masuk', 'daftar'], true)) {
                    return redirect()->route($request->query('lanjut') === 'daftar' ? 'register' : 'login');
                }
            }
        }

        if ($validator->fails()) {
            $search = ['date' => $suggested->toDateString(), 'time' => $suggested->format('H:i'), 'guests' => 2];
        }

        return view('reservations.create', [
            'search' => $search,
            'slots' => $this->service->slots(),
            'tables' => $tables,
            'start' => $start,
            'searchError' => $searchError,
            'picked' => $picked,
            'alternatives' => $alternatives,
        ]);
    }

    public function store(ReservationRequest $request): RedirectResponse
    {
        $reservation = $this->service->save($request->validated() + ['user_id' => $request->user()->id]);

        if (! $request->user()->phone) {
            $request->user()->update(['phone' => $reservation->phone]);
        }

        return redirect()->route('reservations.index')
            ->with('success', "Berhasil. Meja sudah kami tahan dengan kode {$reservation->code}.");
    }

    public function index(Request $request): View
    {
        $all = $request->user()->reservations()->with('table')->orderByDesc('starts_at')->get();
        // Ulasan hanya pelengkap: bila migrasinya belum dijalankan, daftar reservasi tetap terbuka.
        $canReview = rescue(fn () => (bool) $all->load('review'), false, false);

        [$upcoming, $past] = $all->partition(fn (Reservation $r) => $r->ends_at->isFuture()
            && in_array($r->status->value, ReservationStatus::blocking(), true));

        return view('reservations.index', ['upcoming' => $upcoming->reverse(), 'past' => $past, 'canReview' => $canReview]);
    }

    public function cancel(Request $request, Reservation $reservation): RedirectResponse
    {
        abort_unless($reservation->user_id === $request->user()->id, 404);

        if (! $reservation->canBeCancelledByGuest()) {
            return back()->with('error', 'Reservasi ini tidak bisa dibatalkan lewat website. Silakan hubungi kami.');
        }

        $reservation->update(['status' => ReservationStatus::Cancelled]);

        return back()->with('success', "Reservasi {$reservation->code} dibatalkan.");
    }
}
