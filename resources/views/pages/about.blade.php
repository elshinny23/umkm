@extends('layouts.app')

@section('title', 'Tentang Kami — '.config('shop.name'))
@section('description', 'Kenali '.config('shop.name').': kisah, visi misi, mesin, bahan, alur produksi, dan komitmen kualitas percetakan kami.')

@section('content')
@php($shop = config('shop'))

@include('partials.page-header', [
    'title' => 'Tentang '.$shop['name'],
    'subtitle' => $shop['about']['headline'],
    'crumbs' => [['Tentang Kami']],
])

{{-- ============ KISAH ============ --}}
<section class="section">
    <div class="container split">
        <div class="split-copy">
            <span class="eyebrow">Kisah Kami</span>
            <h2>Dari satu mesin kecil menjadi mitra cetak ribuan pelanggan</h2>
            @foreach ($shop['about']['story'] as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
        </div>
        <div class="split-media">
            <img src="{{ asset('images/about-workshop.svg') }}" alt="Ilustrasi workshop percetakan" loading="lazy" width="640" height="480">
            <div class="media-badge"><strong>Sejak {{ $shop['founded'] }}</strong><span>melayani UMKM hingga perusahaan</span></div>
        </div>
    </div>
</section>

{{-- ============ ANGKA ============ --}}
<section class="section-tight">
    <div class="container">
        <dl class="stats stats-flat">
            @foreach ($shop['stats'] as $stat)
                <div class="stat"><dt>{{ $stat['label'] }}</dt><dd>{{ $stat['value'] }}</dd></div>
            @endforeach
        </dl>
    </div>
</section>

{{-- ============ VISI MISI ============ --}}
<section class="section section-alt">
    <div class="container grid grid-2 vm">
        <div class="vm-card vm-vision">
            <span class="eyebrow eyebrow-light">Visi</span>
            <h2>Cetakan yang Anda banggakan</h2>
            <p>{{ $shop['about']['vision'] }}</p>
        </div>
        <div class="vm-card">
            <span class="eyebrow">Misi</span>
            <h2>Cara kami mewujudkannya</h2>
            <ul class="check-list simple">
                @foreach ($shop['about']['missions'] as $m)
                    <li><x-icon name="check" /><div><span>{{ $m }}</span></div></li>
                @endforeach
            </ul>
        </div>
    </div>
</section>

{{-- ============ NILAI ============ --}}
<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Nilai Kami</span>
            <h2>Prinsip yang kami pegang di setiap pesanan</h2>
        </div>
        <div class="grid grid-4">
            @foreach ($shop['about']['values'] as $v)
                <div class="feature-card">
                    <span class="feature-icon"><x-icon name="{{ $v['icon'] }}" /></span>
                    <h3>{{ $v['title'] }}</h3>
                    <p>{{ $v['text'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ ALUR PRODUKSI ============ --}}
<section class="section section-alt">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Alur Produksi</span>
            <h2>Dari file desain sampai cetakan di tangan Anda</h2>
            <p>Setiap pesanan melewati tahapan yang sama agar hasilnya konsisten dan minim kesalahan.</p>
        </div>
        <ol class="timeline">
            <li>
                <h3>1. Pengecekan file (pre-press)</h3>
                <p>Kami memeriksa ukuran, margin aman, bleed, resolusi gambar, font, dan mode warna. Jika ada yang perlu diperbaiki, admin menghubungi Anda sebelum pekerjaan berjalan.</p>
            </li>
            <li>
                <h3>2. Proof &amp; konfirmasi</h3>
                <p>Untuk pekerjaan yang sensitif warna atau berjumlah besar, kami membuat proof/sample terlebih dahulu. Produksi dimulai setelah Anda menyetujui.</p>
            </li>
            <li>
                <h3>3. Pencetakan</h3>
                <p>File dikirim ke mesin yang paling sesuai: digital untuk jumlah kecil dan cepat, offset untuk jumlah besar, format lebar untuk banner dan stiker.</p>
            </li>
            <li>
                <h3>4. Finishing</h3>
                <p>Laminasi, potong, die cut, lipat, jilid, mata ayam, atau pemasangan rangka. Tahap ini menentukan kesan akhir sebuah cetakan.</p>
            </li>
            <li>
                <h3>5. Kontrol kualitas</h3>
                <p>Tim QC memeriksa warna, kerapian potongan, jumlah, dan kebersihan cetakan. Pesanan yang tidak lolos kami ulang sebelum diserahkan.</p>
            </li>
            <li>
                <h3>6. Pengemasan &amp; serah terima</h3>
                <p>Pesanan dikemas aman dan siap diambil di toko atau dikirim lewat ekspedisi. Status pesanan Anda diperbarui di akun.</p>
            </li>
        </ol>
    </div>
</section>

{{-- ============ MESIN ============ --}}
<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Mesin &amp; Teknologi</span>
            <h2>Peralatan yang kami gunakan</h2>
        </div>
        <div class="grid grid-3">
            @foreach ($shop['machines'] as $m)
                <div class="machine-card">
                    <span class="machine-icon"><x-icon name="{{ $m['icon'] }}" /></span>
                    <div><h3>{{ $m['title'] }}</h3><p>{{ $m['text'] }}</p></div>
                </div>
            @endforeach
        </div>
        @if ($galleries->isNotEmpty())
            <div class="grid grid-2 mt">
                @foreach ($galleries as $g)
                    <figure class="photo-card">
                        <img src="{{ $g->image_url }}" alt="{{ $g->title }}" loading="lazy">
                        <figcaption><strong>{{ $g->title }}</strong><span>{{ $g->caption }}</span></figcaption>
                    </figure>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- ============ BAHAN ============ --}}
