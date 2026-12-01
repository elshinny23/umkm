@extends('layouts.app')

@section('title', config('shop.name').' — Percetakan Digital, Offset, Banner, Stiker & Merchandise')
@section('description', config('shop.tagline'))

@section('content')
@php($shop = config('shop'))

{{-- ============ HERO ============ --}}
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-copy">
            <span class="eyebrow">Percetakan digital &amp; offset sejak {{ $shop['founded'] }}</span>
            <h1>Cetak apa pun untuk bisnis Anda, <span class="hl">cepat, rapi, dan tajam.</span></h1>
            <p class="lead">{{ $shop['name'] }} melayani kartu nama, brosur, banner, stiker, kemasan, hingga merchandise custom. Pesan online kapan saja, pantau status produksinya langsung dari akun Anda.</p>
            <div class="hero-actions">
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">Pesan Sekarang <x-icon name="arrow-right" /></a>
                <a href="#video" class="btn btn-outline btn-lg"><x-icon name="play" /> Tonton Video</a>
            </div>
            <ul class="hero-points">
                <li><x-icon name="check" /> Produksi mulai 1 hari</li>
                <li><x-icon name="check" /> Garansi cetak ulang</li>
                <li><x-icon name="check" /> Konsultasi desain gratis</li>
            </ul>
        </div>
        <div class="hero-art">
            <img src="{{ asset('images/hero.svg') }}" alt="Ilustrasi mesin cetak dengan berbagai hasil cetak: kartu nama, brosur, stiker, dan mug" width="640" height="520">
        </div>
    </div>
    <div class="container">
        <dl class="stats">
            @foreach ($shop['stats'] as $stat)
                <div class="stat">
                    <dt>{{ $stat['label'] }}</dt>
                    <dd>{{ $stat['value'] }}</dd>
                </div>
            @endforeach
        </dl>
    </div>
</section>

{{-- ============ TENTANG SINGKAT ============ --}}
<section class="section">
    <div class="container split">
        <div class="split-media">
            <img src="{{ asset('images/about-workshop.svg') }}" alt="Ilustrasi workshop percetakan dengan mesin offset dan rak kertas" loading="lazy" width="640" height="480">
            <div class="media-badge"><strong>{{ date('Y') - $shop['founded'] }}+ tahun</strong><span>berpengalaman melayani pelanggan</span></div>
        </div>
        <div class="split-copy">
            <span class="eyebrow">Tentang {{ $shop['name'] }}</span>
            <h2>{{ $shop['about']['headline'] }}</h2>
            <p>{{ $shop['about']['story'][0] }}</p>
            <p>{{ $shop['about']['story'][2] }}</p>
            <ul class="check-list">
                @foreach ($shop['about']['values'] as $v)
                    <li><x-icon name="{{ $v['icon'] }}" /><div><strong>{{ $v['title'] }}</strong><span>{{ $v['text'] }}</span></div></li>
                @endforeach
            </ul>
            <a href="{{ route('about') }}" class="btn btn-primary">Kenali Kami Lebih Dekat <x-icon name="arrow-right" /></a>
        </div>
    </div>
</section>

{{-- ============ KATEGORI / LAYANAN ============ --}}
<section class="section section-alt">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Layanan Kami</span>
            <h2>Apa yang bisa kami cetak untuk Anda?</h2>
            <p>Dari kebutuhan kantor sampai promosi dan souvenir, semuanya bisa dipesan dalam satu tempat.</p>
        </div>
        <div class="grid grid-3">
            @foreach ($categories as $cat)
                <a href="{{ route('products.index', ['kategori' => $cat->slug]) }}" class="cat-card">
                    <span class="cat-icon"><x-icon name="{{ $cat->icon ?: 'printer' }}" /></span>
                    <h3>{{ $cat->name }}</h3>
                    <p>{{ $cat->description }}</p>
                    <span class="cat-link">{{ $cat->products_count }} produk <x-icon name="arrow-right" /></span>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ PRODUK UNGGULAN ============ --}}
