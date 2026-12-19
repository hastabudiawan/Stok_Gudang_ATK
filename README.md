# Stok Gudang ATK

Aplikasi pencatatan stok gudang untuk toko alat tulis (Kasus C). Saldo stok selalu bisa dipercaya dan setiap angka bisa ditelusuri sampai ke petugas yang mencatatnya.

## 1. Cara Menjalankan

- Tech stack dan versi:
  - PHP 8.3 atau lebih baru (dikembangkan dengan PHP 8.5.9)
  - Laravel 13 dengan Laravel Breeze (Blade) untuk login
  - PostgreSQL 15 atau lebih baru
  - Tailwind CSS, Alpine.js, Chart.js, dan Vite (Node.js 20 atau lebih baru)
- Prasyarat yang harus terinstall:
  - PHP 8.3+ dengan ekstensi yang dibutuhkan Laravel, ditambah `pdo_pgsql` (cek dengan `php -m | grep pgsql`)
  - Composer 2
  - Node.js 20+ dan npm
  - PostgreSQL 15+ dan service-nya sudah berjalan
- Cara mengisi konfigurasi (.env):

  ```bash
  composer install
  cp .env.example .env
  php artisan key:generate
  ```

  Lalu buka `.env` dan sesuaikan bagian database dengan PostgreSQL di komputer Anda:

  ```dotenv
  DB_CONNECTION=pgsql
  DB_HOST=127.0.0.1
  DB_PORT=5432
  DB_DATABASE=stok_gudang
  DB_USERNAME=postgres
  DB_PASSWORD=isi_password_postgres_anda
  ```

  `APP_TIMEZONE=Asia/Jakarta` dan `APP_LOCALE=id` sudah ada di `.env.example`. Zona waktu ini dipakai untuk menentukan "hari ini" pada validasi tanggal dan transaksi koreksi.

- Cara menyiapkan database:

  ```bash
  psql -U postgres -c "CREATE DATABASE stok_gudang;"
  php artisan migrate --seed
  ```

  Perintah `--seed` membuat akun uji coba dan contoh 10 barang beserta transaksinya.

- Cara menjalankan aplikasi:

  ```bash
  npm install
  npm run build
  php artisan serve
  ```

  Buka http://127.0.0.1:8000 lalu masuk dengan salah satu akun di bagian 2. Untuk menjalankan test otomatis: `php artisan test`.

## 2. Akun Uji Coba

Semua akun memakai password `password`.

| Role | Email | Password | Yang bisa dilakukan |
| --- | --- | --- | --- |
| Pemilik | owner@tokoatk.test | password | Semua fitur, termasuk menambah, mengubah, dan menonaktifkan barang |
| Petugas | petugas1@tokoatk.test | password | Mencatat barang masuk/keluar, koreksi, stock opname, melihat riwayat dan rekap |
| Petugas | petugas2@tokoatk.test | password | Sama seperti petugas 1 (dipakai untuk menguji dua petugas bersamaan) |
| Petugas | petugas3@tokoatk.test | password | Sama seperti petugas 1 |

## 3. Keputusan dan Asumsi

Kenapa memilih kasus ini: Saya memilih Kasus C karena masalah Pak Hendra berpusat pada satu hal, yaitu angka stok yang tidak bisa dipercaya dan tidak bisa ditelusuri. Itu mendorong desain yang tegas di tiga tempat: catatan transaksi yang tidak bisa diubah, penjagaan agar saldo tidak pernah minus, dan perlindungan dari klik ganda. Ketiganya bisa dibuktikan dengan test otomatis, dan masalah lanjutannya (tanggal mundur, stock opname, dua petugas bersamaan) ikut terjawab oleh fondasi yang sama.

