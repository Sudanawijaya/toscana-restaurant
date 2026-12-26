<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(): View
    {
        return view('admin.reviews', [
            'reviews' => Review::with('reservation')->orderBy('is_published')->latest()->paginate(20),
        ]);
    }

    public function update(Request $request, Review $review): RedirectResponse
    {
        $review->update(['is_published' => $request->boolean('is_published')]);

        return back()->with('success', $review->is_published ? 'Ulasan tampil di website.' : 'Ulasan disembunyikan.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return back()->with('success', 'Ulasan dihapus.');
    }
}
