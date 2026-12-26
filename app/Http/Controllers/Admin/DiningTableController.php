<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ReservationStatus;
use App\Http\Controllers\Controller;
use App\Models\DiningTable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DiningTableController extends Controller
{
    public function index(): View
    {
        return view('admin.tables.index', [
            'tables' => DiningTable::withCount(['reservations as upcoming_count' => fn ($q) => $q
                ->whereIn('status', ReservationStatus::blocking())->where('ends_at', '>', now())])
                ->byNumber()->get(),
        ]);
    }

    public function create(): View
    {
        return $this->form(new DiningTable(['capacity' => 2, 'area' => 'Ruang utama', 'is_active' => true]));
    }

    public function store(Request $request): RedirectResponse
    {
        $table = DiningTable::create($this->validated($request));

        return redirect()->route('admin.tables.index')->with('success', "Meja {$table->number} ditambahkan.");
    }

    public function edit(DiningTable $table): View
    {
        return $this->form($table);
    }

    public function update(Request $request, DiningTable $table): RedirectResponse
    {
        $table->update($this->validated($request, $table));

        return redirect()->route('admin.tables.index')->with('success', "Meja {$table->number} diperbarui.");
    }

    public function destroy(DiningTable $table): RedirectResponse
    {
        if ($table->reservations()->exists()) {
            return back()->with('error', "Meja {$table->number} punya riwayat reservasi. Nonaktifkan saja supaya riwayatnya tidak hilang.");
        }
        $table->delete();

        return back()->with('success', "Meja {$table->number} dihapus.");
    }

    private function form(DiningTable $table): View
    {
        return view('admin.tables.form', [
            'table' => $table,
            'areas' => DiningTable::distinct()->orderBy('area')->pluck('area'),
        ]);
    }

    private function validated(Request $request, ?DiningTable $table = null): array
    {
        return $request->validate([
            'number' => ['required', 'string', 'max:10', Rule::unique('dining_tables')->ignore($table)],
            'capacity' => ['required', 'integer', 'min:1', 'max:20'],
            'area' => ['required', 'string', 'max:60'],
        ]) + ['is_active' => $request->boolean('is_active')];
    }
}
