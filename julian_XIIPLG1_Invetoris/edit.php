<?php 
include 'includes/db.php';

// Ambil ID
if (!isset($_GET['id'])) {
    echo "<script>alert('ID barang tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

$id = intval($_GET['id']);
$result = mysqli_query($conn, "SELECT * FROM items WHERE id = $id");
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

// Update data
if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $kategori = $_POST['kategori_id'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];
    $tanggal = $_POST['tanggal_masuk'];

    // ================================
    // VALIDASI: Stok tidak boleh minus
    // ================================
    if ($stok < 0) {
        echo "<script>alert('Stok tidak boleh minus!'); history.back();</script>";
        exit;
    }

    if (empty($kategori)) {
        echo "<script>alert('Silakan pilih kategori!');</script>";
    } else {
        $q = "UPDATE items SET 
                nama_barang='$nama',
                kategori_id='$kategori',
                stok='$stok',
                harga='$harga',
                tanggal_masuk='$tanggal'
              WHERE id=$id";

        if (mysqli_query($conn, $q)) {
            echo "<script>alert('Data berhasil diperbarui!'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Gagal memperbarui data!');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background-color: #f7f8fa; font-family: 'Poppins'; }

        .navbar {
            background: linear-gradient(90deg, #e60012, #f7c600, #005baa);
            box-shadow: 0 3px 8px rgba(0,0,0,0.15);
        }
        .navbar-brand { color: white !important; font-weight: 700; }

        .card {
            border-radius: 16px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.08);
        }

        .btn-alfamart {
            background: #005baa;
            color: white;
            font-weight: 600;
            border-radius: 10px;
        }
        .btn-alfamart:hover { background: #003e7a; }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand">🏪 Edit Barang</a>
    </div>
</nav>

<div class="container my-5">
    <div class="card p-4">

        <h4 class="fw-bold mb-3">✏️ Edit Data Barang</h4>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Nama Barang</label>
                <input type="text" name="nama_barang" class="form-control"
                       value="<?= $data['nama_barang']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="kategori_id" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php
                    $cats = mysqli_query($conn, "SELECT * FROM categories ORDER BY nama_kategori ASC");
                    while ($row = mysqli_fetch_assoc($cats)) {
                        $sel = ($row['id'] == $data['kategori_id']) ? 'selected' : '';
                        echo "<option value='{$row['id']}' $sel>{$row['nama_kategori']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" class="form-control"
                       min="0"
                       value="<?= $data['stok']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="number" name="harga" class="form-control"
                       value="<?= $data['harga']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Masuk</label>
                <input type="date" name="tanggal_masuk" class="form-control"
                       value="<?= $data['tanggal_masuk']; ?>" required>
            </div>

            <!-- TOMBOL -->
            <div class="d-flex gap-2 mt-3">
                <button type="submit" name="update" class="btn btn-alfamart px-4">
                    💾 Simpan Perubahan
                </button>

                <a href="index.php" class="btn btn-secondary px-4">
                    ← Kembali
                </a>
            </div>

        </form>
    </div>
</div>

</body>
</html>
