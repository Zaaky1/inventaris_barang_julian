<?php include 'includes/db.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Kategori Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f7f8fa;
            font-family: "Poppins", sans-serif;
        }

        /* NAVBAR */
        .navbar {
            background: linear-gradient(90deg, #e60012, #f7c600, #005baa);
            box-shadow: 0 3px 8px rgba(0,0,0,0.15);
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.4rem;
            color: white !important;
        }

        /* CARD */
        .card {
            border-radius: 16px;
            border: none;
            box-shadow: 0 6px 12px rgba(0,0,0,0.08);
        }

        /* TABLE */
        table thead {
            background-color: #005baa;
            color: white;
        }
        tbody tr:hover {
            background-color: #e6f0ff;
        }

        /* BUTTONS */
        .btn-alfamart {
            background: #005baa;
            color: white;
            font-weight: 600;
            border-radius: 10px;
        }
        .btn-alfamart:hover {
            background: #003e7a;
        }

        .btn-kuning {
            background: #f7c600;
            color: black;
            font-weight: 600;
            border-radius: 10px;
        }

        .btn-merah {
            background: #e60012;
            color: white;
            font-weight: 600;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="index.php">🏪 Inventaris Barang</a>
    </div>
</nav>

<div class="container my-5">
    <div class="card p-4">

        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
            <h4 class="fw-bold mb-2">🗂️ Manajemen Kategori Barang</h4>
            <a href="index.php" class="btn btn-merah">← Kembali ke Barang</a>
        </div>

        <!-- FORM TAMBAH -->
        <form method="POST" class="row g-3 mb-4">
            <div class="col-md-6">
                <input type="text" name="nama_kategori" class="form-control" 
                       placeholder="Nama kategori..." required>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" name="tambah" class="btn btn-alfamart">+ Tambah</button>
            </div>
        </form>

        <?php
        // Tambah kategori
        if (isset($_POST['tambah'])) {
            $nama = mysqli_real_escape_string($conn, $_POST['nama_kategori']);
            mysqli_query($conn, "INSERT INTO categories (nama_kategori) VALUES ('$nama')");
            echo "<script>window.location='kategori.php';</script>";
        }

        // Hapus kategori
        if (isset($_GET['hapus'])) {
            $id = intval($_GET['hapus']);
            mysqli_query($conn, "DELETE FROM categories WHERE id=$id");
            echo "<script>window.location='kategori.php';</script>";
        }
        ?>

        <!-- TABLE -->
        <table class="table table-hover align-middle text-center">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $res = mysqli_query($conn, "SELECT * FROM categories ORDER BY id DESC");
                if (mysqli_num_rows($res) > 0) {
                    while ($row = mysqli_fetch_assoc($res)) {
                        echo "
                        <tr>
                            <td>{$row['id']}</td>
                            <td>{$row['nama_kategori']}</td>
                            <td>
                                <a href='kategori.php?hapus={$row['id']}'
                                   class='btn btn-danger btn-sm'
                                   onclick='return confirm(\"Hapus kategori ini?\")'>
                                   Hapus
                                </a>
                            </td>
                        </tr>
                        ";
                    }
                } else {
                    echo "<tr><td colspan='3' class='text-muted py-3'>Belum ada kategori.</td></tr>";
                }
                ?>
            </tbody>
        </table>

    </div>
</div>

</body>
</html>
