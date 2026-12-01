<?php

/*
|--------------------------------------------------------------------------
| Data & Konten Toko Percetakan
|--------------------------------------------------------------------------
| Semua teks profil toko ada di sini supaya mudah diganti tanpa menyentuh
| tampilan. Data di bawah adalah CONTOH — ganti dengan data toko Anda.
*/

return [

    'name' => env('APP_NAME', 'Media Kreasi'),

    // Akun admin awal untuk database seeder (diambil dari .env agar tidak hardcode).
    'admin' => [
        'name' => env('ADMIN_NAME', 'Administrator'),
        'email' => env('ADMIN_EMAIL', 'admin@nusaprint.test'),
        'password' => env('ADMIN_PASSWORD', 'Admin#12345'),
    ],
    'tagline' => 'Cetak cepat, rapi, dan terpercaya untuk bisnis, acara, dan kebutuhan harian Anda.',
    'founded' => 2012,

    'contact' => [
        'address' => 'Jl. Bilal No.12, Mulyorejo, Kec. Sunggal, Kabupaten Deli Serdang, Sumatera Utara 20351',
        'phone' => '+62 812-3456-7890',
        'whatsapp' => '6281234567890', // format internasional tanpa tanda +
        'email' => 'halo@mediakreasi.test',
        'maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3981.9271096407524!2d98.56853970000002!3d3.6041635999999997!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3031294bb2f7f65d%3A0xddb88eaed6b8fab6!2sPercetakan%20CV%20Media%20Kreasi!5e0!3m2!1sid!2sid!4v1796013480158!5m2!1sid!2sid',
        'maps_url' => 'https://www.google.com/maps/place/Percetakan+CV+Media+Kreasi/@3.6041636,98.5685397,17z/data=!3m1!4b1!4m6!3m5!1s0x3031294bb2f7f65d:0xddb88eaed6b8fab6!8m2!3d3.6041636!4d98.5685397!16s%2Fg%2F11c2mcpyw8',
        'hours' => [
            ['day' => 'Senin – Jumat', 'time' => '08.00 – 20.00'],
            ['day' => 'Sabtu', 'time' => '08.00 – 17.00'],
            ['day' => 'Minggu & hari libur', 'time' => '10.00 – 15.00 (khusus pengambilan)'],
        ],
    ],

    'social' => [
        'instagram' => 'https://instagram.com/',
        'facebook' => 'https://facebook.com/',
        'tiktok' => 'https://tiktok.com/',
    ],

    // Rekening untuk pembayaran transfer bank
    'bank_accounts' => [
        ['bank' => 'BCA', 'number' => '1234567890', 'holder' => 'Media Kreasi'],
        ['bank' => 'Mandiri', 'number' => '0987654321', 'holder' => 'Media Kreasi'],
    ],

    'stats' => [
        ['value' => '12+', 'label' => 'Tahun melayani pelanggan'],
        ['value' => '5.000+', 'label' => 'Pelanggan bisnis & personal'],
        ['value' => '150+', 'label' => 'Jenis produk cetak'],
        ['value' => '24 jam', 'label' => 'Layanan express tercepat'],
    ],

    'about' => [
        'headline' => 'Mitra cetak yang paham bahwa setiap cetakan membawa nama baik Anda',
        'story' => [
            'Media Kreasi berawal dari sebuah ruko kecil dengan satu mesin cetak digital dan satu tujuan sederhana: membantu pelaku usaha kecil mendapatkan hasil cetak yang rapi tanpa harus memesan dalam jumlah besar. Dari kartu nama, brosur, hingga spanduk usaha, kami melihat sendiri bagaimana satu cetakan yang tepat bisa membuat sebuah bisnis tampak lebih meyakinkan di mata pelanggan.',
            'Seiring waktu, kami menambah mesin offset untuk pesanan dalam jumlah besar, printer format lebar untuk banner dan stiker, serta lini merchandise untuk mug, kaos, dan tote bag. Kini kami melayani ribuan pelanggan: UMKM, sekolah, kampus, instansi, komunitas, hingga perusahaan yang membutuhkan cetakan konsisten secara rutin.',
            'Kami percaya percetakan yang baik bukan hanya soal mesin, tetapi soal ketelitian. Karena itu setiap pesanan melewati pengecekan file, proof warna bila diperlukan, kontrol kualitas sebelum dipotong, dan pemeriksaan akhir sebelum diserahkan kepada Anda.',
        ],
        'vision' => 'Menjadi percetakan pilihan yang dikenal karena kualitas konsisten, harga jujur, dan layanan yang membuat pelanggan tenang menyerahkan pekerjaannya kepada kami.',
        'missions' => [
            'Menyediakan hasil cetak berkualitas tinggi dengan standar warna dan potongan yang konsisten.',
            'Memberikan harga transparan sejak awal, tanpa biaya tersembunyi.',
            'Menjaga ketepatan waktu produksi dan berkomunikasi jelas selama proses berlangsung.',
            'Membantu pelanggan memilih bahan dan finishing yang sesuai kebutuhan dan anggaran.',
            'Terus berinvestasi pada mesin, bahan, dan keterampilan tim agar layanan terus berkembang.',
        ],
        'values' => [
            ['icon' => 'check', 'title' => 'Teliti', 'text' => 'Setiap file kami periksa sebelum cetak: resolusi, margin, bleed, dan mode warna.'],
            ['icon' => 'clock', 'title' => 'Tepat waktu', 'text' => 'Estimasi pengerjaan kami sampaikan di awal dan kami berusaha memenuhinya.'],
            ['icon' => 'shield', 'title' => 'Bertanggung jawab', 'text' => 'Jika terjadi kesalahan dari sisi produksi, kami cetak ulang tanpa biaya tambahan.'],
            ['icon' => 'leaf', 'title' => 'Peduli lingkungan', 'text' => 'Kami menawarkan kertas daur ulang, tinta berbasis air, dan mengelola sisa potongan kertas.'],
        ],
    ],

    'features' => [
        ['icon' => 'palette', 'title' => 'Warna akurat & tajam', 'text' => 'Mesin dikalibrasi rutin dan setiap pekerjaan penting dapat disertai proof warna sebelum produksi massal.'],
        ['icon' => 'clock', 'title' => 'Pengerjaan cepat', 'text' => 'Produk standar seperti kartu nama dan stiker bisa selesai dalam 1–2 hari kerja. Tersedia layanan express.'],
        ['icon' => 'layers', 'title' => 'Banyak pilihan bahan', 'text' => 'Dari art paper, ivory, kraft, vinyl, hingga flexi dan albatros, lengkap dengan beragam finishing.'],
        ['icon' => 'shield', 'title' => 'Garansi cetak ulang', 'text' => 'Hasil cacat produksi kami ganti. Kepuasan Anda adalah ukuran kerja kami.'],
        ['icon' => 'headset', 'title' => 'Konsultasi gratis', 'text' => 'Bingung memilih bahan atau ukuran? Tim kami siap membantu lewat WhatsApp atau langsung di toko.'],
        ['icon' => 'truck', 'title' => 'Ambil atau kirim', 'text' => 'Ambil langsung di toko atau minta dikirim ke alamat Anda. Ongkos kirim dikonfirmasi sebelum pembayaran.'],
    ],

    'steps' => [
        ['title' => 'Pilih produk', 'text' => 'Telusuri katalog, pilih produk, tentukan jumlah, dan tuliskan spesifikasi seperti ukuran, bahan, dan finishing.'],
        ['title' => 'Kirim desain', 'text' => 'Unggah file desain Anda saat checkout. Belum punya desain? Hubungi kami, tim kami bisa membantu membuatkannya.'],
        ['title' => 'Konfirmasi & bayar', 'text' => 'Admin mengecek pesanan dan file, mengonfirmasi harga final, lalu Anda membayar lewat transfer atau di toko.'],
        ['title' => 'Produksi', 'text' => 'Pesanan dicetak, dipotong, difinishing, dan melewati kontrol kualitas. Status bisa Anda pantau di akun.'],
        ['title' => 'Ambil / terima', 'text' => 'Pesanan siap! Ambil di toko atau tunggu pengiriman. Cek isi pesanan saat diterima.'],
    ],

    'machines' => [
        ['icon' => 'printer', 'title' => 'Mesin Offset 4 Warna', 'text' => 'Untuk cetakan dalam jumlah besar seperti brosur, buku, dan kemasan. Biaya per lembar lebih hemat dan warna sangat konsisten.'],
        ['icon' => 'printer', 'title' => 'Digital Press Full Color', 'text' => 'Cocok untuk jumlah kecil sampai menengah, cetak cepat, dan data variabel seperti undangan dengan nama berbeda.'],
        ['icon' => 'layers', 'title' => 'Printer Format Lebar', 'text' => 'Mencetak banner, spanduk, poster besar, wallpaper, dan stiker hingga lebar 160 cm dengan tinta outdoor tahan cuaca.'],
        ['icon' => 'scissors', 'title' => 'Cutting Plotter & Die Cut', 'text' => 'Memotong stiker mengikuti bentuk (kiss cut dan die cut) dengan presisi tinggi untuk label dan logo.'],
        ['icon' => 'shield', 'title' => 'Laminasi & Finishing', 'text' => 'Laminasi doff/glossy, spot UV, emboss, hot print, jilid, lipat, dan perforasi untuk hasil yang lebih mewah dan awet.'],
        ['icon' => 'palette', 'title' => 'Sablon, DTF & Sublimasi', 'text' => 'Lini merchandise untuk kaos, mug, tote bag, dan tumbler dengan gambar tajam dan tahan cuci.'],
    ],

    'materials' => [
        ['title' => 'Kertas', 'items' => ['Art paper 120 / 150 / 210 / 260 / 310 gsm', 'Art carton 210 – 310 gsm', 'Ivory 230 / 310 gsm', 'HVS 70 / 80 gsm', 'Linen, concorde & kertas tekstur', 'Kraft, duplex & kertas daur ulang']],
        ['title' => 'Banner & Spanduk', 'items' => ['Flexi 280 / 340 / 440 gr', 'Albatros & luster', 'Backlit untuk lightbox', 'Kain (cotton / polyester)', 'Mesh untuk area berangin']],
        ['title' => 'Stiker & Label', 'items' => ['Vinyl putih & transparan', 'Chromo (kertas stiker)', 'Hologram & metalik', 'Stiker tahan air untuk botol', 'Label kemasan & barcode']],
        ['title' => 'Finishing', 'items' => ['Laminasi doff / glossy', 'Spot UV & hot print', 'Emboss & deboss', 'Jilid, lipat, dan potong die cut', 'Mata ayam, tali, dan tiang banner']],
    ],

    'faq' => [
        ['q' => 'Berapa minimal pemesanan?', 'a' => 'Minimal pemesanan berbeda untuk tiap produk dan tercantum di halaman produk. Misalnya kartu nama mulai 1 box, stiker mulai 10 lembar, dan mug custom mulai 1 buah.'],
        ['q' => 'Berapa lama pengerjaan pesanan?', 'a' => 'Produk cetak standar umumnya 1–3 hari kerja setelah desain disetujui dan pembayaran dikonfirmasi. Banner dan stiker bisa lebih cepat, sedangkan buku, kemasan, dan merchandise membutuhkan waktu lebih lama. Estimasi tertera pada setiap produk.'],
        ['q' => 'Format file apa yang sebaiknya saya kirim?', 'a' => 'Kami menyarankan PDF dengan font yang sudah di-outline, resolusi gambar minimal 300 dpi, dan mode warna CMYK. File JPG/PNG resolusi tinggi juga diterima. Lihat halaman Panduan Cetak untuk detailnya.'],
        ['q' => 'Saya belum punya desain, apakah bisa dibantu?', 'a' => 'Bisa. Tim desain kami dapat membuatkan desain berdasarkan logo dan arahan Anda. Biaya desain dikonfirmasi lewat admin sebelum pekerjaan dimulai.'],
        ['q' => 'Mengapa warna hasil cetak berbeda dengan di layar?', 'a' => 'Layar memakai warna cahaya (RGB) sedangkan cetak memakai tinta (CMYK) sehingga beberapa warna terang atau neon terlihat sedikit berbeda. Untuk pekerjaan yang sensitif warna, minta proof atau sample terlebih dahulu.'],
        ['q' => 'Bagaimana cara pembayaran?', 'a' => 'Anda dapat membayar lewat transfer bank atau langsung di toko. Setelah transfer, unggah bukti pembayaran pada halaman detail pesanan agar admin dapat memverifikasinya.'],
        ['q' => 'Apakah bisa dikirim ke luar kota?', 'a' => 'Bisa. Kami bekerja sama dengan beberapa ekspedisi. Ongkos kirim dihitung dan dikonfirmasi oleh admin berdasarkan berat dan tujuan sebelum Anda membayar.'],
        ['q' => 'Bagaimana jika hasil cetak tidak sesuai?', 'a' => 'Jika kesalahan berasal dari produksi (misalnya warna bergeser jauh dari proof, potongan miring, atau cacat cetak), kami cetak ulang tanpa biaya. Kesalahan pada file desain dari pelanggan tidak termasuk garansi.'],
    ],
];
