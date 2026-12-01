@extends('layouts.app')

@section('title', 'Keranjang — '.config('shop.name'))

@section('content')
@include('partials.page-header', ['title' => 'Keranjang Belanja', 'crumbs' => [['Keranjang']]])

<section class="section-tight">
    <div class="container">
        @if ($lines->isEmpty())
            <div class="empty-state">
                <x-icon name="cart" />
                <h3>Keranjang Anda masih kosong</h3>
                <p>Telusuri katalog dan tambahkan produk yang ingin dicetak.</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary">Mulai Belanja</a>
            </div>
        @else
            <div class="cart-layout">
                <div class="cart-lines">
                    @foreach ($lines as $line)
                        <article class="cart-line">
                            <a href="{{ route('products.show', $line->product) }}" class="cart-thumb">
                                <img src="{{ $line->product->image_url }}" alt="{{ $line->product->name }}" loading="lazy">
                            </a>
                            <div class="cart-info">
                                <h3><a href="{{ route('products.show', $line->product) }}">{{ $line->product->name }}</a></h3>
                                @php($uid = md5($line->key))
                                @if ($line->size_label)
                                    <p class="muted small"><x-icon name="ruler" class="inline-icon" /> Ukuran {{ $line->size_label }} · @rupiah($line->unit_price) / buah <span class="muted">(@rupiah($line->product->price) / m²)</span></p>
                                @else
                                    <p class="muted small">@rupiah($line->unit_price) / {{ $line->product->unit }} · Min. {{ number_format($line->product->min_order, 0, ',', '.') }} {{ $line->product->unit }}</p>
                                @endif

                                <form action="{{ route('cart.update', $line->key) }}" method="POST" class="cart-edit">
                                    @csrf @method('PATCH')
                                    @if ($line->size_label)
                                        <div class="form-group">
                                            <label for="w-{{ $uid }}">Lebar (m)</label>
                                            <input type="text" inputmode="decimal" id="w-{{ $uid }}" name="width" value="{{ \App\Support\Format::number($line->width_cm / 100) }}" required class="input-size">
                                        </div>
                                        <div class="form-group">
                                            <label for="h-{{ $uid }}">Tinggi (m)</label>
                                            <input type="text" inputmode="decimal" id="h-{{ $uid }}" name="height" value="{{ \App\Support\Format::number($line->height_cm / 100) }}" required class="input-size">
                                        </div>
                                    @endif
                                    <div class="form-group">
                                        <label for="qty-{{ $uid }}">Jumlah</label>
                                        <input type="number" id="qty-{{ $uid }}" name="quantity" value="{{ $line->quantity }}" min="{{ $line->product->min_order }}" max="100000" required>
                                    </div>
                                    <div class="form-group grow">
                                        <label for="notes-{{ $uid }}">Spesifikasi / catatan</label>
                                        <input type="text" id="notes-{{ $uid }}" name="notes" value="{{ $line->notes }}" maxlength="500" placeholder="Bahan, finishing...">
                                    </div>
                                    <button type="submit" class="btn btn-outline btn-sm">Simpan</button>
                                </form>
                            </div>
                            <div class="cart-total">
                                <strong>@rupiah($line->line_total)</strong>
                                <form action="{{ route('cart.destroy', $line->key) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="link-danger"><x-icon name="trash" /> Hapus</button>
                                </form>
                            </div>
                        </article>
                    @endforeach

                    <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Kosongkan seluruh keranjang?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="link-danger">Kosongkan keranjang</button>
                    </form>
                </div>

                <aside class="summary-card">
                    <h2>Ringkasan</h2>
                    <dl class="summary">
                        <div><dt>Subtotal ({{ $lines->count() }} produk)</dt><dd>@rupiah($subtotal)</dd></div>
                        <div><dt>Ongkos kirim</dt><dd class="muted">Dikonfirmasi admin</dd></div>
                    </dl>
                    <div class="summary-total"><span>Total sementara</span><strong>@rupiah($subtotal)</strong></div>

                    @auth
                        <a href="{{ route('checkout.create') }}" class="btn btn-primary btn-lg btn-block">Lanjut ke Checkout <x-icon name="arrow-right" /></a>
                    @else
                        <a href="{{ route('checkout.create') }}" class="btn btn-primary btn-lg btn-block">Masuk &amp; Checkout <x-icon name="arrow-right" /></a>
                        <p class="muted small center">Anda perlu masuk atau mendaftar untuk menyelesaikan pesanan. Isi keranjang tetap tersimpan.</p>
                    @endauth
                    <a href="{{ route('products.index') }}" class="btn btn-link btn-block">Tambah produk lain</a>
                </aside>
            </div>
        @endif
    </div>
</section>
@endsection
