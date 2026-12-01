@extends('layouts.app')

@section('title', 'Pesanan '.$order->code.' — '.config('shop.name'))

@section('content')
@php
    $flow = ['pending', 'confirmed', 'production', 'ready', 'completed'];
    $currentIndex = array_search($order->status, $flow, true);
@endphp

@include('partials.page-header', [
    'title' => 'Pesanan '.$order->code,
    'crumbs' => [['Pesanan Saya', route('orders.index')], [$order->code]],
])

<section class="section-tight">
    <div class="container">

        @if ($order->status === 'cancelled')
            <div class="alert alert-error"><x-icon name="alert" /> <span>Pesanan ini telah dibatalkan.</span></div>
        @else
            <ol class="progress" aria-label="Status pesanan">
                @foreach ($flow as $i => $key)
                    <li class="{{ $currentIndex !== false && $i <= $currentIndex ? 'done' : '' }} {{ $i === $currentIndex ? 'current' : '' }}">
                        <span class="dot">{{ $i + 1 }}</span>
                        <span class="label">{{ \App\Models\Order::STATUSES[$key]['label'] }}</span>
                    </li>
                @endforeach
            </ol>
        @endif

        <div class="cart-layout">
            <div class="stack">
                <div class="card">
                    <h2>Produk dipesan</h2>
                    <div class="table-wrap">
                        <table class="table">
                            <thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th class="text-right">Subtotal</th></tr></thead>
                            <tbody>
                                @foreach ($order->items as $item)
                                    <tr>
                                        <td><strong>{{ $item->product_name }}</strong>
                                            @if ($item->spec_notes)<br><small class="muted">{{ $item->spec_notes }}</small>@endif
                                        </td>
                                        <td>@rupiah($item->price)</td>
                                        <td>{{ number_format($item->quantity, 0, ',', '.') }} {{ $item->unit }}</td>
                                        <td class="text-right">@rupiah($item->line_total)</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card">
                    <h2>Informasi pesanan</h2>
                    <dl class="spec-list">
                        <div><dt>Pemesan</dt><dd>{{ $order->customer_name }} · {{ $order->customer_phone }}</dd></div>
                        <div><dt>Pengambilan</dt><dd>{{ $order->delivery_label }}</dd></div>
                        @if ($order->shipping_address)<div><dt>Alamat kirim</dt><dd>{{ $order->shipping_address }}</dd></div>@endif
                        <div><dt>Metode bayar</dt><dd>{{ $order->payment_method_label }}</dd></div>
                        <div><dt>Dibuat</dt><dd>{{ $order->created_at->translatedFormat('d F Y, H:i') }}</dd></div>
                        @if ($order->notes)<div><dt>Catatan Anda</dt><dd>{{ $order->notes }}</dd></div>@endif
                        @if ($order->admin_notes)<div><dt>Catatan admin</dt><dd>{{ $order->admin_notes }}</dd></div>@endif
                        @if ($order->design_file)
                            <div><dt>File desain</dt><dd><a href="{{ route('orders.download', [$order, 'design']) }}"><x-icon name="download" /> Unduh file desain</a></dd></div>
                        @endif
                    </dl>
                    @if ($order->delivery_method === 'pickup')
                        <div class="pickup-location mt-sm">
                            <div class="pickup-location-head">
                                <x-icon name="map-pin" />
                                <div>
                                    <strong>Lokasi pengambilan ({{ config('shop.name') }})</strong>
                                    <span>{{ config('shop.contact.address') }}</span>
                                </div>
                            </div>
                            @include('partials.google-map', ['class' => 'map-frame-sm'])
                        </div>
                    @endif
                </div>
            </div>

            <aside class="stack">
                <div class="summary-card">
                    <h2>Pembayaran</h2>
                    <dl class="summary">
                        <div><dt>Subtotal</dt><dd>@rupiah($order->subtotal)</dd></div>
                        <div><dt>Ongkos kirim</dt><dd>@if ($order->shipping_cost > 0) @rupiah($order->shipping_cost) @else <span class="muted">{{ $order->delivery_method === 'pickup' ? 'Gratis' : 'Menunggu konfirmasi' }}</span> @endif</dd></div>
                    </dl>
                    <div class="summary-total"><span>Total</span><strong>@rupiah($order->total)</strong></div>
                    <p><span class="badge {{ $order->payment_class }}">{{ $order->payment_label }}</span> <span class="badge {{ $order->status_class }}">{{ $order->status_label }}</span></p>

                    @if ($order->payment_method === 'transfer' && $order->status !== 'cancelled' && $order->payment_status !== 'paid')
                        <h3 class="mt-sm">Transfer ke</h3>
                        <ul class="bank-list">
                            @foreach (config('shop.bank_accounts') as $bank)
                                <li><strong>{{ $bank['bank'] }}</strong> <span>{{ $bank['number'] }}</span> <small>a.n. {{ $bank['holder'] }}</small></li>
                            @endforeach
                        </ul>
                        <p class="muted small">Transfer setelah admin mengonfirmasi total akhir (termasuk ongkos kirim bila ada).</p>

                        <form action="{{ route('orders.proof', $order) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label for="payment_proof">Unggah bukti pembayaran</label>
                                <input type="file" id="payment_proof" name="payment_proof" accept=".jpg,.jpeg,.png,.pdf" required>
                                <small class="hint">JPG, PNG, atau PDF, maks. 5 MB.</small>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block"><x-icon name="upload" /> Kirim Bukti</button>
                        </form>
                    @endif

                    @if ($order->payment_proof)
                        <p class="small"><a href="{{ route('orders.download', [$order, 'proof']) }}"><x-icon name="file" /> Lihat bukti yang sudah diunggah</a></p>
                    @endif
                </div>

                @if ($order->canBeCancelledByCustomer())
                    <form action="{{ route('orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Batalkan pesanan ini?')">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn btn-danger-outline btn-block">Batalkan Pesanan</button>
                    </form>
                @endif

                <a href="https://wa.me/{{ config('shop.contact.whatsapp') }}?text={{ urlencode('Halo, saya ingin menanyakan pesanan '.$order->code) }}" target="_blank" rel="noopener" class="btn btn-wa btn-block"><x-icon name="message" /> Tanya pesanan ini</a>
            </aside>
        </div>
    </div>
</section>
@endsection
