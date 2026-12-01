<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Pesanan milik pelanggan yang sedang login.
 * Setiap akses ke satu pesanan DIPASTIKAN milik user tersebut (anti IDOR).
 */
class OrderController extends Controller
{
    protected function ownOrder(Order $order): Order
    {
        // 404 (bukan 403) agar keberadaan pesanan orang lain tidak terungkap.
        abort_unless($order->user_id === auth()->id(), 404);

        return $order;
    }

    public function index(Request $request)
    {
        return view('account.orders', [
            'orders' => $request->user()->orders()->withCount('items')->latest()->paginate(10),
        ]);
    }

    public function show(Order $order)
    {
        $this->ownOrder($order)->load('items');

        return view('account.order-show', ['order' => $order]);
    }

    public function cancel(Order $order): RedirectResponse
    {
        $this->ownOrder($order);

        if (! $order->canBeCancelledByCustomer()) {
            return back()->with('error', 'Pesanan yang sudah dikonfirmasi tidak bisa dibatalkan sendiri. Silakan hubungi admin.');
        }

        $order->status = 'cancelled';
        $order->save();

        return back()->with('success', 'Pesanan dibatalkan.');
    }

    public function uploadProof(Request $request, Order $order): RedirectResponse
    {
        $this->ownOrder($order);

        if ($order->status === 'cancelled' || $order->payment_status === 'paid') {
            return back()->with('error', 'Bukti pembayaran tidak dapat diunggah untuk pesanan ini.');
        }

        $request->validate([
            'payment_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);

        if ($order->payment_proof) {
            Storage::delete($order->payment_proof);
        }

        $order->payment_proof = $request->file('payment_proof')->store('payment-proofs');
        $order->payment_status = 'waiting_verification';
        $order->save();

        return back()->with('success', 'Bukti pembayaran terkirim. Admin akan memverifikasinya.');
    }

    public function download(Order $order, string $type)
    {
        $this->ownOrder($order);

        $path = match ($type) {
            'design' => $order->design_file,
            'proof' => $order->payment_proof,
            default => null,
        };

        abort_unless($path && Storage::exists($path), 404);

        return Storage::download($path);
    }
}
