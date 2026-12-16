# PT. Amreta Viryatama Engineering — Redesain Website (Laravel)

Proyek PKL. Laravel 13, tanpa database dan tanpa build frontend (CSS/JS biasa di `public/`).

## Menjalankan dengan Laravel Herd
1. Letakkan folder ini di folder situs Herd (contoh: `C:\Users\<nama>\Herd\amreta-engineering`).
2. Buka terminal di folder proyek, lalu jalankan:
   ```
   composer install
   copy .env.example .env      (Windows)   # macOS/Linux: cp .env.example .env
   php artisan key:generate
   ```
3. Buka **http://amreta-engineering.test** (Herd otomatis membuat domain dari nama folder).
   Butuh PHP 8.3 atau lebih baru (atur di Herd > PHP).

## Di mana mengubah isi
| Yang diubah | Berkas |
|---|---|
| Nama, kontak, alamat, peta, mitra, daftar & deskripsi layanan | `config/amreta.php` |
| Halaman | `resources/views/pages/*.blade.php` |
| Header / footer | `resources/views/partials/` |
| Tampilan | `public/css/site.css` |
| Gambar | `public/images/` |

Halaman: `/` (beranda), `/profil`, `/contact`, `/layanan/{slug}`.
Deskripsi tiap layanan dan teks visi-misi masih perlu diisi dari perusahaan (lihat tanda TODO).
# Amerta-Wiryatama-Engineering
