@extends('layouts.app')

@section('title', 'Video Produk & Profil — '.config('shop.name'))
@section('description', 'Tonton video profil percetakan, alur pemesanan, dan katalog produk cetak kami.')

@section('content')
@include('partials.page-header', [
    'title' => 'Video',
    'subtitle' => 'Kenali proses, layanan, dan produk cetak kami lewat video.',
    'crumbs' => [['Video']],
])

<section class="section">
    <div class="container">
        @if ($videos->isEmpty())
            <div class="empty-state"><x-icon name="video" /><h3>Belum ada video</h3><p>Video akan segera ditambahkan.</p></div>
        @else
            <div class="grid grid-2 video-grid">
                @foreach ($videos as $video)
                    <article class="video-card" id="video-{{ $video->id }}">
                        @include('partials.video-player', ['video' => $video])
                        <h3>{{ $video->title }}</h3>
                        <p>{{ $video->description }}</p>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
