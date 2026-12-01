<article class="product-card">
    <a href="{{ route('products.show', $product) }}" class="product-thumb" aria-label="Lihat {{ $product->name }}">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy" width="400" height="300">
        @if ($product->is_featured)
            <span class="ribbon">Terlaris</span>
        @endif
    </a>
    <div class="product-body">
        <span class="product-cat">{{ $product->category->name }}</span>
        <h3 class="product-title"><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></h3>
        @if (($product->reviews_count ?? 0) > 0)
            <div class="card-rating"><x-stars :value="$product->reviews_avg_rating" /> <span>{{ number_format($product->reviews_avg_rating, 1, ',', '.') }}</span> <small class="muted">({{ $product->reviews_count }})</small></div>
        @endif
        <p class="product-desc">{{ $product->short_description }}</p>
        <div class="product-meta">
            <span><x-icon name="clock" /> {{ $product->estimated_days <= 1 ? '±1 hari' : '±'.$product->estimated_days.' hari' }}</span>
            <span>{{ $product->allow_custom_size ? 'Ukuran custom' : 'Min. '.number_format($product->min_order, 0, ',', '.').' '.$product->unit }}</span>
        </div>
        <div class="product-foot">
            <div class="price">
                <small>{{ $product->allow_custom_size ? 'Harga' : 'Mulai' }}</small>
                <strong>@rupiah($product->price)</strong>
                <small>/ {{ $product->price_unit }}</small>
            </div>
            @if ($product->allow_custom_size)
                <a href="{{ route('products.show', $product) }}" class="btn btn-primary btn-sm" title="Pilih ukuran">
                    <x-icon name="ruler" /> Pilih ukuran
                </a>
            @else
                <form action="{{ route('cart.store', $product) }}" method="POST">
                    @csrf
                    <input type="hidden" name="quantity" value="{{ $product->min_order }}">
                    <button type="submit" class="btn btn-primary btn-sm" title="Tambah ke keranjang">
                        <x-icon name="cart" /> Pesan
                    </button>
                </form>
            @endif
        </div>
    </div>
</article>
