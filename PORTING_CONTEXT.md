# InvenKampus — Konteks Port Next.js ke Laravel

## Tujuan pengguna

Port aplikasi Next.js `bazzventaris-main` ke Laravel dengan **tampilan, aset, navigasi, dan alur sedekat mungkin dengan aplikasi asli**. Laravel hanya menggantikan backend/template layer; jangan membuat UI minimal atau desain baru.

## Lokasi proyek

- Source Next.js asli: `C:\Users\bagas\Downloads\Semua projek\riki new\bazzventaris-main (1)\bazzventaris-main`
- Laravel hasil port: `C:\Users\bagas\Downloads\Semua projek\riki new\bazzventaris-main (1)\bazzventaris-main\laravel`

## Source asli

- Next.js 16 + React 19.
- Database source memakai Supabase dengan skema SQL di `db/schema.sql` dan `db/supabase_schema.sql`.
- Fitur asli: landing page, katalog/filter barang, detail barang, register/login user, profil, notifikasi, peminjaman/reservasi/pengembalian, login admin, dashboard admin, barang, pengguna, peminjaman, laporan CSV, unggah gambar.
- CSS publik asli: `app/globals.css`.
- CSS admin asli: `app/admin/admin.css`.
- Halaman utama: `app/page.jsx`.

## Laravel yang sudah dibuat

### Platform

- Laravel 13.44.1 dipasang melalui Composer/Herd.
- Database SQLite lokal digunakan.
- Migrasi inventaris: `database/migrations/2026_12_01_000000_create_inventory_tables.php`.
- Model: `Admin`, `Item`, `Loan`, `Notification`; `User` bawaan Laravel.
- Session user/admin melalui middleware `EnsureUser` dan `EnsureAdmin`.
- Route utama di `routes/web.php`.

### Data awal

Seeder `database/seeders/DatabaseSeeder.php` membuat:

- Admin: `admin@invenkampus.ac.id` / `admin123`
- Lima barang contoh.
- Foto barang **bukan file lokal ZIP**. Source Next.js memang memakai URL Unsplash berikut dan seeder Laravel sudah diubah untuk memakai URL yang sama:
  - Proyektor Multimedia
  - Laptop Asus
  - Kamera DSLR Canon
  - Speaker Portabel
  - Meja Kantor

## Aset dari ZIP

Sudah disalin ke `laravel/public`:

- `foto/bground.jpg`
- `foto/gedung.mp4`
- `foto/log.jpg`
- `foto/logoum.jpg`
- `file.svg`, `globe.svg`, `next.svg`, `vercel.svg`, `window.svg`
- CSS frontend asli disalin ke `public/css/invenkampus.css`.
- CSS admin asli disalin ke `public/css/admin.css`.

## Template Laravel yang sudah diperbarui

- `resources/views/layouts/app.blade.php`
  - Menggunakan navbar, logo, Google Poppins, Bootstrap Icons, CSS asli, dan footer bergaya aplikasi source.
- `resources/views/home.blade.php`
  - Landing page source-style: hero, about, alur peminjaman, dan kontak.
- `resources/views/items.blade.php`
  - Katalog grid + pencarian/filter dan kartu barang bergaya source.
- `resources/views/item.blade.php`
  - Detail barang bergaya source.
- `resources/views/login.blade.php`
  - Login/register dengan glass card source-style.
- `resources/views/profile.blade.php`
  - Profil source-style.

## Pekerjaan tersisa (penting)

Port visual belum selesai. Jangan mengklaim konversi selesai sebelum bagian berikut dipindahkan:

1. Detail form peminjaman dan kalender ketersediaan dari `app/form/[id]/page.jsx`.
2. Halaman pinjaman user, notifikasi, dan edit profil.
3. Semua halaman admin agar memakai layout/sidebar dan `admin.css` yang sama dengan source:
   - `app/admin/page.jsx`
   - `app/admin/login/page.jsx`
   - `app/admin/barang/page.jsx`
   - `app/admin/data/page.jsx`
   - `app/admin/peminjaman/page.jsx`
   - `app/admin/laporan/page.jsx`
4. Upload gambar dengan Laravel Storage/public disk.
5. Fitur update/pengembalian yang memerlukan foto kondisi awal/akhir.
6. Validasi interaksi user dan admin terhadap seluruh alur peminjaman.

## Status runtime / Herd — blocker aktif

Jangan memberi URL port baru tanpa verifikasi dulu.

Riwayat:

- `:8000` dipakai proyek lain dan pernah menampilkan HTTP 500.
- Percobaan server sementara di `:8017`, `:8188`, `:8190`, `:8191`, dan `:8200` tidak stabil atau berakhir dengan `ERR_CONNECTION_REFUSED`.
- Satu percobaan PHP 8.5 menghasilkan fatal timeout Carbon:
  `Maximum execution time of 30 seconds exceeded` di `vendor/nesbot/carbon/src/Carbon/CarbonInterval.php`.
- `php artisan test` sebelumnya pernah lulus `2/2` sebelum perubahan template lanjutan.
- Herd Desktop pernah terlihat berjalan, tetapi Herd CLI Windows pada instalasi ini tidak menyediakan perintah `link`; upaya `herd link` gagal.
- Kontrol GUI Herd via automation pernah timeout/reset.

## Rekomendasi langkah berikutnya

1. Pulihkan akses ke Herd GUI dan buat/tautkan site permanen ke folder Laravel (document root `public`).
2. Catat URL `.test` yang Herd hasilkan.
3. Gunakan URL `.test`, jangan mengandalkan `php artisan serve` dari sesi agen.
4. Jika PHP 8.5 tetap menghasilkan timeout Carbon, pilih versi PHP Herd yang kompatibel (8.3/8.4 bila terpasang) melalui GUI Herd dan verifikasi dengan halaman `/`.
5. Lanjutkan port Blade halaman user/admin sampai markup dan CSS mengikuti JSX source.
6. Setelah tiap batch: `php artisan optimize:clear`, `php artisan migrate:fresh --seed`, dan jalankan test/browser check.

## Catatan komunikasi

- Pengguna kesal karena implementasi awal hanya CRUD minimal dan beberapa URL port diberikan tanpa benar-benar tervalidasi.
- Respons berikutnya harus jujur soal status, tidak menjanjikan server telah hidup tanpa HTTP check yang terbukti.
- Prioritas pengguna: **identik secara tampilan dan fungsi dengan Next.js asli, hanya teknologinya Laravel**.
