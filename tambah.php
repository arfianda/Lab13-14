<?php
include_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama'] ?? '');
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori'] ?? '');
    $harga_jual = (int)($_POST['harga_jual'] ?? 0);
    $harga_beli = (int)($_POST['harga_beli'] ?? 0);
    $stok = (int)($_POST['stok'] ?? 0);

    $gambarName = '';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $tmp = $_FILES['gambar']['tmp_name'];
        $orig = basename($_FILES['gambar']['name']);
        $ext = pathinfo($orig, PATHINFO_EXTENSION);
        $safe = time() . '_' . bin2hex(random_bytes(4)) . ($ext ? '.' . $ext : '');
        $targetDir = __DIR__ . '/img/';
        if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
        if (move_uploaded_file($tmp, $targetDir . $safe)) {
            $gambarName = $safe;
        }
    }

    // Periksa apakah kolom 'gambar' ada di tabel
    $hasGambar = false;
    $colCheck = mysqli_query($conn, "SHOW COLUMNS FROM data_barang LIKE 'gambar'");
    if ($colCheck && mysqli_num_rows($colCheck) > 0) $hasGambar = true;

    if ($hasGambar) {
        $sql = "INSERT INTO data_barang (nama, kategori, harga_jual, harga_beli, stok, gambar) VALUES ('{$nama}', '{$kategori}', {$harga_jual}, {$harga_beli}, {$stok}, '" . mysqli_real_escape_string($conn, $gambarName) . "')";
    } else {
        $sql = "INSERT INTO data_barang (nama, kategori, harga_jual, harga_beli, stok) VALUES ('{$nama}', '{$kategori}', {$harga_jual}, {$harga_beli}, {$stok})";
    }

    mysqli_query($conn, $sql);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Tambah Barang</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h2>Tambah Barang</h2>
        <form action="" method="post" enctype="multipart/form-data">
            <label>Nama:<br><input type="text" name="nama" required></label><br>
            <label>Kategori:<br><input type="text" name="kategori"></label><br>
            <label>Harga Jual:<br><input type="number" name="harga_jual" value="0"></label><br>
            <label>Harga Beli:<br><input type="number" name="harga_beli" value="0"></label><br>
            <label>Stok:<br><input type="number" name="stok" value="0"></label><br>
            <label>Gambar:<br><input type="file" name="gambar" accept="image/*"></label><br><br>
            <button type="submit">Simpan</button>
            <a href="index.php">Batal</a>
        </form>
    </div>
</body>

</html>