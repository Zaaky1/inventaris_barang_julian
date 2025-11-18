<?php include 'includes/db.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f7f8fa;
            font-family: "Poppins", sans-serif;
        }

        .navbar {
            background: linear-gradient(90deg, #e60012, #f7c600, #005baa);
            box-shadow: 0 3px 8px rgba(0,0,0,0.15);
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.4rem;
            color: white !important;
        }

        .card {
            background: white;
            border-radius: 16px;
            border: none;
            box-shadow: 0 6px 12px rgba(0,0,0,0.08);
        }

        .btn-alfamart {
            background: #005baa;
            color: white;
            font-weight: 600;
            border-radius: 10px;
        }
        .btn-alfamart:hover {
            background: #003e7a;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="index.php">🏪 Inventaris Barang</a>
    </div>
</nav>

<div class="container mt-5">
    <div class="card p-4">

        <h4 class="fw-bold mb-3">➕ Tambah Barang Baru</h4>
        <hr>

        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label">Nama Barang</label>
                <input type="text" name="nama_barang" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="kategori_id" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php
                    $result = mysqli_query($conn, "SELECT * FROM categories ORDER BY nama_kategori ASC");
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<option value='{$row['id']}'>{$row['nama_kategori']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" class="form-control" min="0" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="number" name="harga" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Masuk</label>
                <input type="date" name="tanggal_masuk" class="form-control" required>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" name="simpan" class="btn btn-alfamart">Simpan</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            </div>
        </form>

    </div>
</div>

<?php
// =========================
// PROSES SIMPAN BARANG
// =========================

if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $kategori = $_POST['kategori_id'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];
    $tanggal = $_POST['tanggal_masuk'];

    // Cegah stok minus
    if ($stok < 0) {
        echo "<script>alert('Stok tidak boleh minus!'); history.back();</script>";
        exit;
    }

    if (empty($kategori)) {
        echo "<script>alert('Silakan pilih kategori terlebih dahulu!');</script>";
    } else {
        $query = "INSERT INTO items (nama_barang, kategori_id, stok, harga, tanggal_masuk)
                  VALUES ('$nama', '$kategori', '$stok', '$harga', '$tanggal')";

        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Barang berhasil ditambahkan'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Gagal menambahkan barang');</script>";
        }
    }
}
?>

</body>
</html>
