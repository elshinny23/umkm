@extends('layouts.app')

@section('title', 'Halaman Tidak Ditemukan — '.config('shop.name'))

@section('content')
<section class="section">
    <div class="container narrow">
        <div class="empty-state error-state">
            <x-icon name="search" />
            <h1>404 — Halaman tidak ditemukan</h1>
            <p>Halaman yang Anda cari tidak ada atau sudah dipindahkan.</p>
            <a href="{{ route('home') }}" class="btn btn-primary">Kembali ke Beranda</a>
            <a href="{{ route('products.index') }}" class="btn btn-outline">Lihat Produk</a>
        </div>
    </div>
</section>
@endsection
