<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Support\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CheckoutController extends Controller
{
    public function create(Cart $cart)
    {
        $lines = $cart->lines();

        if ($lines->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda masih kosong.');
        }

        return view('pages.checkout', [
            'lines' => $lines,
            'subtotal' => $cart->subtotal(),
        ]);
    }

    public function store(Request $request, Cart $cart): RedirectResponse
    {
        $lines = $cart->lines();

        if ($lines->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda masih kosong.');
        }

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{8,30}$/'],
            'delivery_method' => ['required', Rule::in(array_keys(Order::DELIVERY_METHODS))],
            'payment_method' => ['required', Rule::in(array_keys(Order::PAYMENT_METHODS))],
            'shipping_address' => ['required_if:delivery_method,delivery', 'nullable', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'design_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,zip', 'max:20480'],
        ]);

        $order = DB::transaction(function () use ($request, $lines, $data) {
            // Harga dan total dihitung ulang di server dari database (bukan dari form).
            $subtotal = (int) $lines->sum('line_total');

            $order = new Order([
                'code' => Order::generateCode(),
                'user_id' => $request->user()->id,
                'customer_name' => $data['customer_name'],
                'customer_phone' => $data['customer_phone'],
                'delivery_method' => $data['delivery_method'],
                'payment_method' => $data['payment_method'],
                'shipping_address' => $data['delivery_method'] === 'delivery' ? $data['shipping_address'] : null,
                'notes' => $data['notes'] ?? null,
                'subtotal' => $subtotal,
                'shipping_cost' => 0, // dikonfirmasi admin
                'total' => $subtotal,
            ]);

            // File desain disimpan PRIVAT (storage/app/private), tidak bisa diakses lewat URL publik.
            if ($request->hasFile('design_file')) {
                $order->design_file = $request->file('design_file')->store('designs');
            }

            $order->save();

            foreach ($lines as $line) {
                // Ukuran custom disimpan terstruktur (meter) dan juga ditulis di catatan agar
                // tampil di semua halaman pesanan, invoice, dan dashboard admin.
                $specNotes = collect([
                    $line->size_label ? 'Ukuran '.$line->size_label : null,
                    $line->notes,
                ])->filter()->implode(' — ');

                $order->items()->create([
                    'product_id' => $line->product->id,
                    'product_name' => $line->product->name,
                    'unit' => $line->product->unit,
                    'price' => $line->unit_price, // harga satu buah pada ukuran tersebut
                    'quantity' => $line->quantity,
                    'width' => $line->width_cm ? $line->width_cm / 100 : null,
                    'height' => $line->height_cm ? $line->height_cm / 100 : null,
                    'line_total' => $line->line_total,
                    'spec_notes' => $specNotes !== '' ? $specNotes : null,
                ]);
            }

            return $order;
        });

        $cart->clear();

        return redirect()->route('orders.show', $order)
            ->with('success', 'Pesanan berhasil dibuat! Admin akan mengecek pesanan Anda dan mengonfirmasi harga final.');
    }
}