<section class="section">
    <div class="container">
        <div class="section-head section-head-row">
            <div>
                <span class="eyebrow">Produk Unggulan</span>
                <h2>Paling sering dipesan pelanggan</h2>
            </div>
            <a href="{{ route('products.index') }}" class="btn btn-outline">Semua Produk <x-icon name="arrow-right" /></a>
        </div>
        <div class="grid grid-4">
            @foreach ($featured as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>

{{-- ============ VIDEO ============ --}}
<section class="section section-dark" id="video">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow eyebrow-light">Video</span>
            <h2>Lihat langsung cara kami bekerja</h2>
            <p>Tonton profil percetakan, alur pemesanan, dan ringkasan produk yang bisa kami buatkan untuk Anda.</p>
        </div>

        @if ($videos->isNotEmpty())
            <div class="video-feature">
                <div class="video-main">
                    @include('partials.video-player', ['video' => $videos->first()])
                    <h3>{{ $videos->first()->title }}</h3>
                    <p>{{ $videos->first()->description }}</p>
                </div>
                <div class="video-side">
                    @foreach ($videos->skip(1) as $video)
                        <a href="{{ route('videos') }}#video-{{ $video->id }}" class="video-mini">
                            <span class="video-mini-thumb">
                                <img src="{{ $video->thumbnail_url }}" alt="" loading="lazy">
                                <span class="play-badge"><x-icon name="play" /></span>
                            </span>
                            <span>
                                <strong>{{ $video->title }}</strong>
                                <small>{{ \Illuminate\Support\Str::limit($video->description, 80) }}</small>
                            </span>
                        </a>
                    @endforeach
                    <a href="{{ route('videos') }}" class="btn btn-light btn-block">Semua Video <x-icon name="arrow-right" /></a>
                </div>
            </div>
        @else
            <p class="muted center">Video akan segera ditambahkan.</p>
        @endif
    </div>
</section>

{{-- ============ ALUR PEMESANAN ============ --}}
<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Cara Memesan</span>
            <h2>Pesan cetakan dalam 5 langkah mudah</h2>
            <p>Tanpa antre dan tanpa ribet. Semua proses bisa dilakukan dari ponsel atau komputer Anda.</p>
        </div>
        <ol class="steps">
            @foreach ($shop['steps'] as $i => $step)
                <li class="step">
                    <span class="step-no">{{ $i + 1 }}</span>
                    <h3>{{ $step['title'] }}</h3>
                    <p>{{ $step['text'] }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- ============ KEUNGGULAN ============ --}}
<section class="section section-alt">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Kenapa {{ $shop['name'] }}?</span>
            <h2>Alasan ribuan pelanggan memilih kami</h2>
        </div>
        <div class="grid grid-3">
            @foreach ($shop['features'] as $f)
                <div class="feature-card">
                    <span class="feature-icon"><x-icon name="{{ $f['icon'] }}" /></span>
                    <h3>{{ $f['title'] }}</h3>
                    <p>{{ $f['text'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ MESIN & TEKNOLOGI ============ --}}
<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Mesin &amp; Teknologi</span>
            <h2>Peralatan lengkap di bawah satu atap</h2>
            <p>Kami memiliki mesin sendiri sehingga kualitas, jadwal produksi, dan harga bisa kami kendalikan dengan baik.</p>
        </div>
        <div class="grid grid-3">
            @foreach ($shop['machines'] as $m)
                <div class="machine-card">
                    <span class="machine-icon"><x-icon name="{{ $m['icon'] }}" /></span>
                    <div>
                        <h3>{{ $m['title'] }}</h3>
                        <p>{{ $m['text'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ GALERI ============ --}}
<section class="section section-alt">
    <div class="container">
        <div class="section-head section-head-row">
            <div>
                <span class="eyebrow">Galeri Hasil Cetak</span>
                <h2>Contoh barang yang bisa dibuat di sini</h2>
            </div>
            <a href="{{ route('gallery') }}" class="btn btn-outline">Lihat Galeri <x-icon name="arrow-right" /></a>
        </div>
        <div class="gallery-grid">
            @foreach ($galleries as $g)
                <figure class="gallery-item" data-lightbox data-full="{{ $g->image_url }}" data-caption="{{ $g->title }} — {{ $g->caption }}" tabindex="0" role="button" aria-label="Perbesar: {{ $g->title }}">
                    <img src="{{ $g->image_url }}" alt="{{ $g->title }}" loading="lazy">
                    <figcaption>
                        <span class="tag">{{ $g->tag }}</span>
                        <strong>{{ $g->title }}</strong>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ TESTIMONI ============ --}}
