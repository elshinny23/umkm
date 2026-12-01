<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Cart $cart)
    {
        return view('pages.cart', [
            'lines' => $cart->lines(),
            'subtotal' => $cart->subtotal(),
        ]);
    }

    public function store(Request $request, Product $product, Cart $cart): RedirectResponse
    {
        abort_unless($product->is_active, 404);

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:'.Cart::MAX_QTY],
            'notes' => ['nullable', 'string', 'max:500'],
            ...$this->sizeRules($request, $product),
        ]);

        $cart->add(
            $product,
            (int) $data['quantity'],
            $data['notes'] ?? null,
            $product->allow_custom_size ? Cart::toCm($data['width']) : null,
            $product->allow_custom_size ? Cart::toCm($data['height']) : null,
        );

        if ($request->input('buy_now')) {
            return redirect()->route('cart.index');
        }

        return back()->with('success', '"'.$product->name.'" ditambahkan ke keranjang.');
    }

    public function update(Request $request, string $line, Cart $cart): RedirectResponse
    {
        $product = null;

        foreach ($cart->lines() as $item) {
            if ($item->key === $line) {
                $product = $item->product;
            }
        }

        abort_unless($product, 404);

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:'.Cart::MAX_QTY],
            'notes' => ['nullable', 'string', 'max:500'],
            ...$this->sizeRules($request, $product),
        ]);

        $cart->update(
            $line,
            (int) $data['quantity'],
            $data['notes'] ?? null,
            $product->allow_custom_size ? Cart::toCm($data['width']) : null,
            $product->allow_custom_size ? Cart::toCm($data['height']) : null,
        );

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function destroy(string $line, Cart $cart): RedirectResponse
    {
        $cart->remove($line);

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    public function clear(Cart $cart): RedirectResponse
    {
        $cart->clear();

        return redirect()->route('cart.index')->with('success', 'Keranjang dikosongkan.');
    }

    /**
     * Aturan lebar/tinggi (meter, maks. 2 desimal) hanya untuk produk ukuran custom.
     * Koma desimal gaya Indonesia ("1,5") diubah menjadi titik sebelum divalidasi.
     */
    protected function sizeRules(Request $request, Product $product): array
    {
        if (! $product->allow_custom_size) {
            return [];
        }

        $request->merge([
            'width' => str_replace(',', '.', trim((string) $request->input('width'))),
            'height' => str_replace(',', '.', trim((string) $request->input('height'))),
        ]);

        $bounds = ['required', 'numeric', 'decimal:0,2', 'between:'.$product->min_size.','.$product->max_size];

        return ['width' => $bounds, 'height' => $bounds];
    }
}
