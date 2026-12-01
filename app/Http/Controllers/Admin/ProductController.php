<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = mb_substr(trim((string) $request->query('q', '')), 0, 100);
        $category = (int) $request->query('kategori', 0);

        $products = Product::with('category')
            ->when($search !== '', fn ($q) => $q->where('name', 'like', '%'.addcslashes($search, '%_\\').'%'))
            ->when($category > 0, fn ($q) => $q->where('category_id', $category))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'categories' => Category::orderBy('name')->get(),
            'search' => $search,
            'category' => $category,
        ]);
    }

    public function create()
    {
        return view('admin.products.form', [
            'product' => new Product(['unit' => 'pcs', 'min_order' => 1, 'estimated_days' => 3, 'is_active' => true, 'allow_custom_size' => false, 'min_size' => 0.1, 'max_size' => 10]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['name']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('uploads/products', 'public');
        }

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            Product::deleteUploaded($product->image);
            $data['image'] = $request->file('image')->store('uploads/products', 'public');
        }

        $product->update($data); // slug dibiarkan tetap agar URL produk stabil

        return redirect()->route('admin.products.index')->with('success', 'Produk diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        Product::deleteUploaded($product->image);
        $product->delete(); // riwayat pesanan tetap aman (nama & harga tersimpan di order_items)

        return redirect()->route('admin.products.index')->with('success', 'Produk dihapus.');
    }

    protected function validated(Request $request): array
    {
        // Koma desimal gaya Indonesia ("0,5") diterima juga.
        foreach (['min_size', 'max_size'] as $field) {
            if ($request->has($field)) {
                $request->merge([$field => str_replace(',', '.', trim((string) $request->input($field)))]);
            }
        }

        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'short_description' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'specifications_text' => ['nullable', 'string', 'max:3000'],
            'price' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'unit' => ['required', 'string', 'max:30'],
            'min_order' => ['required', 'integer', 'min:1', 'max:100000'],
            'estimated_days' => ['required', 'integer', 'min:0', 'max:365'],
            // Ukuran custom (tombol on/off): harga di atas dihitung per 1 m² (1 x 1 meter).
            'allow_custom_size' => ['nullable', 'boolean'],
            'min_size' => ['exclude_unless:allow_custom_size,1', 'required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:100'],
            'max_size' => ['exclude_unless:allow_custom_size,1', 'required', 'numeric', 'decimal:0,2', 'gte:min_size', 'max:100'],
            // SVG sengaja tidak diizinkan pada upload (bisa memuat script).
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $data['specifications'] = $this->parseSpecifications($data['specifications_text'] ?? '');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');
        $data['allow_custom_size'] = $request->boolean('allow_custom_size');

        unset($data['specifications_text'], $data['image']);

        return $data;
    }

    /** "Ukuran: A5" per baris -> [['label'=>'Ukuran','value'=>'A5'], ...] */
    protected function parseSpecifications(string $text): array
    {
        $out = [];

        foreach (preg_split('/\R/', $text) as $line) {
            $line = trim($line);

            if ($line === '' || ! str_contains($line, ':')) {
                continue;
            }

            [$label, $value] = array_map('trim', explode(':', $line, 2));

            if ($label !== '' && $value !== '') {
                $out[] = ['label' => $label, 'value' => $value];
            }
        }

        return $out;
    }

    protected function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'produk';
        $slug = $base;
        $i = 2;

        while (Product::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
