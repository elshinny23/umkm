<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Collection;

/**
 * Keranjang belanja berbasis session.
 *
 * Yang disimpan di session hanya: id produk, jumlah, catatan, dan (untuk produk ukuran custom)
 * lebar & tinggi dalam sentimeter bulat. HARGA tidak pernah disimpan/dipercaya dari browser:
 * selalu dihitung ulang dari database setiap kali keranjang ditampilkan atau pesanan dibuat.
 *
 * Kunci baris: "{id}" untuk produk biasa, "{id}-{lebarCm}x{tinggiCm}" untuk ukuran custom,
 * sehingga produk yang sama dengan ukuran berbeda menjadi baris terpisah.
 */
class Cart
{
    public const KEY = 'cart';
    public const MAX_QTY = 100000;
    public const KEY_PATTERN = '[0-9]+(-[0-9]+x[0-9]+)?';

    /** Meter (mis. 1.5 atau "1,5") -> sentimeter bulat. */
    public static function toCm(float|int|string $meters): int
    {
        return (int) round((float) str_replace(',', '.', (string) $meters) * 100);
    }

    public static function makeKey(Product $product, ?int $widthCm, ?int $heightCm): string
    {
        return $product->allow_custom_size && $widthCm && $heightCm
            ? $product->id.'-'.$widthCm.'x'.$heightCm
            : (string) $product->id;
    }

    /** @return array<string, array{product_id:int, quantity:int, notes:?string, width_cm:?int, height_cm:?int}> */
    protected function raw(): array
    {
        return session(self::KEY, []);
    }

    protected function save(array $items): void
    {
        session([self::KEY => $items]);
    }

    protected function clampQty(Product $product, int $qty): int
    {
        return max($product->min_order, min($qty, self::MAX_QTY));
    }

    public function add(Product $product, int $qty, ?string $notes = null, ?int $widthCm = null, ?int $heightCm = null): void
    {
        if (! $product->allow_custom_size) {
            $widthCm = $heightCm = null;
        }

        $items = $this->raw();
        $key = self::makeKey($product, $widthCm, $heightCm);
        $current = $items[$key]['quantity'] ?? 0;

        $items[$key] = [
            'product_id' => $product->id,
            'quantity' => $this->clampQty($product, $current + $qty),
            'notes' => $notes !== null && $notes !== '' ? $notes : ($items[$key]['notes'] ?? null),
            'width_cm' => $widthCm,
            'height_cm' => $heightCm,
        ];

        $this->save($items);
    }

    /**
     * Ubah jumlah/catatan (dan ukuran, untuk baris ukuran custom). Mengembalikan kunci baris yang baru.
     */
    public function update(string $key, int $qty, ?string $notes = null, ?int $widthCm = null, ?int $heightCm = null): ?string
    {
        $items = $this->raw();

        if (! isset($items[$key])) {
            return null;
        }

        $item = $items[$key];
        $product = Product::active()->find($item['product_id'] ?? (int) $key);

        if (! $product) {
            return null;
        }

        $widthCm = $product->allow_custom_size ? ($widthCm ?: ($item['width_cm'] ?? null)) : null;
        $heightCm = $product->allow_custom_size ? ($heightCm ?: ($item['height_cm'] ?? null)) : null;
        $newKey = self::makeKey($product, $widthCm, $heightCm);

        unset($items[$key]);

        $items[$newKey] = [
            'product_id' => $product->id,
            'quantity' => $this->clampQty($product, $qty),
            'notes' => $notes !== null && $notes !== '' ? $notes : null,
            'width_cm' => $widthCm,
            'height_cm' => $heightCm,
        ];

        $this->save($items);

        return $newKey;
    }

    public function remove(string $key): void
    {
        $items = $this->raw();
        unset($items[$key]);
        $this->save($items);
    }

    public function clear(): void
    {
        session()->forget(self::KEY);
    }

    /**
     * Baris keranjang dengan data produk TERBARU dari database.
     * Produk yang dihapus/dinonaktifkan, atau ukuran custom yang tidak lagi valid, dibuang otomatis.
     *
     * @return Collection<int, object{key:string, product:Product, quantity:int, notes:?string, width_cm:?int, height_cm:?int, size_label:?string, unit_price:int, line_total:int}>
     */
    public function lines(): Collection
    {
        $items = $this->raw();

        if (! $items) {
            return collect();
        }

        $ids = collect($items)->map(fn ($item, $key) => (int) ($item['product_id'] ?? $key))->unique()->all();
        $products = Product::active()->whereIn('id', $ids)->get()->keyBy('id');

        $clean = [];
        $lines = collect();

        foreach ($items as $key => $item) {
            $key = (string) $key;
            $product = $products->get((int) ($item['product_id'] ?? $key));

            if (! $product) {
                continue;
            }

            $w = $item['width_cm'] ?? null;
            $h = $item['height_cm'] ?? null;

            if ($product->allow_custom_size) {
                // Ukuran wajib ada dan harus masih dalam batas yang diatur admin.
                if (! $w || ! $h
                    || $w < (int) round($product->min_size * 100) || $h < (int) round($product->min_size * 100)
                    || $w > (int) round($product->max_size * 100) || $h > (int) round($product->max_size * 100)) {
                    continue;
                }
            } else {
                $w = $h = null;
            }

            $qty = $this->clampQty($product, (int) $item['quantity']);
            $unit = $product->unitPrice($w, $h);
            $cleanKey = self::makeKey($product, $w, $h);

            $clean[$cleanKey] = [
                'product_id' => $product->id,
                'quantity' => $qty,
                'notes' => $item['notes'] ?? null,
                'width_cm' => $w,
                'height_cm' => $h,
            ];

            $lines->push((object) [
                'key' => $cleanKey,
                'product' => $product,
                'quantity' => $qty,
                'notes' => $item['notes'] ?? null,
                'width_cm' => $w,
                'height_cm' => $h,
                'size_label' => $w && $h ? Format::sizeLabel($w, $h) : null,
                'unit_price' => $unit,
                'line_total' => $unit * $qty,
            ]);
        }

        if ($clean !== $items) {
            $this->save($clean);
        }

        return $lines;
    }

    public function subtotal(): int
    {
        return (int) $this->lines()->sum('line_total');
    }

    public function count(): int
    {
        return count($this->raw());
    }
}
