<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $term = $request->string('q')->trim()->value();

        return view('admin.users.index', [
            'term' => $term,
            'users' => User::withCount('reservations')
                ->when($term, fn ($q) => $q->where(fn ($q) => $q
                    ->where('name', 'like', "%$term%")
                    ->orWhere('username', 'like', "%$term%")
                    ->orWhere('email', 'like', "%$term%")))
                ->orderBy('role')->orderBy('name')->paginate(20)->withQueryString(),
        ]);
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', ['user' => $user]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', Rule::unique('users')->ignore($user)],
            'email' => ['required', 'email', 'max:150', Rule::unique('users')->ignore($user)],
            'phone' => ['nullable', 'string', 'max:25'],
            'role' => ['required', Rule::in(['admin', 'customer'])],
        ]);

        // Mencegah admin mengunci dirinya sendiri dari panel.
        if ($user->is($request->user()) && $data['role'] !== 'admin') {
            return back()->withInput()->withErrors(['role' => 'Anda tidak bisa mencabut akses admin Anda sendiri.']);
        }

        $user->fill($data);
        $user->role = $data['role'];
        $user->save();

        return redirect()->route('admin.users.index')->with('success', "Akun {$user->name} diperbarui.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'Anda tidak bisa menghapus akun Anda sendiri.');
        }
        $user->delete();

        return back()->with('success', "Akun {$user->name} dihapus. Riwayat reservasinya tetap tersimpan.");
    }
}
