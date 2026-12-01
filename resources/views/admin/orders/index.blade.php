@extends('layouts.admin')

@section('title', 'Pesanan')
@section('heading', 'Kelola Pesanan')

@section('content')
<section class="panel">
    <div class="panel-head">
        <form method="GET" class="filter-inline">
            <input type="search" name="q" value="{{ $search }}" placeholder="Kode / nama / telepon" aria-label="Cari pesanan">
            <select name="status" aria-label="Status pesanan" onchange="this.form.submit()">
                <option value="">Semua status</option>
                @foreach (\App\Models\Order::STATUSES as $key => $meta)
                    <option value="{{ $key }}" @selected($status === $key)>{{ $meta['label'] }}</option>
                @endforeach
            </select>
            <select name="pembayaran" aria-label="Status pembayaran" onchange="this.form.submit()">
                <option value="">Semua pembayaran</option>
                @foreach (\App\Models\Order::PAYMENT_STATUSES as $key => $meta)
                    <option value="{{ $key }}" @selected($payment === $key)>{{ $meta['label'] }}</option>
                @endforeach
            </select>
            <button class="btn btn-outline btn-sm" type="submit">Filter</button>
        </form>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Kode</th><th>Pelanggan</th><th>Tanggal</th><th>Item</th><th>Total</th><th>Status</th><th>Pembayaran</th><th></th></tr></thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td><strong>{{ $order->code }}</strong></td>
                        <td>{{ $order->customer_name }}<br><small class="muted">{{ $order->customer_phone }}</small></td>
                        <td>{{ $order->created_at->translatedFormat('d M Y, H:i') }}</td>
                        <td>{{ $order->items_count }}</td>
                        <td>@rupiah($order->total)</td>
                        <td><span class="badge {{ $order->status_class }}">{{ $order->status_label }}</span></td>
                        <td><span class="badge {{ $order->payment_class }}">{{ $order->payment_label }}</span></td>
                        <td class="text-right"><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-outline btn-sm">Kelola</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="muted center">Tidak ada pesanan yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $orders->links() }}
</section>
@endsection
