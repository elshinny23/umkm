<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['slug' => 'stationery-kantor', 'name' => 'Stationery & Kantor', 'icon' => 'layers',
                'description' => 'Kartu nama, kop surat, amplop, dan nota untuk identitas usaha yang profesional.'],
            ['slug' => 'cetak-promosi', 'name' => 'Cetak Promosi', 'icon' => 'printer',
                'description' => 'Brosur, flyer, poster, dan katalog untuk memperkenalkan produk dan jasa Anda.'],
            ['slug' => 'banner-spanduk', 'name' => 'Banner & Spanduk', 'icon' => 'flag',
                'description' => 'Media promosi ukuran besar untuk indoor maupun outdoor, tahan cuaca dan tampil mencolok.'],
            ['slug' => 'stiker-label', 'name' => 'Stiker & Label', 'icon' => 'tag',
                'description' => 'Stiker vinyl dan label kemasan dengan potongan presisi sesuai bentuk logo Anda.'],
            ['slug' => 'merchandise', 'name' => 'Merchandise', 'icon' => 'gift',
                'description' => 'Mug, kaos, dan tote bag custom untuk souvenir, seragam komunitas, atau dijual kembali.'],
            ['slug' => 'kemasan-undangan', 'name' => 'Kemasan & Undangan', 'icon' => 'box',
                'description' => 'Paper bag, box kemasan, dan undangan dengan finishing premium.'],
        ];

        $order = 0;
        $catIds = [];
        foreach ($categories as $c) {
            $cat = Category::updateOrCreate(['slug' => $c['slug']], $c + ['sort_order' => $order++]);
            $catIds[$c['slug']] = $cat->id;
        }

        foreach ($this->products() as $p) {
            $cat = $p['category'];
            unset($p['category']);

            Product::updateOrCreate(
                ['slug' => $p['slug']],
                $p + [
                    'category_id' => $catIds[$cat],
                    'image' => 'images/products/'.$p['slug'].'.svg',
                    'is_active' => true,
                ]
            );
        }
    }

    /** Helper kecil agar daftar spesifikasi ringkas ditulis. */
    protected function specs(array $pairs): array
    {
        $out = [];
        foreach ($pairs as $label => $value) {
            $out[] = ['label' => $label, 'value' => $value];
        }

        return $out;
    }

    protected function products(): array
    {
        return [
            [
                'category' => 'stationery-kantor', 'slug' => 'kartu-nama', 'name' => 'Kartu Nama Premium',
                'short_description' => 'Kartu nama 2 sisi full color dengan pilihan laminasi dan spot UV.',
                'description' => "Kartu nama adalah kesan pertama Anda. Dicetak dengan mesin digital berresolusi tinggi pada art carton tebal sehingga warna tajam dan kartu terasa kokoh di tangan.\n\nTersedia laminasi doff atau glossy, serta opsi spot UV untuk logo yang menonjol. Satu box berisi 100 lembar ukuran standar 9 x 5,5 cm, potongan rapi dan siap dibagikan.",
                'specifications' => $this->specs(['Ukuran' => '9 x 5,5 cm', 'Bahan' => 'Art carton 260 gsm', 'Cetak' => 'Full color 2 sisi', 'Finishing' => 'Laminasi doff / glossy (opsional spot UV)', 'Isi per box' => '100 lembar']),
                'price' => 45000, 'unit' => 'box', 'min_order' => 1, 'estimated_days' => 1, 'is_featured' => true,
            ],
            [
                'category' => 'stationery-kantor', 'slug' => 'kop-surat', 'name' => 'Kop Surat A4',
                'short_description' => 'Kop surat resmi perusahaan dicetak full color di kertas HVS premium.',
                'description' => "Tampilkan identitas perusahaan di setiap dokumen resmi. Kop surat dicetak pada kertas HVS 80 gsm yang nyaman ditulis dan kompatibel dengan printer kantor.\n\nCocok untuk instansi, sekolah, kantor, dan bisnis yang rutin mengirim surat penawaran maupun surat resmi.",
                'specifications' => $this->specs(['Ukuran' => 'A4 (21 x 29,7 cm)', 'Bahan' => 'HVS 80 gsm / 100 gsm', 'Cetak' => 'Full color 1 sisi', 'Minimal order' => '100 lembar']),
                'price' => 1200, 'unit' => 'lembar', 'min_order' => 100, 'estimated_days' => 2, 'is_featured' => false,
            ],
            [
                'category' => 'stationery-kantor', 'slug' => 'amplop', 'name' => 'Amplop Custom',
                'short_description' => 'Amplop berlogo ukuran DL atau kabinet untuk korespondensi resmi.',
                'description' => "Lengkapi kop surat Anda dengan amplop senada. Dicetak dengan logo dan alamat perusahaan pada amplop putih berkualitas, tersedia ukuran standar DL dan kabinet.\n\nPerekat rapi dan kuat sehingga aman untuk mengirim dokumen penting.",
                'specifications' => $this->specs(['Ukuran' => 'DL (11 x 22 cm) / Kabinet (11,5 x 23 cm)', 'Bahan' => 'Amplop putih 90 gsm', 'Cetak' => 'Full color', 'Minimal order' => '100 pcs']),
                'price' => 1500, 'unit' => 'pcs', 'min_order' => 100, 'estimated_days' => 3, 'is_featured' => false,
            ],
            [
                'category' => 'stationery-kantor', 'slug' => 'nota-ncr', 'name' => 'Nota / Faktur NCR',
                'short_description' => 'Buku nota rangkap 2 atau 3 tanpa karbon, bernomor otomatis.',
                'description' => "Nota rangkap NCR tidak memerlukan kertas karbon: tulisan di lembar atas otomatis tercetak ke lembar di bawahnya. Rapi, bersih, dan praktis untuk toko, restoran, bengkel, maupun jasa.\n\nDapat ditambah penomoran otomatis, perforasi sobekan, dan sampul jilid.",
                'specifications' => $this->specs(['Ukuran' => 'A5 / 1/3 folio', 'Rangkap' => '2 atau 3 (putih, merah, kuning)', 'Isi per buku' => '50 set', 'Opsi' => 'Penomoran & perforasi', 'Minimal order' => '5 buku']),
                'price' => 18000, 'unit' => 'buku', 'min_order' => 5, 'estimated_days' => 4, 'is_featured' => false,
            ],
            [
                'category' => 'cetak-promosi', 'slug' => 'brosur-flyer', 'name' => 'Brosur & Flyer',
                'short_description' => 'Brosur dan flyer A5/A4 full color, cocok untuk promosi harian.',
                'description' => "Brosur dan flyer adalah media promosi paling fleksibel: dibagikan langsung, dititip di mitra, atau diselipkan pada paket pesanan.\n\nDicetak di art paper 120–150 gsm dengan warna cerah dan hasil potong lurus. Untuk jumlah besar kami menyarankan cetak offset agar biaya per lembar lebih hemat.",
                'specifications' => $this->specs(['Ukuran' => 'A6 / A5 / A4', 'Bahan' => 'Art paper 120 / 150 gsm', 'Cetak' => 'Full color 1 atau 2 sisi', 'Minimal order' => '100 lembar']),
                'price' => 800, 'unit' => 'lembar', 'min_order' => 100, 'estimated_days' => 2, 'is_featured' => true,
            ],
            [
                'category' => 'cetak-promosi', 'slug' => 'poster', 'name' => 'Poster A3 & A2',
                'short_description' => 'Poster tajam untuk event, promosi toko, dan dekorasi ruangan.',
                'description' => "Poster dicetak pada art paper 210 gsm dengan detail gambar tajam dan warna kontras. Cocok untuk pengumuman acara, menu, informasi produk, hingga dekorasi ruangan.\n\nTersedia laminasi doff agar tahan lecet dan tidak silau saat terkena cahaya.",
                'specifications' => $this->specs(['Ukuran' => 'A3 (29,7 x 42 cm) / A2 (42 x 59,4 cm)', 'Bahan' => 'Art paper 210 gsm', 'Finishing' => 'Laminasi doff / glossy (opsional)', 'Minimal order' => '1 lembar']),
                'price' => 12000, 'unit' => 'lembar', 'min_order' => 1, 'estimated_days' => 1, 'is_featured' => false,
            ],
            [
                'category' => 'cetak-promosi', 'slug' => 'brosur-lipat', 'name' => 'Brosur Lipat 3',
                'short_description' => 'Brosur lipat tiga (tri-fold) untuk company profile dan daftar layanan.',
                'description' => "Brosur lipat tiga memberi ruang lebih untuk menjelaskan layanan, harga, dan testimoni dalam satu lembar yang ringkas.\n\nKami melipat dengan mesin sehingga garis lipatan lurus dan rapi, lengkap dengan creasing agar kertas tidak retak.",
                'specifications' => $this->specs(['Ukuran jadi' => 'A4 dilipat 3 (9,9 x 21 cm)', 'Bahan' => 'Art paper 150 gsm', 'Cetak' => 'Full color 2 sisi', 'Finishing' => 'Creasing & lipat', 'Minimal order' => '100 lembar']),
                'price' => 2500, 'unit' => 'lembar', 'min_order' => 100, 'estimated_days' => 3, 'is_featured' => false,
            ],
            [
                'category' => 'cetak-promosi', 'slug' => 'katalog-booklet', 'name' => 'Katalog / Booklet',
                'short_description' => 'Katalog produk jilid steples atau perfect binding, 12–100 halaman.',
                'description' => "Tampilkan seluruh produk Anda dalam satu katalog yang rapi. Isi dicetak full color di art paper 120 gsm dengan sampul art carton 260 gsm dan laminasi.\n\nPilih jilid steples untuk katalog tipis atau perfect binding (lem panas) untuk buku yang lebih tebal. Tim kami membantu menyusun jumlah halaman yang efisien.",
                'specifications' => $this->specs(['Ukuran' => 'A5 / A4', 'Isi' => 'Art paper 120 gsm, 24 halaman (dapat disesuaikan)', 'Sampul' => 'Art carton 260 gsm + laminasi', 'Jilid' => 'Steples / perfect binding', 'Minimal order' => '10 eksemplar']),
                'price' => 35000, 'unit' => 'eksemplar', 'min_order' => 10, 'estimated_days' => 5, 'is_featured' => false,
            ],
            [
                'category' => 'banner-spanduk', 'slug' => 'spanduk-flexi', 'name' => 'Spanduk Flexi',
                'short_description' => 'Spanduk flexi outdoor tahan cuaca, harga per meter persegi.',
                'description' => "Spanduk flexi 280–340 gr dicetak dengan tinta outdoor yang tahan panas dan hujan. Cocok untuk pembukaan toko, promosi diskon, acara, dan penunjuk lokasi.\n\nSudah termasuk finishing mata ayam di setiap sudut dan lipat tepi. Isi lebar dan tinggi (dalam meter, boleh desimal) langsung di halaman produk; harga dihitung otomatis dari luas per meter persegi.",
                'specifications' => $this->specs(['Bahan' => 'Flexi 280 gr / 340 gr', 'Lebar maksimal' => '3,2 meter (tanpa sambungan)', 'Cetak' => 'Outdoor full color', 'Finishing' => 'Mata ayam & lipat tepi', 'Satuan harga' => 'Per m²']),
                'price' => 25000, 'unit' => 'lembar', 'min_order' => 1, 'estimated_days' => 1, 'is_featured' => true,
                // Ukuran custom aktif: harga = harga per m² x lebar x tinggi (1 x 1 m = 25.000, 2 x 1 m = 50.000).
                'allow_custom_size' => true, 'min_size' => 0.1, 'max_size' => 50,
            ],
            [
                'category' => 'banner-spanduk', 'slug' => 'x-banner', 'name' => 'X-Banner 60 x 160 cm',
                'short_description' => 'X-banner lengkap dengan tiang X, ringan dan mudah dibawa.',
                'description' => "X-banner praktis untuk pameran, bank, kasir, dan lobi. Rangka X ringan dapat dipasang dalam hitungan detik dan sudah termasuk dalam harga.\n\nDicetak pada bahan luster atau albatros yang tidak mudah melengkung dan tampil tajam.",
                'specifications' => $this->specs(['Ukuran' => '60 x 160 cm', 'Bahan' => 'Albatros / luster', 'Termasuk' => 'Tiang X + tas', 'Minimal order' => '1 set']),
                'price' => 85000, 'unit' => 'set', 'min_order' => 1, 'estimated_days' => 1, 'is_featured' => false,
            ],
            [
                'category' => 'banner-spanduk', 'slug' => 'roll-up-banner', 'name' => 'Roll-Up Banner 85 x 200 cm',
                'short_description' => 'Banner gulung aluminium, tampil profesional di pameran dan seminar.',
                'description' => "Roll-up banner memakai rangka aluminium dengan mekanisme gulung, sehingga gambar terlindungi saat disimpan dan terpasang kencang saat dipajang.\n\nIdeal untuk booth pameran, seminar, showroom, dan acara peluncuran produk.",
                'specifications' => $this->specs(['Ukuran' => '85 x 200 cm', 'Bahan cetak' => 'Albatros / luster', 'Termasuk' => 'Rangka aluminium + tas', 'Minimal order' => '1 set']),
                'price' => 235000, 'unit' => 'set', 'min_order' => 1, 'estimated_days' => 2, 'is_featured' => false,
            ],
            [
                'category' => 'stiker-label', 'slug' => 'stiker-vinyl', 'name' => 'Stiker Vinyl Cutting',
                'short_description' => 'Stiker vinyl anti air dipotong mengikuti bentuk (kiss cut / die cut).',
                'description' => "Stiker vinyl tahan air dan tahan gores untuk botol, laptop, helm, kaca, dan kemasan produk. Dipotong mengikuti bentuk logo dengan cutting plotter sehingga tepinya presisi.\n\nTersedia vinyl putih, transparan, dan metalik. Laminasi melindungi warna agar tidak cepat pudar.",
                'specifications' => $this->specs(['Ukuran lembar' => 'A3+ (32 x 48 cm)', 'Bahan' => 'Vinyl putih / transparan / hologram', 'Finishing' => 'Laminasi + kiss cut / die cut', 'Minimal order' => '5 lembar']),
                'price' => 20000, 'unit' => 'lembar', 'min_order' => 5, 'estimated_days' => 2, 'is_featured' => true,
            ],
            [
                'category' => 'stiker-label', 'slug' => 'label-kemasan', 'name' => 'Label Kemasan',
                'short_description' => 'Label produk bentuk bulat, kotak, atau custom untuk botol dan toples.',
                'description' => "Buat produk Anda terlihat siap jual dengan label berkualitas. Dicetak pada stiker vinyl atau chromo, dipotong rapi per label dan dapat diberikan dalam bentuk lembaran atau gulungan.\n\nCocok untuk makanan, minuman, kosmetik, dan produk rumahan yang membutuhkan tampilan profesional.",
                'specifications' => $this->specs(['Bentuk' => 'Bulat / kotak / custom', 'Bahan' => 'Vinyl putih anti air / chromo', 'Finishing' => 'Laminasi + potong per label', 'Minimal order' => '200 pcs']),
                'price' => 250, 'unit' => 'pcs', 'min_order' => 200, 'estimated_days' => 3, 'is_featured' => false,
            ],
            [
                'category' => 'merchandise', 'slug' => 'mug-custom', 'name' => 'Mug Custom Sublimasi',
                'short_description' => 'Mug keramik putih dengan cetak sublimasi, awet dan aman dicuci.',
                'description' => "Mug keramik putih berkualitas dengan cetak sublimasi: tinta menyatu dengan lapisan mug sehingga gambar tidak mudah luntur dan aman dicuci berulang kali.\n\nPilihan tepat untuk souvenir kantor, hadiah ulang tahun, merchandise komunitas, maupun dijual kembali.",
                'specifications' => $this->specs(['Bahan' => 'Keramik putih kelas A (±11 oz)', 'Cetak' => 'Sublimasi full color', 'Area cetak' => 'Keliling mug (±21 x 9 cm)', 'Minimal order' => '1 pcs']),
                'price' => 35000, 'unit' => 'pcs', 'min_order' => 1, 'estimated_days' => 3, 'is_featured' => true,
            ],
            [
                'category' => 'merchandise', 'slug' => 'kaos-sablon', 'name' => 'Kaos Sablon DTF',
                'short_description' => 'Kaos cotton combed 30s dengan sablon DTF tajam dan tahan cuci.',
                'description' => "Kaos cotton combed 30s yang adem dan nyaman dengan sablon DTF: detail halus, warna penuh, dan elastis mengikuti kain. Tidak retak walau sering dicuci.\n\nCocok untuk seragam komunitas, panitia acara, kaos brand, dan hadiah. Pilih ukuran S sampai XXL pada catatan pesanan.",
                'specifications' => $this->specs(['Bahan' => 'Cotton combed 30s', 'Cetak' => 'DTF full color', 'Ukuran' => 'S – XXL', 'Warna kaos' => 'Hitam, putih, navy, abu, dll.', 'Minimal order' => '1 pcs']),
                'price' => 85000, 'unit' => 'pcs', 'min_order' => 1, 'estimated_days' => 4, 'is_featured' => true,
            ],
            [
                'category' => 'merchandise', 'slug' => 'tote-bag', 'name' => 'Tote Bag Kanvas',
                'short_description' => 'Tote bag kanvas ramah lingkungan dengan sablon logo atau desain.',
                'description' => "Tote bag kanvas yang kuat dan dapat dipakai berulang, alternatif ramah lingkungan pengganti kantong plastik. Sablon logo di satu atau dua sisi.\n\nSering dipilih untuk goodie bag seminar, toko buku, butik, dan merchandise kampanye.",
                'specifications' => $this->specs(['Ukuran' => '35 x 40 cm', 'Bahan' => 'Kanvas 10 oz', 'Cetak' => 'Sablon / DTF', 'Minimal order' => '10 pcs']),
                'price' => 40000, 'unit' => 'pcs', 'min_order' => 10, 'estimated_days' => 5, 'is_featured' => false,
            ],
            [
                'category' => 'kemasan-undangan', 'slug' => 'paper-bag', 'name' => 'Paper Bag Custom',
                'short_description' => 'Paper bag berlogo dengan tali, tersedia kraft maupun art carton.',
                'description' => "Paper bag berlogo membuat belanjaan pelanggan menjadi iklan berjalan. Pilih kraft untuk kesan natural atau art carton dengan laminasi untuk tampilan mewah.\n\nTali kur atau pita, ukuran dapat disesuaikan dengan produk Anda.",
                'specifications' => $this->specs(['Ukuran' => 'Custom (mis. 25 x 31 x 10 cm)', 'Bahan' => 'Kraft 150 gsm / art carton 210 gsm', 'Tali' => 'Kur / pita', 'Minimal order' => '50 pcs']),
                'price' => 4500, 'unit' => 'pcs', 'min_order' => 50, 'estimated_days' => 6, 'is_featured' => false,
            ],
            [
                'category' => 'kemasan-undangan', 'slug' => 'box-kemasan', 'name' => 'Box Kemasan Produk',
                'short_description' => 'Dus produk die cut dengan ukuran dan desain sesuai produk Anda.',
                'description' => "Kemasan yang baik melindungi produk sekaligus membangun citra merek. Box dicetak offset pada ivory/duplex, dipotong dengan pisau die cut khusus ukuran produk Anda, lalu dilipat dan dilem.\n\nTersedia laminasi, spot UV, dan hot print emas untuk tampilan premium. Kami membantu membuat dieline bila Anda belum punya.",
                'specifications' => $this->specs(['Bahan' => 'Ivory 310 gsm / duplex', 'Cetak' => 'Offset full color', 'Finishing' => 'Laminasi, spot UV, hot print', 'Bentuk' => 'Tuck end / lock bottom / custom', 'Minimal order' => '50 pcs']),
                'price' => 7500, 'unit' => 'pcs', 'min_order' => 50, 'estimated_days' => 7, 'is_featured' => true,
            ],
            [
                'category' => 'kemasan-undangan', 'slug' => 'undangan', 'name' => 'Undangan Pernikahan',
                'short_description' => 'Undangan elegan dengan amplop, pilihan emboss, hot print, dan insert.',
                'description' => "Momen istimewa pantas dengan undangan yang berkesan. Kami mencetak pada art carton atau kertas tekstur dengan opsi emboss, hot print emas, dan laminasi.\n\nSudah termasuk amplop dan cetak nama tamu (data variabel) bila diperlukan. Kirimkan teks dan referensi desain, tim kami siap membantu menata.",
                'specifications' => $this->specs(['Ukuran' => 'A5 / 14 x 21 cm', 'Bahan' => 'Art carton 260 gsm / kertas tekstur', 'Finishing' => 'Emboss, hot print, laminasi', 'Termasuk' => 'Amplop', 'Minimal order' => '100 pcs']),
                'price' => 3500, 'unit' => 'pcs', 'min_order' => 100, 'estimated_days' => 5, 'is_featured' => true,
            ],
        ];
    }
}
