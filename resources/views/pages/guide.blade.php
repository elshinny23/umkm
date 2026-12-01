@extends('layouts.app')

@section('title', 'Panduan Cetak — '.config('shop.name'))
@section('description', 'Panduan menyiapkan file cetak: ukuran, bleed, resolusi, mode warna CMYK, pilihan kertas, dan finishing.')

@section('content')
@include('partials.page-header', [
    'title' => 'Panduan Cetak',
    'subtitle' => 'Siapkan file dan pilih bahan dengan tepat agar hasil cetak sesuai harapan Anda.',
    'crumbs' => [['Panduan Cetak']],
])

<section class="section">
    <div class="container narrow prose">
        <h2>1. Siapkan file desain dengan benar</h2>
        <p>Kesalahan terbanyak pada cetakan berasal dari file yang belum siap cetak. Ikuti daftar berikut sebelum mengirim file:</p>
        <div class="grid grid-2">
            <div class="material-card">
                <h3>Resolusi</h3>
                <p>Gunakan gambar minimal <strong>300 dpi</strong> pada ukuran cetak sebenarnya. Untuk banner besar yang dilihat dari jauh, 72–100 dpi pada ukuran sebenarnya sudah cukup.</p>
            </div>
            <div class="material-card">
                <h3>Mode warna</h3>
                <p>Desain dalam mode <strong>CMYK</strong>, bukan RGB. Warna terang atau neon di layar dapat terlihat lebih kusam saat dicetak, itu normal karena perbedaan cahaya dan tinta.</p>
            </div>
            <div class="material-card">
                <h3>Bleed &amp; margin aman</h3>
                <p>Tambahkan <strong>bleed 2–3 mm</strong> di semua sisi untuk elemen yang menyentuh tepi. Letakkan teks penting minimal <strong>3–5 mm</strong> dari garis potong agar tidak terpotong.</p>
            </div>
            <div class="material-card">
                <h3>Font &amp; format file</h3>
                <p>Ubah teks menjadi outline/curves atau sematkan font. Kirim sebagai <strong>PDF</strong> (disarankan), atau JPG/PNG beresolusi tinggi. Hindari mengirim tangkapan layar.</p>
            </div>
        </div>

        <h2>2. Ukuran standar yang umum dipakai</h2>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Produk</th><th>Ukuran umum</th></tr></thead>
                <tbody>
                    <tr><td>Kartu nama</td><td>9 × 5,5 cm</td></tr>
                    <tr><td>Flyer / brosur</td><td>A6 (10,5 × 14,8), A5 (14,8 × 21), A4 (21 × 29,7 cm)</td></tr>
                    <tr><td>Poster</td><td>A3 (29,7 × 42), A2 (42 × 59,4 cm)</td></tr>
                    <tr><td>X-banner</td><td>60 × 160 cm</td></tr>
                    <tr><td>Roll-up banner</td><td>85 × 200 cm</td></tr>
                    <tr><td>Amplop</td><td>DL 11 × 22 cm</td></tr>
                    <tr><td>Stiker lembar</td><td>A3+ 32 × 48 cm</td></tr>
                </tbody>
            </table>
        </div>

        <h2>3. Memilih kertas</h2>
        <p>Satuan <em>gsm</em> (gram per meter persegi) menunjukkan ketebalan kertas. Makin besar angkanya, makin tebal dan kaku kertasnya.</p>
        <ul>
            <li><strong>HVS 70–80 gsm</strong> — kertas tipis seperti kertas print kantor. Cocok untuk formulir, kop surat, dan dokumen.</li>
            <li><strong>Art paper 120–150 gsm</strong> — permukaan halus dan mengilap. Pilihan umum untuk brosur, flyer, dan isi katalog.</li>
            <li><strong>Art paper 210 gsm</strong> — lebih tebal; cocok untuk poster dan kartu promosi.</li>
            <li><strong>Art carton 260–310 gsm</strong> — tebal dan kokoh untuk kartu nama, sampul, dan undangan.</li>
            <li><strong>Ivory &amp; duplex</strong> — karton untuk kemasan dan box produk.</li>
            <li><strong>Kraft</strong> — kesan natural dan ramah lingkungan untuk paper bag dan kemasan.</li>
        </ul>

        <h2>4. Pilihan finishing</h2>
        <div class="grid grid-2">
            <div class="material-card"><h3>Laminasi doff</h3><p>Tampilan lembut, elegan, tidak silau, dan tidak mudah meninggalkan bekas jari.</p></div>
            <div class="material-card"><h3>Laminasi glossy</h3><p>Mengilap dan membuat warna tampak lebih pekat. Cocok untuk brosur dan kemasan makanan.</p></div>
            <div class="material-card"><h3>Spot UV</h3><p>Lapisan pernis mengilap pada bagian tertentu (misalnya logo) untuk efek timbul yang mewah.</p></div>
            <div class="material-card"><h3>Hot print &amp; emboss</h3><p>Foil emas/perak dan efek timbul untuk undangan, kartu premium, dan kemasan eksklusif.</p></div>
        </div>

        <h2>5. Tips menghemat tanpa mengurangi kualitas</h2>
        <ul>
            <li>Gunakan ukuran standar agar tidak banyak kertas terbuang.</li>
            <li>Untuk jumlah ratusan hingga ribuan, tanyakan harga cetak offset.</li>
            <li>Gabungkan beberapa desain dalam satu lembar (misalnya stiker) agar efisien.</li>
            <li>Minta proof untuk pekerjaan besar supaya tidak ada pemborosan karena salah warna atau salah ketik.</li>
        </ul>

        <div class="callout">
            <x-icon name="headset" />
            <div>
                <strong>Belum punya desain atau bingung memilih bahan?</strong>
                <p>Hubungi kami lewat WhatsApp atau isi formulir kontak. Tim kami membantu dari ide sampai file siap cetak.</p>
                <a href="{{ route('contact') }}" class="btn btn-primary btn-sm">Konsultasi Gratis</a>
            </div>
        </div>
    </div>
</section>
@endsection