| Hal yang kurang jelas | Keputusan saya | Alasannya |
| --- | --- | --- |
| Jumlah barang bulat atau desimal | Bilangan bulat | Barang ATK dihitung per pcs, box, atau rim. Bilangan bulat menghindari selisih pembulatan |
| Kapan stok disebut "di bawah minimum" | Stok kurang dari stok minimum disebut "Di bawah minimum", stok 0 disebut "Habis" | Sesuai kalimat di soal. Barang habis tetap terlihat walau stok minimumnya 0 |
| Cara memperbaiki salah input | Transaksi koreksi yang membalik transaksi asal (jenis berlawanan, jumlah sama, tertaut ke transaksi asal), lalu petugas menginput transaksi yang benar. Satu transaksi hanya bisa dikoreksi sekali | Transaksi lama tidak disentuh sama sekali sehingga jejak audit utuh |
| Tanggal pada transaksi koreksi | Tanggal hari ini, bukan tanggal transaksi asal | Rekap bulan yang sudah lewat tidak berubah diam-diam |
| Tanggal transaksi biasa | Boleh mundur, tidak boleh melewati hari ini | Mendukung petugas yang telat input dan mencegah salah ketik tahun |
| Saldo masa lalu dan urutan transaksi dalam satu hari | Sebelum menyimpan, saldo dicek di setiap tanggal sejak tanggal transaksi sampai sekarang. Saldo dinilai per akhir hari | Mencegah saldo masa lalu menjadi minus. Aplikasi hanya mencatat tanggal, bukan jam |
| Asal angka saldo awal bulan | Dihitung dari seluruh transaksi sebelum tanggal 1, tidak disimpan terpisah | Saldo awal pasti sama dengan saldo akhir bulan sebelumnya |
| Cara mengisi stok awal barang baru | Lewat menu Barang Masuk, bukan kolom di form barang | Setiap angka punya riwayat dan pelaku |
| Barang yang sudah pernah bertransaksi | Dinonaktifkan, tidak dihapus | Riwayat transaksi tetap utuh dan bisa ditelusuri |
| Peran pengguna | Pemilik mengelola barang. Petugas mencatat transaksi, koreksi, opname, serta melihat riwayat dan rekap. Registrasi publik dimatikan, akun dibuat lewat seeder | Soal hanya meminta login bawaan framework, jadi peran dibuat sederhana |
| Tombol Simpan ditekan berkali-kali atau sinyal putus-sambung | Setiap form membawa kunci unik yang dibuat saat form tampil. Permintaan dengan kunci yang sama hanya diproses sekali. Tombol juga dinonaktifkan setelah diklik | Dijaga di server, jadi tetap aman walau browser mengirim ulang permintaan |
| Form dari tab lama dikirim lagi setelah transaksinya tersimpan | Dianggap duplikat dan muncul pesan "sudah tersimpan sebelumnya" | Mencegah transaksi dobel lebih penting daripada menyimpan isi form yang sama persis |
| Dua petugas mengeluarkan stok terakhir bersamaan | Baris barang dikunci selama transaksi database berlangsung (`SELECT ... FOR UPDATE`). Petugas kedua menunggu, lalu ditolak karena saldo sudah habis | Hanya satu yang boleh berhasil |
| Stock opname | Satu barang per input. Selisihnya dicatat sebagai transaksi penyesuaian bertanggal hari ini. Jika tidak ada selisih, tidak ada transaksi | Sederhana dan jejaknya jelas |
| Kolom saldo di tabel barang | Disimpan sebagai cache dan diubah dalam transaksi database yang sama dengan pencatatan transaksi. Sumber kebenaran tetap tabel transaksi | Daftar barang cepat dibuka, dan ada test yang membandingkan keduanya |
| Pilihan database | PostgreSQL | Mendukung kunci baris dan constraint `CHECK` yang menjaga stok tidak minus di level database |

## 4. Yang Belum Selesai

- Stock opname baru bisa satu barang per input, belum banyak barang sekaligus.
- Urutan transaksi dalam satu hari tidak dibedakan karena hanya tanggal yang dicatat, jadi saldo dinilai per akhir hari.
- Belum ada halaman kelola pengguna. Akun dibuat lewat seeder.
- Reset kata sandi lewat email belum berfungsi karena layanan email belum dikonfigurasi.
- Rekap bulanan belum bisa diekspor ke Excel, hanya bisa dicetak.
