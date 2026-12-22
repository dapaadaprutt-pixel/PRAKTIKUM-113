<?php
require_once __DIR__ . '/class/Database.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($nama === "" || $email === "") {
        echo "Nama dan email wajib diisi.";
        exit;
    }

    try {
        $db = new Database();

        if ($db->insertUser($nama, $email)) {
            echo "<h2>Data berhasil disimpan!</h2>";
            echo "Nama: " . htmlspecialchars($nama, ENT_QUOTES, "UTF-8") . "<br>";
            echo "Email: " . htmlspecialchars($email, ENT_QUOTES, "UTF-8");
        } else {
            echo "Data gagal disimpan.";
        }

        $db->close();
    } catch (Throwable $e) {
        echo "Data gagal disimpan. Pastikan email belum pernah digunakan.";
    }
} else {
    echo "Silakan isi form terlebih dahulu.";
}
?>

<br><br>
<a href="form_database.php">Kembali ke Form</a>