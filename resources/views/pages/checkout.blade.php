@extends('layouts.app')

@section('title', 'Checkout — '.config('shop.name'))

@section('content')
@php($user = auth()->user())

@include('partials.page-header', ['title' => 'Checkout', 'crumbs' => [['Keranjang', route('cart.index')], ['Checkout']]])

<section class="section-tight">
    <div class="container">
        <form action="{{ route('checkout.store') }}" method="POST" enctype="multipart/form-data" class="cart-layout" novalidate>
            @csrf

            <div class="checkout-form">
                <div class="card">
                    <h2>Data pemesan</h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="customer_name">Nama lengkap</label>
                            <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name', $user->name) }}" required maxlength="120">
                        </div>
                        <div class="form-group">
                            <label for="customer_phone">No. WhatsApp / telepon</label>
                            <input type="tel" id="customer_phone" name="customer_phone" value="{{ old('customer_phone', $user->phone) }}" required maxlength="30" placeholder="08xxxxxxxxxx">
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h2>Pengambilan pesanan</h2>
                    <div class="option-list">
                        @foreach (\App\Models\Order::DELIVERY_METHODS as $value => $label)
                            <label class="option">
                                <input type="radio" name="delivery_method" value="{{ $value }}" @checked(old('delivery_method', 'pickup') === $value) data-delivery>
                                <span><strong>{{ $label }}</strong>
                                    <small>{{ $value === 'pickup' ? 'Gratis. Ambil di toko setelah pesanan siap.' : 'Ongkos kirim dihitung dan dikonfirmasi admin sebelum pembayaran.' }}</small>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    <div class="pickup-location" data-pickup-group>
                        <div class="pickup-location-head">
                            <x-icon name="map-pin" />
                            <div>
                                <strong>Lokasi ambil di toko ({{ config('shop.name') }})</strong>
                                <span>{{ config('shop.contact.address') }}</span>
                            </div>
                        </div>
                        @include('partials.google-map', ['class' => 'map-frame-sm'])
                    </div>
                    <div class="form-group" data-address-group>
                        <label for="shipping_address">Alamat pengiriman</label>
                        <textarea id="shipping_address" name="shipping_address" rows="3" maxlength="500" placeholder="Nama jalan, nomor, kelurahan, kecamatan, kota, kode pos">{{ old('shipping_address', $user->address) }}</textarea>
                    </div>
                </div>

                <div class="card">
                    <h2>Pembayaran</h2>
                    <div class="option-list">
                        @foreach (\App\Models\Order::PAYMENT_METHODS as $value => $label)
                            <label class="option">
                                <input type="radio" name="payment_method" value="{{ $value }}" @checked(old('payment_method', 'transfer') === $value)>
                                <span><strong>{{ $label }}</strong>
                                    <small>{{ $value === 'transfer' ? 'Transfer setelah admin mengonfirmasi harga final, lalu unggah bukti pembayaran.' : 'Bayar tunai/QRIS saat mengambil pesanan di toko.' }}</small>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    <ul class="bank-list">
                        @foreach (config('shop.bank_accounts') as $bank)
                            <li><strong>{{ $bank['bank'] }}</strong> <span>{{ $bank['number'] }}</span> <small>a.n. {{ $bank['holder'] }}</small></li>
                        @endforeach
                    </ul>
                </div>

                <div class="card">
                    <h2>File desain &amp; catatan</h2>
                    <div class="form-group">
                        <label for="design_file">Unggah file desain <small>(opsional — PDF, JPG, PNG, atau ZIP, maks. 20 MB)</small></label>
                        <input type="file" id="design_file" name="design_file" accept=".pdf,.jpg,.jpeg,.png,.zip">
                        <small class="hint">Belum punya desain? Kosongkan dan jelaskan kebutuhan Anda di catatan, tim kami akan menghubungi Anda.</small>
                    </div>
                    <div class="form-group">
                        <label for="notes">Catatan untuk admin <small>(opsional)</small></label>
                        <textarea id="notes" name="notes" rows="3" maxlength="1000" placeholder="Contoh: butuh sebelum hari Jumat, warna logo harus sama dengan contoh.">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

            <aside class="summary-card">
                <h2>Pesanan Anda</h2>
                <ul class="mini-lines">
                    @foreach ($lines as $line)
                        <li>
                            <img src="{{ $line->product->image_url }}" alt="" loading="lazy">
                            <span>
                                <strong>{{ $line->product->name }}</strong>
                                @if ($line->size_label)<small>Ukuran {{ $line->size_label }}</small>@endif
                                <small>{{ number_format($line->quantity, 0, ',', '.') }} {{ $line->product->unit }} × @rupiah($line->unit_price)</small>
                                @if ($line->notes)<small class="note">{{ $line->notes }}</small>@endif
                            </span>
                            <b>@rupiah($line->line_total)</b>
                        </li>
                    @endforeach
                </ul>
                <dl class="summary">
                    <div><dt>Subtotal</dt><dd>@rupiah($subtotal)</dd></div>
                    <div><dt>Ongkos kirim</dt><dd class="muted">Dikonfirmasi admin</dd></div>
                </dl>
                <div class="summary-total"><span>Total</span><strong>@rupiah($subtotal)</strong></div>
                <button type="submit" class="btn btn-primary btn-lg btn-block">Buat Pesanan <x-icon name="check" /></button>
                <p class="muted small center">Dengan menekan tombol ini, pesanan Anda diteruskan ke admin untuk dicek. Pembayaran dilakukan setelah harga final dikonfirmasi.</p>
            </aside>
        </form>
    </div>
</section>
@endsection
