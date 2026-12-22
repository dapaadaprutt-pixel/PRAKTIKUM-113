
<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    echo "<h2>Data Form Berhasil Diterima</h2>";

    echo "Nama: " . htmlspecialchars($_POST["nama"] ?? "", ENT_QUOTES, "UTF-8") . "<br>";
    echo "Email: " . htmlspecialchars($_POST["email"] ?? "", ENT_QUOTES, "UTF-8") . "<br>";
    echo "Tanggal Lahir: " . htmlspecialchars($_POST["tanggal_lahir"] ?? "", ENT_QUOTES, "UTF-8") . "<br>";
    echo "Jenis Kelamin: " . htmlspecialchars($_POST["jenis_kelamin"] ?? "", ENT_QUOTES, "UTF-8") . "<br>";
    echo "Agama: " . htmlspecialchars($_POST["agama"] ?? "", ENT_QUOTES, "UTF-8") . "<br>";

    echo "Hobi: ";
    $hobi = $_POST["hobi"] ?? [];

    foreach ($hobi as $item) {
        echo htmlspecialchars($item, ENT_QUOTES, "UTF-8") . " ";
    }

    echo "<br>";

    echo "Alamat: " . nl2br(htmlspecialchars($_POST["alamat"] ?? "", ENT_QUOTES, "UTF-8"));
} else {
    echo "Data tidak dikirim.";
}
?>
<br><br>
<a href="form_input.php">Kembali ke Form</a>
