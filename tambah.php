<?php
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    if ($judul === '' || $isi === '') {
        $pesan = 'Judul dan isi artikel wajib diisi.';
    } else {
        try {
            require_once __DIR__ . '/../../config.php';
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            $conn = new mysqli($config['host'], $config['username'], $config['password'], $config['db_name']);
            $conn->set_charset('utf8mb4');
            $stmt = $conn->prepare('INSERT INTO artikel (judul, isi) VALUES (?, ?)');
            $stmt->bind_param('ss', $judul, $isi);
            $stmt->execute();
            $stmt->close();
            $conn->close();
            header('Location: index.php?page=artikel&saved=1');
            exit;
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = 'Artikel gagal disimpan. Periksa koneksi database.';
        }
    }
}
?>
<h2>Tambah Artikel</h2>
<?php if ($pesan !== ''): ?><p role="alert"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
<form method="POST" action="index.php?page=tambah">
    <label for="judul">Judul Artikel:</label><br>
    <input id="judul" type="text" name="judul" maxlength="200" required><br><br>
    <label for="isi">Isi Artikel:</label><br>
    <textarea id="isi" name="isi" rows="5" cols="40" required></textarea><br><br>
    <button type="submit">Simpan Artikel</button>
</form>
