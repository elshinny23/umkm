@extends('layouts.app')

@section('title', 'Katalog Produk Cetak — '.config('shop.name'))
@section('description', 'Katalog produk percetakan: kartu nama, brosur, banner, stiker, merchandise, kemasan, dan undangan. Pesan online dengan mudah.')

@section('content')
@include('partials.page-header', [
    'title' => 'Katalog Produk',
    'subtitle' => 'Pilih produk, tentukan jumlah, lalu pesan. Harga final dikonfirmasi admin sebelum produksi.',
    'crumbs' => [['Produk']],
])

<section class="section-tight">
    <div class="container">
        <form method="GET" action="{{ route('products.index') }}" class="filter-bar">
            <div class="search-field">
                <x-icon name="search" />
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari produk, misalnya: kartu nama" aria-label="Cari produk">
            </div>
            @if ($activeCategory !== '')
                <input type="hidden" name="kategori" value="{{ $activeCategory }}">
            @endif
            <select name="urut" aria-label="Urutkan" onchange="this.form.submit()">
                <option value="terbaru" @selected($sort === 'terbaru')>Terbaru</option>
                <option value="termurah" @selected($sort === 'termurah')>Harga termurah</option>
                <option value="termahal" @selected($sort === 'termahal')>Harga termahal</option>
                <option value="nama" @selected($sort === 'nama')>Nama A–Z</option>
            </select>
            <button type="submit" class="btn btn-primary">Cari</button>
        </form>

        <div class="chips" role="list">
            <a role="listitem" href="{{ route('products.index', array_filter(['q' => $search, 'urut' => $sort !== 'terbaru' ? $sort : null])) }}"
               class="chip {{ $activeCategory === '' ? 'active' : '' }}">Semua</a>
            @foreach ($categories as $cat)
                <a role="listitem" href="{{ route('products.index', array_filter(['kategori' => $cat->slug, 'q' => $search, 'urut' => $sort !== 'terbaru' ? $sort : null])) }}"
                   class="chip {{ $activeCategory === $cat->slug ? 'active' : '' }}">{{ $cat->name }}</a>
            @endforeach
        </div>
    </div>
</section>

<section class="section-tight">
    <div class="container">
        @if ($products->isEmpty())
            <div class="empty-state">
                <x-icon name="search" />
                <h3>Produk tidak ditemukan</h3>
                <p>Coba kata kunci lain atau tampilkan semua kategori.</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary">Lihat Semua Produk</a>
            </div>
        @else
            <p class="muted result-info">Menampilkan {{ $products->firstItem() }}–{{ $products->lastItem() }} dari {{ $products->total() }} produk</p>
            <div class="grid grid-4">
                @foreach ($products as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
            {{ $products->links() }}
        @endif
    </div>
</section>
@endsection
