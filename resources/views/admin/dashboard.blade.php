@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
@php($maxCount = max(1, $chart->max('count')))

<div class="stat-grid">
    <div class="stat-card">
        <span class="stat-icon bg-blue"><x-icon name="box" /></span>
        <div><small>Total pesanan</small><strong>{{ number_format($stats['orders'], 0, ',', '.') }}</strong></div>
    </div>
    <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="stat-card">
        <span class="stat-icon bg-yellow"><x-icon name="clock" /></span>
        <div><small>Menunggu konfirmasi</small><strong>{{ $stats['pending'] }}</strong></div>
    </a>
    <div class="stat-card">
        <span class="stat-icon bg-pink"><x-icon name="printer" /></span>
        <div><small>Sedang diproses</small><strong>{{ $stats['production'] }}</strong></div>
    </div>
    <div class="stat-card">
        <span class="stat-icon bg-green"><x-icon name="dollar" /></span>
        <div><small>Pendapatan bulan ini</small><strong>@rupiah($monthRevenue)</strong></div>
    </div>
    <div class="stat-card">
        <span class="stat-icon bg-dark"><x-icon name="dollar" /></span>
        <div><small>Total pendapatan (lunas)</small><strong>@rupiah($revenue)</strong></div>
    </div>
    <a href="{{ route('admin.orders.index', ['pembayaran' => 'waiting_verification']) }}" class="stat-card">
        <span class="stat-icon bg-yellow"><x-icon name="file" /></span>
        <div><small>Bukti bayar perlu dicek</small><strong>{{ $stats['waitingPayment'] }}</strong></div>
    </a>
    <div class="stat-card">
        <span class="stat-icon bg-blue"><x-icon name="tag" /></span>
        <div><small>Produk</small><strong>{{ $stats['products'] }}</strong></div>
    </div>
    <div class="stat-card">
        <span class="stat-icon bg-green"><x-icon name="users" /></span>
        <div><small>Pelanggan terdaftar</small><strong>{{ $stats['customers'] }}</strong></div>
    </div>
</div>

<div class="admin-grid">
    <section class="panel">
        <div class="panel-head"><h2>Pesanan 6 bulan terakhir</h2></div>
        <div class="bar-chart" role="img" aria-label="Grafik jumlah pesanan per bulan">
            @foreach ($chart as $bar)
                <div class="bar">
                    <span class="bar-value">{{ $bar['count'] }}</span>
                    <span class="bar-fill" style="height: {{ max(4, round($bar['count'] / $maxCount * 100)) }}%"></span>
                    <span class="bar-label">{{ $bar['label'] }}</span>
                </div>
            @endforeach
        </div>
    </section>

    <section class="panel">
        <div class="panel-head"><h2>Status pesanan</h2></div>
        <ul class="status-list">
            @foreach (\App\Models\Order::STATUSES as $key => $meta)
                <li>
                    <a href="{{ route('admin.orders.index', ['status' => $key]) }}">
                        <span class="badge {{ $meta['class'] }}">{{ $meta['label'] }}</span>
                        <strong>{{ $statusCounts[$key] ?? 0 }}</strong>
                    </a>
                </li>
            @endforeach
        </ul>
        @if ($stats['unread'] > 0)
            <a href="{{ route('admin.messages.index') }}" class="notice"><x-icon name="inbox" /> {{ $stats['unread'] }} pesan baru belum dibaca</a>
        @endif
    </section>
</div>

<section class="panel">
    <div class="panel-head">
        <h2>Pesanan terbaru</h2>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline btn-sm">Semua pesanan</a>
    </div>
    @if ($recentOrders->isEmpty())
        <p class="muted">Belum ada pesanan masuk.</p>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Kode</th><th>Pelanggan</th><th>Tanggal</th><th>Total</th><th>Status</th><th>Pembayaran</th><th></th></tr></thead>
                <tbody>
                    @foreach ($recentOrders as $order)
                        <tr>
                            <td><strong>{{ $order->code }}</strong></td>
                            <td>{{ $order->customer_name }}</td>
                            <td>{{ $order->created_at->translatedFormat('d M Y, H:i') }}</td>
                            <td>@rupiah($order->total)</td>
                            <td><span class="badge {{ $order->status_class }}">{{ $order->status_label }}</span></td>
                            <td><span class="badge {{ $order->payment_class }}">{{ $order->payment_label }}</span></td>
                            <td class="text-right"><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-outline btn-sm">Kelola</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
