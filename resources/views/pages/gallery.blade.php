@extends('layouts.app')

@section('title', 'Galeri Hasil Cetak — '.config('shop.name'))
@section('description', 'Contoh hasil cetak dan barang yang bisa dibuat di percetakan kami: kartu nama, brosur, banner, stiker, mug, kaos, kemasan, dan undangan.')

@section('content')
@include('partials.page-header', [
    'title' => 'Galeri Hasil Cetak',
    'subtitle' => 'Inspirasi barang yang bisa dibuat di '.config('shop.name').'. Klik gambar untuk memperbesar.',
    'crumbs' => [['Galeri']],
])

<section class="section-tight">
    <div class="container">
        @if ($tags->isNotEmpty())
            <div class="chips">
                <a href="{{ route('gallery') }}" class="chip {{ $tag === '' ? 'active' : '' }}">Semua</a>
                @foreach ($tags as $t)
                    <a href="{{ route('gallery', ['tag' => $t]) }}" class="chip {{ $tag === $t ? 'active' : '' }}">{{ $t }}</a>
                @endforeach
            </div>
        @endif

        @if ($items->isEmpty())
            <div class="empty-state"><x-icon name="image" /><h3>Belum ada foto</h3><p>Galeri akan segera diperbarui.</p></div>
        @else
            <div class="gallery-grid">
                @foreach ($items as $g)
                    <figure class="gallery-item" data-lightbox data-full="{{ $g->image_url }}" data-caption="{{ $g->title }}{{ $g->caption ? ' — '.$g->caption : '' }}" tabindex="0" role="button" aria-label="Perbesar: {{ $g->title }}">
                        <img src="{{ $g->image_url }}" alt="{{ $g->title }}" loading="lazy">
                        <figcaption>
                            @if ($g->tag)<span class="tag">{{ $g->tag }}</span>@endif
                            <strong>{{ $g->title }}</strong>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
            {{ $items->links() }}
        @endif

        <div class="callout mt">
            <x-icon name="palette" />
            <div>
                <strong>Ingin hasil seperti ini untuk bisnis Anda?</strong>
                <p>Pilih produk di katalog atau konsultasikan ide Anda dengan tim kami.</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-sm">Lihat Katalog Produk</a>
            </div>
        </div>
    </div>
</section>
@endsection
