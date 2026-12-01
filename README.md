# Nusa Print — Website Percetakan (Laravel)

Website percetakan lengkap: landing page, profil & penjelasan toko, katalog produk, galeri hasil cetak,
video, keranjang & checkout (seperti toko online), area pelanggan, dan **dashboard admin terpisah**.

> Nama toko, alamat, rekening, jam buka, teks "Tentang Kami", FAQ, dll. ada di `config/shop.php` — ganti dengan data toko Anda.

## Menjalankan (Windows 11 + XAMPP, PowerShell)

Syarat: **PHP 8.2+** (XAMPP 8.2 cukup), [Composer](https://getcomposer.org/download/), dan ekstensi PHP
`pdo_sqlite`, `sqlite3`, `mbstring`, `fileinfo`, `openssl` (semuanya biasanya sudah aktif di XAMPP;
cek dengan `php -m`, aktifkan lewat `C:\xampp\php\php.ini` dengan menghapus tanda `;` di depan `extension=...`).

Proyek ini sudah menyertakan `.env` (dengan `APP_KEY`) dan `database\database.sqlite` kosong.

```powershell
cd C:\xampp\htdocs\percetakan
composer install
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Buka http://localhost:8000 (bukan lewat Apache/`localhost/percetakan`; `artisan serve` paling mudah).

- `storage:link` di Windows butuh hak symlink: jalankan PowerShell **sebagai Administrator**, atau aktifkan
  *Developer Mode* (Settings → System → For developers). Tanpa ini, gambar/video yang diunggah admin tidak tampil.
- Kalau `.env` tidak ada: `copy .env.example .env` lalu `php artisan key:generate`.
- Kalau ingin memakai Apache XAMPP, arahkan `DocumentRoot` ke folder `public`.

**Akun admin awal** (dari `.env`: `ADMIN_EMAIL`, `ADMIN_PASSWORD`; default `admin@nusaprint.test` / `Admin#12345`).
**Ganti password ini sebelum dipakai sungguhan** — ubah di `.env` lalu `php artisan migrate:fresh --seed` (development), atau ganti lewat halaman Profil setelah login.
Pelanggan mendaftar sendiri di `/daftar`.

Tes: `php artisan test`

## Fitur

**Publik:** Beranda (hero, statistik, tentang, layanan, produk unggulan, video, galeri, testimoni), Tentang Kami
(kisah, visi misi, mesin, alur produksi, nilai), Produk + filter/cari, Detail produk (spesifikasi, estimasi harga),
Galeri (lightbox), Video (YouTube atau file MP4), Panduan Cetak, Kontak + FAQ.

**Ukuran custom (spanduk, stiker, dll.):** di form produk admin ada tombol **on/off "Ukuran custom"**. Jika ON, harga produk dibaca sebagai
**harga per m²** dan pelanggan mengisi lebar × tinggi (meter, boleh desimal, mis. `1,5` atau `0,75`). Harga = luas × harga per m²
(Rp 25.000/m²: 1×1 m = 25.000, 2×1 m = 50.000, 1,5×2 m = 75.000). Batas minimum/maksimum per sisi diatur admin. Harga dihitung ulang di server.

**Ulasan ala Play Store:** di halaman produk ada ringkasan rating, sebaran bintang, dan daftar ulasan. Pelanggan yang login memberi
bintang + komentar dengan **nama akunnya** (satu ulasan per akun per produk, bisa diedit/dihapus sendiri). Admin memoderasi di menu **Ulasan**.

**Pelanggan:** keranjang (tanpa login), checkout (wajib login) dengan unggah file desain, pesanan saya + progres status,
batalkan pesanan (selama menunggu konfirmasi), unggah bukti bayar, profil & ganti password.

**Admin (`/admin`):** statistik & grafik, kelola pesanan (status, pembayaran, ongkir, catatan, invoice cetak, unduh file),
produk, kategori, galeri, video, pesan masuk, daftar pengguna.

## Keamanan akses admin

- Semua route `/admin/*` memakai middleware `auth` **dan** `admin` (`EnsureUserIsAdmin`): tamu → halaman login,
  user biasa → **403**, hanya `role = admin` yang masuk.
- Kolom `role` **tidak** ada di `$fillable` model `User`; form registrasi/profil tidak bisa menaikkan role.
  Daftar pengguna di admin bersifat baca-saja. Admin baru dibuat lewat seeder atau `php artisan tinker`:
  `User::where('email','x@y.com')->first()->forceFill(['role'=>'admin'])->save();`
- Harga/total dihitung ulang di server; status & pembayaran pesanan tidak bisa diisi dari form pelanggan.
- Pesanan & berkas milik pelanggan dicek kepemilikannya (404 untuk milik orang lain); file desain & bukti bayar
  disimpan privat, bukan di folder publik.
- Login dibatasi percobaan (rate limit), session diregenerasi saat login, semua output di-escape.

`tests/Feature/AdminAccessTest.php` dan `ShopFlowTest.php` menguji hal-hal di atas.

## Aset

Gambar produk/galeri/hero berupa ilustrasi SVG di `public/images`, video contoh di `public/videos` — semuanya
**ilustrasi buatan, bukan foto asli**. Ganti dengan foto/video toko Anda lewat dashboard admin (Produk, Galeri, Video).
