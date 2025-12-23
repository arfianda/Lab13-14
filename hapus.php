<?php
include_once 'koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

// Periksa apakah kolom 'gambar' ada
$hasGambar = false;
$colCheck = mysqli_query($conn, "SHOW COLUMNS FROM data_barang LIKE 'gambar'");
if ($colCheck && mysqli_num_rows($colCheck) > 0) $hasGambar = true;

if ($hasGambar) {
    $res = mysqli_query($conn, "SELECT gambar FROM data_barang WHERE id_barang = {$id}");
    $row = mysqli_fetch_assoc($res);
    if ($row) {
        $gambar = $row['gambar'];
        if (!empty($gambar) && file_exists(__DIR__ . '/img/' . $gambar)) {
            @unlink(__DIR__ . '/img/' . $gambar);
        }
        mysqli_query($conn, "DELETE FROM data_barang WHERE id_barang = {$id}");
    }
} else {
    // langsung hapus jika tidak ada kolom gambar
    mysqli_query($conn, "DELETE FROM data_barang WHERE id_barang = {$id}");
}

header('Location: index.php');
exit;
