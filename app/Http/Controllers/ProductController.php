<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = mb_substr(trim((string) $request->query('q', '')), 0, 100);
        $categorySlug = (string) $request->query('kategori', '');
        $sort = (string) $request->query('urut', 'terbaru');

        $query = Product::active()->withRating()->with('category');

        if ($categorySlug !== '') {
            $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        if ($search !== '') {
            $like = '%'.addcslashes($search, '%_\\').'%';
            $query->where(fn ($q) => $q->where('name', 'like', $like)->orWhere('short_description', 'like', $like));
        }

        match ($sort) {
            'termurah' => $query->orderBy('price'),
            'termahal' => $query->orderByDesc('price'),
            'nama' => $query->orderBy('name'),
            default => $query->latest(),
        };

        return view('pages.products', [
            'products' => $query->paginate(12)->withQueryString(),
            'categories' => Category::orderBy('sort_order')->get(),
            'activeCategory' => $categorySlug,
            'search' => $search,
            'sort' => $sort,
        ]);
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);

        $product->load('category');

        // Ringkasan ala Play Store: rata-rata, jumlah, dan sebaran bintang (hanya ulasan yang tayang).
        $distribution = $product->reviews()->published()
            ->selectRaw('rating, count(*) as total')->groupBy('rating')->pluck('total', 'rating');
        $reviewCount = (int) $distribution->sum();
        $average = $reviewCount
            ? round($distribution->map(fn ($total, $rating) => $total * $rating)->sum() / $reviewCount, 1)
            : 0;

        $reviews = $product->reviews()->published()->with('user:id,name')
            ->latest()->paginate(6, ['*'], 'ulasan')->fragment('ulasan');

        return view('pages.product', [
            'product' => $product,
            'reviews' => $reviews,
            'reviewCount' => $reviewCount,
            'average' => $average,
            'distribution' => $distribution,
            'myReview' => auth()->check()
                ? $product->reviews()->where('user_id', auth()->id())->first()
                : null,
            'related' => Product::active()->withRating()
                ->where('category_id', $product->category_id)
                ->whereKeyNot($product->id)
                ->take(4)->get(),
        ]);
    }
}
