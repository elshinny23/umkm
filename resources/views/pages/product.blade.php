@extends('layouts.app')

@section('title', $product->name.' — '.config('shop.name'))
@section('description', $product->short_description)

@section('content')
@php
    $waText = urlencode('Halo '.config('shop.name').', saya ingin bertanya tentang produk "'.$product->name.'".');
@endphp

@include('partials.page-header', [
    'title' => $product->name,
    'crumbs' => [['Produk', route('products.index')], [$product->category->name, route('products.index', ['kategori' => $product->category->slug])], [$product->name]],
])

<section class="section-tight">
    <div class="container product-detail">
        <div class="product-gallery">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" width="800" height="600">
        </div>

        <div class="product-info">
            <span class="product-cat">{{ $product->category->name }}</span>
            <a href="#ulasan" class="rating-line">
                @if ($reviewCount)
                    <x-stars :value="$average" /> <strong>{{ number_format($average, 1, ',', '.') }}</strong> <span class="muted">({{ $reviewCount }} ulasan)</span>
                @else
                    <span class="muted">Belum ada ulasan &middot; jadilah yang pertama</span>
                @endif
            </a>
            <p class="lead-sm">{{ $product->short_description }}</p>

            <div class="price-box">
                <small>{{ $product->allow_custom_size ? 'Harga' : 'Harga mulai' }}</small>
                <strong>@rupiah($product->price)</strong>
                <small>per {{ $product->price_unit }}</small>
            </div>
            @if ($product->allow_custom_size)
                <p class="size-note"><x-icon name="ruler" /> Ukuran bebas: harga dihitung dari luas. Contoh: 1 × 1 m = @rupiah($product->price), 2 × 1 m = @rupiah($product->price * 2), 1,5 × 2 m = @rupiah($product->price * 3).</p>
            @endif

            <ul class="facts">
                <li><x-icon name="box" /> <span>Minimal pesanan <strong>{{ number_format($product->min_order, 0, ',', '.') }} {{ $product->unit }}</strong></span></li>
                <li><x-icon name="clock" /> <span>Estimasi produksi <strong>{{ $product->estimated_days <= 1 ? '±1 hari kerja' : '±'.$product->estimated_days.' hari kerja' }}</strong></span></li>
                <li><x-icon name="shield" /> <span>Garansi cetak ulang bila cacat produksi</span></li>
            </ul>

            <form action="{{ route('cart.store', $product) }}" method="POST" class="order-form" data-price="{{ $product->price }}" data-min="{{ $product->min_order }}"
                @if ($product->allow_custom_size) data-custom="1" data-min-size="{{ $product->min_size }}" data-max-size="{{ $product->max_size }}" @endif>
                @csrf

                @if ($product->allow_custom_size)
                    <div class="size-box">
                        <strong class="size-title"><x-icon name="ruler" /> Ukuran custom</strong>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="width">Lebar (meter)</label>
                                <input type="text" inputmode="decimal" id="width" name="width" value="{{ old('width', '1') }}" required autocomplete="off" data-size-input>
                                @error('width')<span class="field-error">{{ $message }}</span>@enderror
                            </div>
                            <div class="form-group">
                                <label for="height">Tinggi / panjang (meter)</label>
                                <input type="text" inputmode="decimal" id="height" name="height" value="{{ old('height', '1') }}" required autocomplete="off" data-size-input>
                                @error('height')<span class="field-error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="chips size-presets" aria-label="Ukuran cepat">
                            @foreach (['1x1', '2x1', '3x1', '2x2', '3x2', '4x1'] as $preset)
                                @php
                                    [$pw, $ph] = explode('x', $preset);
                                @endphp
                                @if ($pw <= $product->max_size && $ph <= $product->max_size)
                                    <button type="button" class="chip" data-size-preset="{{ $preset }}">{{ $pw }} × {{ $ph }} m</button>
                                @endif
                            @endforeach
                        </div>
                        <p class="hint">Boleh desimal, mis. <code>1,5</code> atau <code>0,75</code>. Batas {{ \App\Support\Format::number($product->min_size) }}–{{ \App\Support\Format::number($product->max_size) }} meter per sisi.</p>
                        <dl class="size-summary" aria-live="polite">
                            <div><dt>Luas</dt><dd data-area>1 m²</dd></div>
                            <div><dt>Harga per buah</dt><dd data-unit-price>@rupiah($product->price)</dd></div>
                        </dl>
                        <p class="field-error hidden" data-size-error>Ukuran di luar batas yang diizinkan.</p>
                    </div>
                @endif

                <div class="form-group">
                    <label for="quantity">Jumlah ({{ $product->unit }})</label>
                    <div class="qty">
                        <button type="button" data-qty-minus aria-label="Kurangi">&minus;</button>
                        <input type="number" id="quantity" name="quantity" value="{{ old('quantity', $product->min_order) }}" min="{{ $product->min_order }}" max="100000" step="1" required>
                        <button type="button" data-qty-plus aria-label="Tambah">+</button>
                    </div>
                </div>
                <div class="form-group">
                    <label for="notes">Spesifikasi / catatan <small>(opsional)</small></label>
                    <textarea id="notes" name="notes" rows="3" maxlength="500" placeholder="{{ $product->allow_custom_size ? 'Contoh: bahan flexi 340 gr, mata ayam di 4 sudut.' : 'Contoh: ukuran 9x5,5 cm, art carton 260gsm, laminasi doff, 2 sisi.' }}">{{ old('notes') }}</textarea>
                </div>

                <div class="estimate">
                    <span>Perkiraan subtotal</span>
                    <strong data-estimate>@rupiah($product->price * $product->min_order)</strong>
                </div>

                <div class="order-actions">
                    <button type="submit" class="btn btn-outline btn-lg"><x-icon name="cart" /> Tambah ke Keranjang</button>
                    <button type="submit" name="buy_now" value="1" class="btn btn-primary btn-lg">Pesan Sekarang <x-icon name="arrow-right" /></button>
                </div>
                <p class="muted small">Harga final dapat berbeda sesuai bahan, finishing, dan ongkos kirim. Admin akan mengonfirmasi sebelum produksi.</p>
            </form>

            <a href="https://wa.me/{{ config('shop.contact.whatsapp') }}?text={{ $waText }}" target="_blank" rel="noopener" class="btn btn-wa btn-block"><x-icon name="message" /> Tanya produk ini via WhatsApp</a>
        </div>
    </div>
