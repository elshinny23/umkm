@extends('layouts.admin')

@section('title', 'Pesanan '.$order->code)
@section('heading', 'Pesanan '.$order->code)

@section('content')
<div class="detail-grid">
    <div>
        <section class="panel">
            <div class="panel-head">
                <h2>Produk dipesan</h2>
                <a href="{{ route('admin.orders.invoice', $order) }}" target="_blank" class="btn btn-outline btn-sm"><x-icon name="file" /> Invoice / Cetak</a>
            </div>
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th class="text-right">Subtotal</th></tr></thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            <tr>
                                <td><strong>{{ $item->product_name }}</strong>
                                    @if ($item->spec_notes)<br><small class="muted">{{ $item->spec_notes }}</small>@endif</td>
                                <td>@rupiah($item->price)</td>
                                <td>{{ number_format($item->quantity, 0, ',', '.') }} {{ $item->unit }}</td>
                                <td class="text-right">@rupiah($item->line_total)</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <dl class="summary mt-sm">
                <div><dt>Subtotal</dt><dd>@rupiah($order->subtotal)</dd></div>
                <div><dt>Ongkos kirim</dt><dd>@rupiah($order->shipping_cost)</dd></div>
            </dl>
            <div class="summary-total"><span>Total</span><strong>@rupiah($order->total)</strong></div>
        </section>

        <section class="panel">
            <div class="panel-head"><h2>Informasi pelanggan</h2></div>
            <dl class="spec-list">
                <div><dt>Nama</dt><dd>{{ $order->customer_name }}</dd></div>
                <div><dt>Telepon / WhatsApp</dt><dd>
                    {{ $order->customer_phone }}
                    <a href="https://wa.me/{{ \App\Support\Format::whatsappNumber($order->customer_phone) }}" target="_blank" rel="noopener" class="btn btn-wa btn-sm">Chat</a>
                </dd></div>
                <div><dt>Akun</dt><dd>{{ $order->user?->email ?? '—' }}</dd></div>
                <div><dt>Pengambilan</dt><dd>{{ $order->delivery_label }}</dd></div>
                @if ($order->shipping_address)<div><dt>Alamat kirim</dt><dd>{{ $order->shipping_address }}</dd></div>@endif
                <div><dt>Metode bayar</dt><dd>{{ $order->payment_method_label }}</dd></div>
                @if ($order->notes)<div><dt>Catatan pelanggan</dt><dd>{{ $order->notes }}</dd></div>@endif
                <div><dt>Dibuat</dt><dd>{{ $order->created_at->translatedFormat('d F Y, H:i') }}</dd></div>
            </dl>
            <div class="form-actions">
                @if ($order->design_file)
                    <a href="{{ route('admin.orders.download', [$order, 'design']) }}" class="btn btn-outline btn-sm"><x-icon name="download" /> File desain</a>
                @else
                    <span class="muted small">Pelanggan belum mengunggah file desain.</span>
                @endif
                @if ($order->payment_proof)
                    <a href="{{ route('admin.orders.download', [$order, 'proof']) }}" class="btn btn-outline btn-sm"><x-icon name="download" /> Bukti pembayaran</a>
                @endif
            </div>
        </section>
    </div>

    <aside>
        <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="panel">
            @csrf @method('PUT')
            <div class="panel-head"><h2>Perbarui pesanan</h2></div>
            <div class="form-group">
                <label for="status">Status produksi</label>
                <select id="status" name="status" required>
                    @foreach (\App\Models\Order::STATUSES as $key => $meta)
                        <option value="{{ $key }}" @selected(old('status', $order->status) === $key)>{{ $meta['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="payment_status">Status pembayaran</label>
                <select id="payment_status" name="payment_status" required>
                    @foreach (\App\Models\Order::PAYMENT_STATUSES as $key => $meta)
                        <option value="{{ $key }}" @selected(old('payment_status', $order->payment_status) === $key)>{{ $meta['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="shipping_cost">Ongkos kirim (Rp)</label>
                <input type="number" id="shipping_cost" name="shipping_cost" min="0" max="100000000" step="1" value="{{ old('shipping_cost', $order->shipping_cost) }}" required>
            </div>
            <div class="form-group">
                <label for="admin_notes">Catatan internal / untuk pelanggan</label>
                <textarea id="admin_notes" name="admin_notes" rows="4" maxlength="1000">{{ old('admin_notes', $order->admin_notes) }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Simpan perubahan</button>
        </form>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-link">&larr; Kembali ke daftar</a>
    </aside>
</div>
@endsection
