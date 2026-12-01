@extends('layouts.app')

@section('title', 'Pesanan Saya — '.config('shop.name'))

@section('content')
@include('partials.page-header', ['title' => 'Pesanan Saya', 'subtitle' => 'Riwayat dan status seluruh pesanan Anda.', 'crumbs' => [['Pesanan Saya']]])

<section class="section-tight">
    <div class="container">
        @if ($orders->isEmpty())
            <div class="empty-state">
                <x-icon name="box" />
                <h3>Belum ada pesanan</h3>
                <p>Pesanan yang Anda buat akan tampil di sini.</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary">Lihat Produk</a>
            </div>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr><th>Kode</th><th>Tanggal</th><th>Item</th><th>Total</th><th>Status</th><th>Pembayaran</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td><strong>{{ $order->code }}</strong></td>
                                <td>{{ $order->created_at->translatedFormat('d M Y, H:i') }}</td>
                                <td>{{ $order->items_count }} produk</td>
                                <td>@rupiah($order->total)</td>
                                <td><span class="badge {{ $order->status_class }}">{{ $order->status_label }}</span></td>
                                <td><span class="badge {{ $order->payment_class }}">{{ $order->payment_label }}</span></td>
                                <td class="text-right"><a href="{{ route('orders.show', $order) }}" class="btn btn-outline btn-sm">Detail</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $orders->links() }}
        @endif
    </div>
</section>
@endsection
