# Lab10Web — Praktikum 13

Project ini merupakan kelanjutan dari Lab10Web Praktikum 10. Praktikum 13 berfokus pada pemeriksaan kualitas aplikasi web: testing, debugging, evaluasi performa, usability, serta materi tambahan pagination dan pencarian AJAX.

## 1. Identitas
- Nama: Ahdan Daffa Handriyanto
- NIM: 312510375
- Program Studi: Informatika
- Mata Kuliah: Pemrograman Web
- Praktikum: 13

## 2. Fitur project
- Halaman beranda dengan struktur modular.
- Daftar artikel dari database MySQL.
- Pencarian artikel berdasarkan judul atau isi menggunakan Fetch API.
- Pagination sisi server dengan `LIMIT` dan `OFFSET`.
- Debounce pencarian selama 350 milidetik.
- Form untuk menambahkan artikel.
- Prepared statement untuk query pencarian dan penyimpanan.
- Penanganan respons JSON dan kondisi request gagal.

> Catatan: arsip Lab10Web asal yang digunakan tidak memiliki fitur autentikasi/role dan integrasi API eksternal. Jangan menandai pengujian fitur tersebut PASS. Tandai tidak tersedia/tidak relevan dan jelaskan alasannya.

## 3. Kebutuhan
- XAMPP (Apache dan MySQL/MariaDB).
- PHP dengan ekstensi MySQLi.
- Browser Chrome, Edge, atau Firefox.
- Editor kode, misalnya Visual Studio Code.

## 4. Cara instalasi dan menjalankan
1. Ekstrak folder `Lab10Web` ke `C:\xampp\htdocs\Lab10Web`.
2. Buka XAMPP Control Panel.
3. Jalankan **Apache** dan **MySQL**.
4. Buka `http://localhost/phpmyadmin`.
5. Pilih menu **Import**, lalu pilih file `database/praktikum13.sql`.
6. Klik **Import/Go** dan pastikan database `latihan_oop` serta tabel `artikel` berhasil dibuat.
7. Periksa `config.php`. Pengaturan bawaan: host `localhost`, username `root`, password kosong, database `latihan_oop`. Sesuaikan jika konfigurasi XAMPP berbeda.
8. Buka `http://localhost/Lab10Web/index.php?page=home`.
9. Pilih menu **Data Artikel** atau buka `http://localhost/Lab10Web/index.php?page=artikel`.

## 5. Cara mencoba fitur
### A. Melihat pagination
1. Buka halaman Data Artikel.
2. Pastikan daftar artikel tampil.
3. Klik **Berikutnya** untuk berpindah halaman.
4. Klik **Sebelumnya** untuk kembali.

### B. Mencoba pencarian AJAX
1. Ketik kata yang ada pada judul atau isi artikel.
2. Tunggu sebentar hingga hasil diperbarui.
3. Coba kata yang tidak tersedia untuk melihat pesan data tidak ditemukan.
4. Hapus kata pencarian untuk menampilkan seluruh data lagi.
5. Perhatikan bahwa daftar diperbarui tanpa memuat ulang seluruh halaman.

### C. Menambah artikel
1. Buka menu Tambah Artikel.
2. Isi judul dan isi artikel.
3. Simpan, lalu kembali ke daftar artikel.
4. Cari judul artikel yang baru ditambahkan.

## 6. Struktur folder utama
```text
Lab10Web/
├── api/
│   └── artikel-list.php
├── assets/
│   └── js/
│       └── artikel-list.js
├── class/
├── database/
│   └── praktikum13.sql
├── dokumentasi/
│   └── PANDUAN_PRAKTIKUM_13.md
├── module/
│   └── artikel/
│       ├── index.php
│       └── tambah.php
├── screenshoot/
│   ├── (bukti Praktikum 10 yang sudah tersedia)
│   └── PANDUAN_SCREENSHOT_PRAKTIKUM13.md
├── template/
├── config.php
└── index.php
```

## 7. File penting Praktikum 13
| File | Kegunaan |
|---|---|
| `api/artikel-list.php` | Endpoint JSON untuk pencarian dan pagination. |
| `assets/js/artikel-list.js` | Fetch API, debounce, render hasil, dan tombol pagination. |
| `module/artikel/index.php` | Tampilan daftar dan kolom pencarian. |
| `module/artikel/tambah.php` | Form tambah artikel. |
| `database/praktikum13.sql` | Membuat database/tabel dan memasukkan data contoh. |
| `config.php` | Konfigurasi koneksi database. |

## 8. Bukti screenshot
Urutan screenshot yang perlu dikumpulkan ada di `screenshoot/PANDUAN_SCREENSHOT_PRAKTIKUM13.md`. Screenshot lama di folder `screenshoot` merupakan bukti Praktikum 10; jangan menggunakannya sebagai bukti pengujian Praktikum 13.

Screenshot hasil aplikasi harus diambil setelah project dijalankan di XAMPP pada komputer praktikan. Jangan mengisi hasil pengujian, skor Lighthouse, waktu responden, atau status PASS/FAIL berdasarkan perkiraan.

## 9. Catatan pengujian
- Gunakan minimal 10 test case yang sesuai dengan fitur yang benar-benar tersedia.
- Untuk fitur AJAX, uji AJ-01 sampai AJ-08 yang dijelaskan dalam panduan praktikum.
- Periksa tab Console dan Network pada Developer Tools.
- Audit minimal dua halaman dan catat angka aktual dari Network/Lighthouse.
- Evaluasi usability dengan minimal tiga responden dan lima skenario tugas.
- Jangan mencantumkan password, token sesi, atau data pribadi responden di screenshot/laporan.

Panduan lebih rinci tersedia pada `dokumentasi/PANDUAN_PRAKTIKUM_13.md`.