<section class="section section-alt">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Bahan &amp; Finishing</span>
            <h2>Pilihan bahan untuk setiap kebutuhan</h2>
            <p>Bahan yang tepat membuat hasil cetak lebih awet dan sesuai tujuan. Belum yakin? Tanyakan pada kami.</p>
        </div>
        <div class="grid grid-4">
            @foreach ($shop['materials'] as $group)
                <div class="material-card">
                    <h3>{{ $group['title'] }}</h3>
                    <ul>
                        @foreach ($group['items'] as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ SIAPA YANG KAMI LAYANI ============ --}}
<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Pelanggan Kami</span>
            <h2>Siapa saja yang kami layani?</h2>
        </div>
        <div class="grid grid-3">
            <div class="feature-card"><span class="feature-icon"><x-icon name="tag" /></span><h3>UMKM &amp; toko online</h3><p>Stiker label, kartu ucapan, paper bag, dan kemasan dalam jumlah kecil agar modal tetap ringan.</p></div>
            <div class="feature-card"><span class="feature-icon"><x-icon name="layers" /></span><h3>Perusahaan &amp; instansi</h3><p>Stationery perusahaan, laporan, buku tahunan, dan banner acara dengan jadwal produksi rutin.</p></div>
            <div class="feature-card"><span class="feature-icon"><x-icon name="flag" /></span><h3>Sekolah &amp; kampus</h3><p>Spanduk kegiatan, sertifikat, buku acara, dan seragam panitia dengan harga jumlah banyak.</p></div>
            <div class="feature-card"><span class="feature-icon"><x-icon name="gift" /></span><h3>Event organizer</h3><p>Backdrop, ID card, banner, merchandise peserta, dan cetakan mendadak dengan layanan express.</p></div>
            <div class="feature-card"><span class="feature-icon"><x-icon name="users" /></span><h3>Komunitas</h3><p>Kaos, stiker, dan tote bag komunitas dengan pemesanan mulai satuan.</p></div>
            <div class="feature-card"><span class="feature-icon"><x-icon name="star" /></span><h3>Personal</h3><p>Undangan pernikahan, kartu ucapan, poster, dan hadiah custom untuk momen istimewa.</p></div>
        </div>
    </div>
</section>

{{-- ============ TESTIMONI ============ --}}
@if ($testimonials->isNotEmpty())
<section class="section section-alt">
    <div class="container">
        <div class="section-head"><span class="eyebrow">Testimoni</span><h2>Dipercaya pelanggan kami</h2></div>
        <div class="grid grid-3">
            @foreach ($testimonials as $t)
                <blockquote class="testimonial">
                    <x-stars :value="$t->rating" />
                    <p>&ldquo;{{ $t->content }}&rdquo;</p>
                    <footer><span class="avatar">{{ mb_strtoupper(mb_substr($t->name, 0, 1)) }}</span><span><strong>{{ $t->name }}</strong><small>{{ $t->role }}</small></span></footer>
                </blockquote>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============ LOKASI ============ --}}
@include('partials.location-section', ['alt' => $testimonials->isEmpty()])
@endsection
