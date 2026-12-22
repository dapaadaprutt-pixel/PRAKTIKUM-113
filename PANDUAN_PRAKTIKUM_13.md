# Panduan Praktikum 13 — Lab10Web

Project ini merupakan kelanjutan Lab10Web Praktikum 10. Fitur daftar artikel kini memakai database MySQL, Fetch API, pencarian dengan debounce, dan pagination sisi server.

## Menjalankan project
1. Ekstrak folder `Lab10Web` ke `C:\xampp\htdocs\Lab10Web`.
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka phpMyAdmin, import file `database/praktikum13.sql`.
4. Pastikan pengaturan database pada `config.php` sesuai instalasi lokal.
5. Buka `http://localhost/Lab10Web/index.php?page=artikel`.
6. Uji pencarian, tombol Sebelumnya/Berikutnya, dan tambah artikel.

## Perubahan utama
- `api/artikel-list.php`: endpoint JSON, validasi halaman, COUNT, LIMIT/OFFSET, prepared statement, dan penanganan error.
- `assets/js/artikel-list.js`: Fetch API, debounce 350 ms, render DOM menggunakan `textContent`, serta navigasi pagination.
- `module/artikel/index.php`: antarmuka pencarian dan daftar artikel.
- `module/artikel/tambah.php`: penyimpanan artikel menggunakan prepared statement.

## Test case fitur AJAX
| ID | Skenario | Hasil yang diharapkan | Hasil aktual/status |
|---|---|---|---|
| AJ-01 | Buka halaman daftar | Maksimal 5 data tampil | Isi setelah diuji |
| AJ-02 | Klik Berikutnya | Data halaman berikutnya tampil tanpa reload penuh | Isi setelah diuji |
| AJ-03 | Klik Sebelumnya | Kembali ke halaman sebelumnya | Isi setelah diuji |
| AJ-04 | Cari kata yang cocok | Hanya data yang cocok tampil | Isi setelah diuji |
| AJ-05 | Cari kata acak | Pesan data tidak ditemukan tampil | Isi setelah diuji |
| AJ-06 | Cari saat berada di halaman akhir | Hasil pencarian kembali ke halaman 1 | Isi setelah diuji |
| AJ-07 | Kosongkan pencarian | Seluruh data tampil kembali | Isi setelah diuji |
| AJ-08 | Hentikan server lalu request | Pesan gagal tampil, aplikasi tidak crash | Isi setelah diuji |

## Checklist Praktikum 13
- [ ] Lengkapi minimal 10 test case fungsional pada aplikasi aktual.
- [ ] Jalankan setiap test case dan isi hasil aktual PASS/FAIL dengan bukti screenshot.
- [ ] Catat minimal dua temuan nyata/risiko yang dapat dibuktikan.
- [ ] Lakukan satu perbaikan tambahan yang aman, lalu lakukan regression test.
- [ ] Audit dua halaman melalui DevTools Network/Lighthouse dan catat angka sebenarnya.
- [ ] Minta minimal tiga responden menjalankan lima skenario usability; catat waktu dan komentar.
- [ ] Isi kuesioner enam pernyataan skala 1–5.
- [ ] Susun kesimpulan berdasarkan data hasil pengujian.

**Penting:** hasil test, skor Lighthouse, waktu responden, dan screenshot harus diambil dari pengujian nyata pada komputer pengguna. Template ini sengaja tidak mengarang hasil PASS/FAIL atau angka pengukuran.

## Pemeriksaan debugging
- Console: periksa error JavaScript.
- Network: periksa request `api/artikel-list.php`, query `q` dan `page`, status HTTP, response JSON, serta durasi.
- PHP: periksa log PHP/Apache. Detail error tidak ditampilkan ke pengguna.

## Catatan penyesuaian
Contoh API menggunakan MySQLi dan database `latihan_oop`. Tabel `artikel` dibuat oleh SQL yang disediakan. Fitur autentikasi/role dan integrasi API eksternal tidak terdapat pada arsip Lab10Web yang diterima, sehingga jangan menyatakan pengujian fitur tersebut PASS sebelum fitur memang tersedia dan diuji.