</section>

<section class="section-tight">
    <div class="container product-tabs">
        <div class="card">
            <h2>Deskripsi produk</h2>
            @foreach (preg_split('/\n{2,}/', trim((string) $product->description)) as $para)
                @if ($para !== '')<p>{{ $para }}</p>@endif
            @endforeach
        </div>

        @if (! empty($product->specifications))
            <div class="card">
                <h2>Spesifikasi</h2>
                <dl class="spec-list">
                    @foreach ($product->specifications as $spec)
                        <div><dt>{{ $spec['label'] }}</dt><dd>{{ $spec['value'] }}</dd></div>
                    @endforeach
                </dl>
            </div>
        @endif
    </div>
</section>

{{-- ============ ULASAN (ala Play Store) ============ --}}
<section class="section-tight" id="ulasan">
    <div class="container">
        <h2>Ulasan pelanggan</h2>

        <div class="reviews-layout">
            <aside class="review-summary">
                <div class="review-score">
                    <strong>{{ $reviewCount ? number_format($average, 1, ',', '.') : '–' }}</strong>
                    <x-stars :value="$average" class="stars-lg" />
                    <span class="muted small">{{ $reviewCount }} ulasan</span>
                </div>
                <ul class="rating-bars">
                    @foreach ([5, 4, 3, 2, 1] as $star)
                        @php
                            $total = (int) ($distribution[$star] ?? 0);
                            $share = $reviewCount ? $total / $reviewCount * 100 : 0;
                        @endphp
                        <li>
                            <span class="bar-star">{{ $star }}</span>
                            <span class="bar-track"><span class="bar-fill-r" style="width: {{ number_format($share, 1, '.', '') }}%"></span></span>
                            <span class="bar-count">{{ $total }}</span>
                        </li>
                    @endforeach
                </ul>
            </aside>

            <div class="review-main">
                @auth
                    <form action="{{ route('reviews.store', $product) }}" method="POST" class="review-form">
                        @csrf
                        <div class="review-as">
                            <x-avatar :user="auth()->user()" size="lg" />
                            <div>
                                <strong>{{ auth()->user()->name }}</strong>
                                <small class="muted">Ulasan akan tayang dengan nama akun Anda</small>
                            </div>
                        </div>

                        @php($currentRating = (int) old('rating', $myReview?->rating ?? 0))
                        <fieldset class="rating-input">
                            <legend class="sr-only">Beri bintang</legend>
                            @foreach ([5, 4, 3, 2, 1] as $star)
                                <input type="radio" id="rating-{{ $star }}" name="rating" value="{{ $star }}" @checked($currentRating === $star) required>
                                <label for="rating-{{ $star }}" title="{{ $star }} bintang"><span class="sr-only">{{ $star }} bintang</span>★</label>
                            @endforeach
                        </fieldset>
                        @error('rating')<span class="field-error">{{ $message }}</span>@enderror

                        <div class="form-group">
                            <label for="review-body" class="sr-only">Komentar</label>
                            <textarea id="review-body" name="body" rows="3" minlength="3" maxlength="1000" required placeholder="Ceritakan pengalaman Anda dengan produk ini...">{{ old('body', $myReview?->body) }}</textarea>
                            @error('body')<span class="field-error">{{ $message }}</span>@enderror
                        </div>

                        @if ($myReview && ! $myReview->is_published)
                            <p class="notice"><x-icon name="shield" /> Ulasan Anda sedang disembunyikan oleh admin.</p>
                        @endif

                        <button type="submit" class="btn btn-primary">{{ $myReview ? 'Perbarui ulasan' : 'Kirim ulasan' }}</button>
                    </form>
                @else
                    <div class="review-form review-login">
                        <p><strong>Sudah pernah memesan produk ini?</strong><br><span class="muted">Masuk ke akun Anda untuk memberi bintang dan komentar.</span></p>
                        <a href="{{ route('login') }}" class="btn btn-primary">Masuk untuk mengulas</a>
                    </div>
                @endauth

                <div class="review-list">
                    @forelse ($reviews as $review)
                        @php($mine = auth()->id() === $review->user_id)
                        <article class="review" id="ulasan-{{ $review->id }}">
                            <x-avatar :user="$review->user" size="lg" />
                            <div class="review-content">
                                <div class="review-head">
                                    <strong>{{ $review->user?->name ?? 'Pengguna' }}</strong>
                                    @if ($mine)<span class="badge badge-primary">Ulasan Anda</span>@endif
                                </div>
                                <div class="review-meta">
                                    <x-stars :value="$review->rating" />
                                    <time datetime="{{ $review->created_at->toDateString() }}">{{ $review->created_at->translatedFormat('d F Y') }}</time>
                                </div>
                                <p class="review-text">{{ $review->body }}</p>
                                @if ($mine || (auth()->check() && auth()->user()->isAdmin()))
                                    <form action="{{ route('reviews.destroy', $review) }}" method="POST" onsubmit="return confirm('Hapus ulasan ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="link-danger"><x-icon name="trash" /> Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </article>
                    @empty
                        <div class="empty-state"><x-icon name="message" /><h3>Belum ada ulasan</h3><p>Jadilah yang pertama memberi ulasan untuk produk ini.</p></div>
                    @endforelse
                </div>

                {{ $reviews->links() }}
            </div>
        </div>
    </div>
</section>

@if ($related->isNotEmpty())
<section class="section section-alt">
    <div class="container">
        <div class="section-head"><h2>Produk terkait</h2></div>
        <div class="grid grid-4">
            @foreach ($related as $item)
                @php($item->setRelation('category', $product->category))
                @include('partials.product-card', ['product' => $item])
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
