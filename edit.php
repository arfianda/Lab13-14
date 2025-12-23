<?php
include_once 'koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

// Ambil data existing
$res = mysqli_query($conn, "SELECT * FROM data_barang WHERE id_barang = {$id}");
$item = mysqli_fetch_assoc($res);
if (!$item) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama'] ?? '');
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori'] ?? '');
    $harga_jual = (int)($_POST['harga_jual'] ?? 0);
    $harga_beli = (int)($_POST['harga_beli'] ?? 0);
    $stok = (int)($_POST['stok'] ?? 0);

    $gambarName = isset($item['gambar']) ? $item['gambar'] : '';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $tmp = $_FILES['gambar']['tmp_name'];
        $orig = basename($_FILES['gambar']['name']);
        $ext = pathinfo($orig, PATHINFO_EXTENSION);
        $safe = time() . '_' . bin2hex(random_bytes(4)) . ($ext ? '.' . $ext : '');
        $targetDir = __DIR__ . '/img/';
        if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
        if (move_uploaded_file($tmp, $targetDir . $safe)) {
            // hapus file lama jika ada
            if (!empty($gambarName) && file_exists($targetDir . $gambarName)) {
                @unlink($targetDir . $gambarName);
            }
            $gambarName = $safe;
        }
    }
    // Periksa apakah kolom 'gambar' ada
    $hasGambar = false;
    $colCheck = mysqli_query($conn, "SHOW COLUMNS FROM data_barang LIKE 'gambar'");
    if ($colCheck && mysqli_num_rows($colCheck) > 0) $hasGambar = true;

    if ($hasGambar) {
        $sql = "UPDATE data_barang SET nama='" . $nama . "', kategori='" . $kategori . "', harga_jual={$harga_jual}, harga_beli={$harga_beli}, stok={$stok}, gambar='" . mysqli_real_escape_string($conn, $gambarName) . "' WHERE id_barang={$id}";
    } else {
        $sql = "UPDATE data_barang SET nama='" . $nama . "', kategori='" . $kategori . "', harga_jual={$harga_jual}, harga_beli={$harga_beli}, stok={$stok} WHERE id_barang={$id}";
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
    <title>Edit Barang</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h2>Edit Barang</h2>
        <form action="" method="post" enctype="multipart/form-data">
            <label>Nama:<br><input type="text" name="nama" value="<?php echo htmlspecialchars($item['nama']); ?>" required></label><br>
            <label>Kategori:<br><input type="text" name="kategori" value="<?php echo htmlspecialchars($item['kategori']); ?>"></label><br>
            <label>Harga Jual:<br><input type="number" name="harga_jual" value="<?php echo (int)$item['harga_jual']; ?>"></label><br>
            <label>Harga Beli:<br><input type="number" name="harga_beli" value="<?php echo (int)$item['harga_beli']; ?>"></label><br>
            <label>Stok:<br><input type="number" name="stok" value="<?php echo (int)$item['stok']; ?>"></label><br>
            <label>Ganti Gambar:<br><input type="file" name="gambar" accept="image/*"></label><br>
            <?php if (!empty($item['gambar']) && file_exists(__DIR__ . '/img/' . $item['gambar'])): ?>
                <img src="img/<?php echo htmlspecialchars($item['gambar']); ?>" width="80" style="border-radius:5px"><br>
            <?php endif; ?>
            <br>
            <button type="submit">Simpan Perubahan</button>
            <a href="index.php">Batal</a>
        </form>
    </div>
</body>

</html>