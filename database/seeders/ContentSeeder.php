<?php

namespace Database\Seeders;

use App\Models\Gallery;
use App\Models\Testimonial;
use App\Models\Video;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->gallery();
        $this->videos();
        $this->testimonials();
    }

    protected function gallery(): void
    {
        $items = [
            ['kartu-nama-eksekutif', 'Kartu nama eksekutif', 'Art carton 260 gsm dengan laminasi doff dan spot UV pada logo.', 'Stationery'],
            ['brosur-lipat-klinik', 'Brosur lipat tiga untuk klinik', 'Brosur tri-fold full color dengan creasing rapi.', 'Cetak Promosi'],
            ['spanduk-pembukaan-toko', 'Spanduk pembukaan toko', 'Flexi 340 gr outdoor dengan mata ayam di setiap sudut.', 'Banner'],
            ['stiker-kemasan-kopi', 'Stiker kemasan kopi', 'Stiker vinyl anti air, kiss cut bentuk bulat.', 'Stiker'],
            ['mug-souvenir-kantor', 'Mug souvenir kantor', 'Mug sublimasi dengan logo perusahaan untuk acara tahunan.', 'Merchandise'],
            ['kaos-komunitas', 'Kaos komunitas', 'Cotton combed 30s dengan sablon DTF dua warna.', 'Merchandise'],
            ['paper-bag-butik', 'Paper bag butik', 'Art carton dengan laminasi doff dan tali pita.', 'Kemasan'],
            ['undangan-elegan', 'Undangan pernikahan elegan', 'Hot print emas dengan amplop senada.', 'Undangan'],
            ['mesin-offset', 'Mesin offset di workshop kami', 'Mesin offset 4 warna untuk pesanan jumlah besar.', 'Workshop'],
            ['printer-format-lebar', 'Printer format lebar', 'Mencetak banner dan stiker hingga lebar 160 cm.', 'Workshop'],
            ['katalog-umkm', 'Katalog produk UMKM', 'Katalog 24 halaman, sampul laminasi, jilid steples.', 'Cetak Promosi'],
            ['roll-up-pameran', 'Roll-up banner pameran', 'Roll-up 85 x 200 cm untuk booth pameran.', 'Banner'],
        ];

        foreach ($items as $i => [$file, $title, $caption, $tag]) {
            Gallery::updateOrCreate(
                ['image' => 'images/gallery/'.$file.'.svg'],
                ['title' => $title, 'caption' => $caption, 'tag' => $tag, 'sort_order' => $i, 'is_published' => true]
            );
        }
    }

    protected function videos(): void
    {
        $items = [
            ['profil-percetakan', 'Profil Media Kreasi', 'Kenali percetakan kami: layanan, mesin, dan komitmen kualitas untuk setiap pesanan.'],
            ['alur-pemesanan', 'Alur Pemesanan Cetak Online', 'Lima langkah mudah memesan cetakan dari memilih produk sampai pesanan di tangan Anda.'],
            ['katalog-produk', 'Katalog Produk Cetak Kami', 'Ringkasan produk unggulan: stationery, cetak promosi, banner, stiker, merchandise, dan kemasan.'],
        ];

        foreach ($items as $i => [$file, $title, $desc]) {
            Video::updateOrCreate(
                ['file_path' => 'videos/'.$file.'.mp4'],
                [
                    'title' => $title,
                    'description' => $desc,
                    'source_type' => 'file',
                    'thumbnail' => 'images/videos/'.$file.'.jpg',
                    'sort_order' => $i,
                    'is_published' => true,
                ]
            );
        }
    }

    protected function testimonials(): void
    {
        $items = [
            ['Rina Anggraini', 'Pemilik toko kue', 'Stiker dan paper bag untuk toko kue saya hasilnya rapi sekali, warnanya persis seperti desain. Pelanggan jadi sering bertanya siapa yang mencetak.'],
            ['Budi Santoso', 'Manajer operasional, CV Maju Jaya', 'Kami langganan cetak nota dan kop surat tiap bulan. Pengerjaan selalu tepat waktu dan admin responsif menjawab pertanyaan.'],
            ['Dewi Lestari', 'Panitia seminar kampus', 'Pesan roll-up banner dan X-banner mendadak untuk seminar, selesai dalam sehari. Sangat membantu dan hasilnya tajam.'],
            ['Andi Pratama', 'Ketua komunitas sepeda', 'Kaos komunitas kami disablon DTF dan tidak retak setelah berkali-kali dicuci. Harga juga masuk akal untuk jumlah kecil.'],
            ['Sinta Maharani', 'Pemilik butik', 'Undangan dan kartu ucapan butik saya dibuat dengan hot print emas. Detailnya halus dan terlihat mewah. Terima kasih tim Media Kreasi!'],
            ['Hendra Wijaya', 'Pemilik kedai kopi', 'Awalnya bingung memilih bahan label, tim memberi saran vinyl anti air. Pas sekali untuk botol cold brew yang masuk kulkas.'],
        ];

        foreach ($items as [$name, $role, $content]) {
            Testimonial::updateOrCreate(
                ['name' => $name],
                ['role' => $role, 'content' => $content, 'rating' => 5, 'is_published' => true]
            );
        }
    }
}
