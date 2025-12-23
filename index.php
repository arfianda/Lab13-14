<?php
include_once 'koneksi.php';

// --- LOGIKA PENCARIAN (Praktikum 14) --- [cite: 16, 41-48]
$q = "";
$sql_where = "";
if (isset($_GET['submit']) && !empty($_GET['q'])) {
    $q = $_GET['q'];
    $sql_where = " WHERE nama LIKE '{$q}%'";
}

// --- LOGIKA PAGINATION (Praktikum 13) --- [cite: 77-86, 96-126]
$sql_count = "SELECT COUNT(*) FROM data_barang" . $sql_where;
$result_count = mysqli_query($conn, $sql_count);
$r_data = mysqli_fetch_row($result_count);
$count = $r_data[0];

$per_page = 2; // Menampilkan 2 data per halaman [cite: 111]
$num_page = ceil($count / $per_page);
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $per_page;

// --- QUERY UTAMA --- [cite: 54-55, 126-127]
$sql = "SELECT * FROM data_barang" . $sql_where . " LIMIT {$offset}, {$per_page}";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Barang - Pastel Theme</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">
        <header>
            <h1>CRUD Barang (OOP & Modular)</h1>
        </header>

        <nav>
            <a href="index.php">Data Barang</a>
            <a href="tambah.php">Tambah Barang</a>
        </nav>

        <div class="content">
            <h2>Daftar Persediaan</h2>

            <div class="top-actions">
                <form action="" method="get">
                    <label for="q">Cari data: </label>
                    <input type="text" id="q" name="q" value="<?php echo $q; ?>">
                    <input type="submit" name="submit" value="Cari">
                </form>

                <a href="tambah.php" class="btn-tambah">+ Tambah Barang</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Harga Jual</th>
                        <th>Harga Beli</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && mysqli_num_rows($result) > 0): ?>
                        <?php while ($row = mysqli_fetch_array($result)): ?>
                            <tr>
                                <?php
                                $g = isset($row['gambar']) ? $row['gambar'] : '';
                                $imgSrc = '';
                                if ($g !== '' && file_exists(__DIR__ . '/img/' . $g)) {
                                    $imgSrc = 'img/' . htmlspecialchars($g);
                                } else {
                                    $imgSrc = 'data:image/svg+xml;utf8,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="64" height="40" viewBox="0 0 64 40"><rect width="64" height="40" fill="%23eaf7ea"/><text x="32" y="22" font-size="10" text-anchor="middle" fill="%232f9f45" font-family="Arial, sans-serif">no image</text></svg>');
                                }
                                ?>
                                <td><img src="<?php echo $imgSrc; ?>" width="50" style="border-radius: 5px;" alt="Gambar"></td>
                                <td><?php echo $row['nama']; ?></td>
                                <td><?php echo $row['kategori']; ?></td>
                                <td>Rp <?php echo number_format($row['harga_jual'], 0, ',', '.'); ?></td>
                                <td>Rp <?php echo number_format($row['harga_beli'], 0, ',', '.'); ?></td>
                                <td><?php echo $row['stok']; ?></td>
                                <td>
                                    <a href="edit.php?id=<?php echo $row['id_barang']; ?>" class="btn-edit">Edit</a>
                                    <a href="hapus.php?id=<?php echo $row['id_barang']; ?>" class="btn-hapus" onclick="return confirm('Hapus data?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7">Data tidak ditemukan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <ul class="pagination">
                <?php if ($page > 1): ?>
                    <li><a href="?page=<?php echo $page - 1; ?>&q=<?php echo $q; ?>&submit=Cari">&laquo; Prev</a></li>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $num_page; $i++): ?>
                    <?php
                    $link = "?page={$i}";
                    if (!empty($q)) $link .= "&q={$q}&submit=Cari";
                    $class = ($page == $i ? 'active' : '');
                    ?>
                    <li><a class="<?php echo $class; ?>" href="<?php echo $link; ?>"><?php echo $i; ?></a></li>
                <?php endfor; ?>

                <?php if ($page < $num_page): ?>
                    <li><a href="?page=<?php echo $page + 1; ?>&q=<?php echo $q; ?>&submit=Cari">Next &raquo;</a></li>
                <?php endif; ?>
            </ul>
        </div>

        <footer>
            &copy; 2024 - Informatika, Universitas Pelita Bangsa
        </footer>
    </div>

</body>

</html>