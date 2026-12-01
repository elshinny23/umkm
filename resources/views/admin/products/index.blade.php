@extends('layouts.admin')

@section('title', 'Produk')
@section('heading', 'Kelola Produk')

@section('content')
<section class="panel">
    <div class="panel-head">
        <form method="GET" class="filter-inline">
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama produk" aria-label="Cari produk">
            <select name="kategori" aria-label="Kategori" onchange="this.form.submit()">
                <option value="0">Semua kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected($category === $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
            <button class="btn btn-outline btn-sm" type="submit">Filter</button>
        </form>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm"><x-icon name="plus" /> Tambah Produk</a>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Min. order</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>
                            <div class="cell-media">
                                <img src="{{ $product->image_url }}" alt="" class="thumb">
                                <div>
                                    <strong>{{ $product->name }}</strong>
                                    @if ($product->is_featured)<span class="badge badge-info">Unggulan</span>@endif
                                </div>
                            </div>
                        </td>
                        <td>{{ $product->category->name }}</td>
                        <td>@rupiah($product->price) <small class="muted">/ {{ $product->price_unit }}</small>
                            @if ($product->allow_custom_size)<br><span class="badge badge-primary">Ukuran custom</span>@endif</td>
                        <td>{{ number_format($product->min_order, 0, ',', '.') }}</td>
                        <td><span class="badge {{ $product->is_active ? 'badge-success' : 'badge-dark' }}">{{ $product->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td class="text-right actions">
                            <a href="{{ route('products.show', $product) }}" target="_blank" rel="noopener" class="icon-btn" title="Lihat di website"><x-icon name="eye" /></a>
                            <a href="{{ route('admin.products.edit', $product) }}" class="icon-btn" title="Ubah"><x-icon name="edit" /></a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk &quot;{{ addslashes($product->name) }}&quot;?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="icon-btn danger" title="Hapus"><x-icon name="trash" /></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="muted center">Belum ada produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $products->links() }}
</section>
@endsection
