CREATE DATABASE IF NOT EXISTS latihan_oop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE latihan_oop;

CREATE TABLE IF NOT EXISTS artikel (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(200) NOT NULL,
  isi TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO artikel (judul, isi)
SELECT * FROM (
  SELECT 'Belajar PHP OOP' AS judul, 'Mempelajari konsep Object Oriented Programming.' AS isi UNION ALL
  SELECT 'Framework Modular', 'Membangun aplikasi dengan struktur modular.' UNION ALL
  SELECT 'Database MySQL', 'Menghubungkan aplikasi PHP dengan database.' UNION ALL
  SELECT 'Testing Aplikasi Web', 'Memeriksa fungsi aplikasi berdasarkan test case.' UNION ALL
  SELECT 'Debugging PHP', 'Menelusuri kesalahan melalui log dan pesan error.' UNION ALL
  SELECT 'Evaluasi Performa', 'Mengamati waktu respons dan ukuran resource.' UNION ALL
  SELECT 'Usability', 'Menilai kemudahan pengguna menyelesaikan tugas.' UNION ALL
  SELECT 'Fetch API', 'Mengambil data dari server tanpa reload penuh.' UNION ALL
  SELECT 'Pagination', 'Membagi data ke beberapa halaman.' UNION ALL
  SELECT 'Keamanan Input', 'Memvalidasi input dan menggunakan prepared statement.' UNION ALL
  SELECT 'JavaScript Dasar', 'Mengatur interaksi pada halaman web.' UNION ALL
  SELECT 'HTML Semantik', 'Menggunakan elemen HTML sesuai maknanya.'
) AS seed
WHERE NOT EXISTS (SELECT 1 FROM artikel);
