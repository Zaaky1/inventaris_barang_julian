<?php
include 'includes/db.php';

// ✅ Pastikan ada parameter ID
if (!isset($_GET['id'])) {
    echo "<script>alert('ID barang tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

$id = intval($_GET['id']);

// ✅ Cek apakah data dengan ID tersebut ada
$cek = mysqli_query($conn, "SELECT * FROM items WHERE id = $id");
if (mysqli_num_rows($cek) == 0) {
    echo "<script>alert('Data barang tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

// ✅ Hapus data dari database
$query = "DELETE FROM items WHERE id = $id";
if (mysqli_query($conn, $query)) {
    echo "<script>alert('Barang berhasil dihapus!'); window.location='index.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data!'); window.location='index.php';</script>";
}
?>
