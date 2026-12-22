# Panduan Screenshot Bukti Praktikum 13

Simpan screenshot Praktikum 13 di folder ini. Gunakan nama file berikut agar urut dan mudah dimasukkan ke laporan. Screenshot yang sudah ada dengan nama lain merupakan dokumentasi Praktikum 10.

## Urutan screenshot yang perlu diambil

| No. | Nama file | Tampilan yang harus terlihat |
|---:|---|---|
| 01 | `01-xampp-apache-mysql.png` | XAMPP Control Panel dengan Apache dan MySQL berstatus berjalan. |
| 02 | `02-phpmyadmin-database.png` | phpMyAdmin menampilkan database `latihan_oop` dan tabel `artikel`. |
| 03 | `03-halaman-beranda.png` | Halaman beranda Lab10Web pada browser. |
| 04 | `04-daftar-artikel-halaman-1.png` | Daftar artikel halaman pertama dan navigasi pagination. |
| 05 | `05-daftar-artikel-halaman-2.png` | Daftar artikel setelah tombol Berikutnya ditekan. |
| 06 | `06-pencarian-cocok.png` | Hasil pencarian dengan kata kunci yang tersedia. |
| 07 | `07-pencarian-tidak-ditemukan.png` | Pesan ketika kata kunci tidak memiliki hasil. |
| 08 | `08-network-fetch-json.png` | DevTools > Network, request `artikel-list.php`, status, dan response JSON. |
| 09 | `09-form-tambah-artikel.png` | Form tambah artikel sebelum disimpan. |
| 10 | `10-artikel-berhasil-ditambah.png` | Artikel baru tampil pada daftar setelah disimpan. |
| 11 | `11-console.png` | DevTools > Console setelah alur pengujian; pastikan tidak ada error yang disembunyikan. |
| 12 | `12-lighthouse-halaman-1.png` | Hasil audit Lighthouse halaman pertama beserta kategori yang diuji. |
| 13 | `13-lighthouse-halaman-2.png` | Hasil audit Lighthouse halaman kedua beserta kategori yang diuji. |

## Cara mengambil screenshot
1. Jalankan Apache dan MySQL di XAMPP.
2. Buka halaman sesuai daftar di atas.
3. Atur browser agar URL dan bagian penting halaman terlihat.
4. Tekan `Win + Shift + S` untuk mengambil screenshot di Windows.
5. Simpan dengan nama file yang sesuai pada tabel.
6. Untuk Network, buka Developer Tools dengan `F12`, pilih tab Network, lalu ulangi aksi pencarian atau pagination.
7. Untuk Lighthouse, jalankan audit pada kondisi yang sama untuk kedua halaman dan simpan hasil sebenarnya.

## Catatan kejujuran bukti
File screenshot lama yang ada di folder ini berasal dari Praktikum 10. File tersebut dapat dipakai sebagai bukti pengerjaan sebelumnya, tetapi bukan sebagai bukti hasil Praktikum 13. Screenshot Praktikum 13 harus diambil dari aplikasi yang benar-benar dijalankan. Jangan membuat atau mengubah screenshot seolah-olah pengujian sudah dilakukan.