<section class="section" id="testimoni">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Testimoni</span>
            <h2>Kata pelanggan tentang kami</h2>
        </div>

        @if ($testimonials->isNotEmpty())
            <div class="grid grid-3">
                @foreach ($testimonials as $t)
                    <blockquote class="testimonial">
                        <x-stars :value="$t->rating" />
                        <p>&ldquo;{{ $t->content }}&rdquo;</p>
                        <footer>
                            <span class="avatar">{{ mb_strtoupper(mb_substr($t->name, 0, 1)) }}</span>
                            <span><strong>{{ $t->name }}</strong>@if ($t->role)<small>{{ $t->role }}</small>@endif</span>
                        </footer>
                    </blockquote>
                @endforeach
            </div>
        @else
            <p class="muted">Belum ada ulasan. Bagikan pengalaman Anda menggunakan layanan kami di bawah ini.</p>
        @endif

        <form action="{{ route('testimonials.store') }}" method="POST" class="review-form testimonial-form mt">
            @csrf
            <div>
                <h3>Tulis Ulasan Anda</h3>
                <p class="muted small">Bagaimana pengalaman Anda mencetak di {{ $shop['name'] }}? Berikan rating dan komentar Anda.</p>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="testimonial-name">Nama</label>
                    <input type="text" id="testimonial-name" name="name" value="{{ old('name', auth()->user()?->name) }}" required maxlength="100" placeholder="Nama lengkap Anda">
                    @error('name')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label for="testimonial-role">Pekerjaan / Usaha <small>(opsional)</small></label>
                    <input type="text" id="testimonial-role" name="role" value="{{ old('role') }}" maxlength="100" placeholder="Contoh: Pemilik UMKM / Pelanggan">
                    @error('role')<span class="field-error">{{ $message }}</span>@enderror
                </div>
            </div>

            @php($homeRating = (int) old('rating', 0))
            <div class="form-group">
                <span class="label">Rating</span>
                <fieldset class="rating-input">
                    <legend class="sr-only">Beri bintang</legend>
                    @foreach ([5, 4, 3, 2, 1] as $star)
                        <input type="radio" id="home-rating-{{ $star }}" name="rating" value="{{ $star }}" @checked($homeRating === $star) required>
                        <label for="home-rating-{{ $star }}" title="{{ $star }} bintang"><span class="sr-only">{{ $star }} bintang</span>★</label>
                    @endforeach
                </fieldset>
                @error('rating')<span class="field-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="testimonial-content">Ulasan</label>
                <textarea id="testimonial-content" name="content" rows="3" minlength="3" maxlength="1000" required placeholder="Ceritakan kualitas hasil cetak, ketepatan waktu, atau pelayanan kami...">{{ old('content') }}</textarea>
                @error('content')<span class="field-error">{{ $message }}</span>@enderror
            </div>

            <div>
                <button type="submit" class="btn btn-primary">Kirim Ulasan</button>
            </div>
        </form>
    </div>
</section>

{{-- ============ FAQ ============ --}}
<section class="section section-alt">
    <div class="container narrow">
        <div class="section-head">
            <span class="eyebrow">FAQ</span>
            <h2>Pertanyaan yang sering diajukan</h2>
        </div>
        <div class="faq">
            @foreach (array_slice($shop['faq'], 0, 5) as $item)
                <details>
                    <summary>{{ $item['q'] }} <x-icon name="chevron-down" /></summary>
                    <p>{{ $item['a'] }}</p>
                </details>
            @endforeach
        </div>
        <p class="center"><a href="{{ route('contact') }}#faq">Lihat semua pertanyaan &rarr;</a></p>
    </div>
</section>

{{-- ============ LOKASI ============ --}}
@include('partials.location-section')
@endsection
