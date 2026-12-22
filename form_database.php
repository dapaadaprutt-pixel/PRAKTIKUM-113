<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Simpan Data</title>
</head>
<body>

    <h2>Form Tambah Pengguna</h2>

    <form action="simpan_user.php" method="POST">
        <label>Nama:</label><br>
        <input type="text" name="nama" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <button type="submit">Simpan Data</button>
    </form>

</body>
</html>