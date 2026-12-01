<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $status = (string) $request->query('status', '');
        $rating = (int) $request->query('bintang', 0);

        $reviews = Review::with(['user:id,name,email', 'product:id,name,slug'])
            ->when($status === 'tayang', fn ($q) => $q->where('is_published', true))
            ->when($status === 'disembunyikan', fn ($q) => $q->where('is_published', false))
            ->when($rating >= 1 && $rating <= 5, fn ($q) => $q->where('rating', $rating))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.reviews.index', compact('reviews', 'status', 'rating'));
    }

    /** Tampilkan / sembunyikan ulasan dari halaman publik (moderasi). */
    public function update(Review $review): RedirectResponse
    {
        $review->update(['is_published' => ! $review->is_published]);

        return back()->with('success', $review->is_published ? 'Ulasan ditayangkan.' : 'Ulasan disembunyikan.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return back()->with('success', 'Ulasan dihapus.');
    }
}
