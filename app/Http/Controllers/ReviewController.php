<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Simpan atau perbarui ulasan milik akun yang login (satu ulasan per akun per produk).
     * Nama yang tampil SELALU diambil dari akun (relasi user), bukan dari input form,
     * sehingga tidak bisa memakai nama orang lain.
     */
    public function store(Request $request, Product $product): RedirectResponse
    {
        abort_unless($product->is_active, 404);

        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'body' => ['required', 'string', 'min:3', 'max:1000'],
        ], [
            'rating.required' => 'Pilih jumlah bintang terlebih dahulu.',
            'rating.between' => 'Pilih jumlah bintang antara 1 sampai 5.',
            'body.required' => 'Tulis komentar Anda.',
            'body.min' => 'Komentar minimal 3 karakter.',
            'body.max' => 'Komentar maksimal 1000 karakter.',
        ]);

        $review = Review::where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->first() ?? new Review();

        $isNew = ! $review->exists;
        if ($isNew) {
            $review->user_id = $request->user()->id;
            $review->product_id = $product->id;
        }
        $review->rating = (int) $data['rating'];
        $review->body = trim($data['body']);
        $review->save();

        return redirect()->to(route('products.show', $product).'#ulasan')
            ->with('success', $isNew ? 'Terima kasih! Ulasan Anda sudah tayang.' : 'Ulasan Anda diperbarui.');
    }

    /** Pemilik ulasan atau admin boleh menghapus. */
    public function destroy(Request $request, Review $review): RedirectResponse
    {
        abort_unless($review->user_id === $request->user()->id || $request->user()->isAdmin(), 403);

        $product = $review->product;
        $review->delete();

        return redirect()->to(route('products.show', $product).'#ulasan')->with('success', 'Ulasan dihapus.');
    }
}
