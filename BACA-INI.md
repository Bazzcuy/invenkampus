# InvenKampus - Panduan Jalanin di Laptop Lain

## Yang perlu di-install dulu (cuma ini doang)

**Herd** — [https://herd.laravel.com](https://herd.laravel.com) (download versi Windows, install seperti biasa, lalu buka aplikasinya minimal sekali supaya PHP-nya ke-setup).

Gak perlu install Composer, Node, atau apa pun lagi. Folder `vendor/` (semua dependency Laravel) udah ikut dikirim di dalam zip, jadi tinggal pakai.

## Cara jalanin

1. Extract zip-nya ke folder mana aja.
2. Masuk ke folder `laravel/`.
3. Double-click **`JALANKAN.bat`**.
4. Tunggu sebentar sampai muncul tulisan server jalan di jendela hitam (CMD), browser bakal kebuka otomatis ke `http://127.0.0.1:8277`.
5. Selama masih dipakai, **jangan tutup jendela CMD itu**. Kalau udah selesai, tinggal tutup jendelanya (atau CTRL+C).

Kalau mau buka manual (misal browser kebuka duluan sebelum server siap), tinggal refresh atau buka sendiri: `http://127.0.0.1:8277`

## Login Admin

Panel admin ada di: `http://127.0.0.1:8277/admin/login`

| Email | Password |
|---|---|
| `admin@invenkampus.ac.id` | `admin123` |

## Login User (mahasiswa)

Gak ada akun default buat user biasa — tinggal klik **Daftar Akun** di halaman login (`http://127.0.0.1:8277/login`) dan isi sendiri, bebas pakai email apa aja (gak perlu email asli, cuma disimpan lokal di database).

## Alur Pakai Singkat

1. **User**: Login/daftar → lihat daftar barang → ajukan pinjam (reservasi) → status jadi *Menunggu Persetujuan*.
2. **Admin**: Login admin → menu *Peminjaman* → klik **Setujui** (atau **Tolak**) pesanan yang masuk.
3. **User**: Kalau udah disetujui, tombol **Ambil Barang** muncul di halaman "Pinjaman Anda" → upload foto bukti fisik → status jadi *Dipinjam*.
4. **User**: Kalau udah selesai pakai, klik **Kembalikan** → upload foto bukti lagi → status jadi *Dikembalikan*.
5. Admin juga bisa "Paksa Selesai" kalau user gak kembaliin sendiri lewat panel admin.

## Troubleshooting

- **Muncul pesan "PHP dari Herd tidak ditemukan"** → berarti Herd belum pernah dibuka. Buka aplikasi Herd-nya dulu sekali (biar PHP-nya ke-install), lalu coba `JALANKAN.bat` lagi.
- **Port 8277 lagi dipakai / error "Address already in use"** → berarti ada proses lama yang belum mati. Tutup semua jendela CMD yang masih jalanin `php -S`, atau restart laptop, lalu coba lagi.
- **Upload foto bukti gagal terus** → ini bug khusus PHP dev server bawaan Windows (`upload_tmp_dir` suka kosong). Udah di-fix lewat `JALANKAN.bat` (pakai folder `storage/app/tmp_uploads`). Kalau tetap gagal, pastikan folder itu ada dan gak di-lock antivirus.
- **Mau reset semua data ke kondisi awal (hapus semua user/pinjaman, balikin ke 5 barang contoh)** → hapus file `database/database.sqlite`, lalu jalanin `JALANKAN.bat` lagi (otomatis bikin ulang + seed data awal).
- **Mau ganti port** (misal 8277 sering bentrok) → edit `JALANKAN.bat`, ganti semua angka `8277` jadi port lain, misal `8300`.

## Catatan Teknis (buat yang penasaran/ngedit kode)

- Project ini Laravel (PHP), bukan Next.js — migrasi penuh dari versi Next.js sebelumnya, tampilan & gambar dibikin sama persis.
- Database pakai **SQLite** (file `database/database.sqlite`), jadi gak perlu install MySQL/phpMyAdmin apa pun.
- Kalau mau edit kode terus lihat perubahannya, server perlu di-restart manual (tutup jendela CMD, jalanin `JALANKAN.bat` lagi) — gak ada hot-reload.
