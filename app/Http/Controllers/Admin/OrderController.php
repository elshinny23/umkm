<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = (string) $request->query('status', '');
        $payment = (string) $request->query('pembayaran', '');
        $search = mb_substr(trim((string) $request->query('q', '')), 0, 100);

        $orders = Order::withCount('items')
            ->when(isset(Order::STATUSES[$status]), fn ($q) => $q->where('status', $status))
            ->when(isset(Order::PAYMENT_STATUSES[$payment]), fn ($q) => $q->where('payment_status', $payment))
            ->when($search !== '', function ($q) use ($search) {
                $like = '%'.addcslashes($search, '%_\\').'%';
                $q->where(fn ($w) => $w->where('code', 'like', $like)
                    ->orWhere('customer_name', 'like', $like)
                    ->orWhere('customer_phone', 'like', $like));
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', compact('orders', 'status', 'payment', 'search'));
    }

    public function show(Order $order)
    {
        $order->load(['items', 'user']);

        return view('admin.orders.show', ['order' => $order]);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Order::STATUSES))],
            'payment_status' => ['required', Rule::in(array_keys(Order::PAYMENT_STATUSES))],
            'shipping_cost' => ['required', 'integer', 'min:0', 'max:100000000'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        // status/payment_status tidak fillable, jadi diisi eksplisit di sini (hanya admin yang sampai ke sini).
        $order->status = $data['status'];
        $order->payment_status = $data['payment_status'];
        $order->shipping_cost = (int) $data['shipping_cost'];
        $order->admin_notes = $data['admin_notes'] ?? null;
        $order->total = $order->subtotal + $order->shipping_cost;
        $order->save();

        return back()->with('success', 'Pesanan '.$order->code.' diperbarui.');
    }

    public function invoice(Order $order)
    {
        $order->load('items');

        return view('admin.orders.invoice', ['order' => $order]);
    }

    public function download(Order $order, string $type)
    {
        $path = match ($type) {
            'design' => $order->design_file,
            'proof' => $order->payment_proof,
            default => null,
        };

        abort_unless($path && Storage::exists($path), 404);

        return Storage::download($path);
    }
}
