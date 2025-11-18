<?php include 'includes/db.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris Gudang Alfamart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* BACKGROUND */
        body {
            background-color: #f7f8fa;
            font-family: "Poppins", sans-serif;
        }

        /* NAVBAR ALFAMART */
        .navbar {
            background: linear-gradient(90deg, #e60012, #f7c600, #005baa);
            box-shadow: 0 3px 8px rgba(0,0,0,0.15);
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.4rem;
            color: white !important;
            letter-spacing: 0.5px;
        }

        /* CARD STYLE */
        .card {
            background: white;
            border-radius: 16px;
            border: none;
            box-shadow: 0 6px 12px rgba(0,0,0,0.08);
        }

        /* TABLE STYLE */
        table thead {
            background-color: #005baa;
            color: white;
        }
        table tbody tr:hover {
            background-color: #e6f0ff;
            transition: 0.25s;
        }

        /* BUTTON STYLE */
        .btn-alfamart {
            background: #005baa;
            color: white;
            font-weight: 600;
            border-radius: 10px;
        }
        .btn-alfamart:hover {
            background: #003e7a;
        }

        .btn-kat {
            background: #f7c600;
            color: black;
            font-weight: 600;
            border-radius: 10px;
        }

        .btn-export {
            background: #e60012;
            color: white;
            font-weight: 600;
            border-radius: 10px;
        }

        /* BADGE */
        .badge-kategori {
            background-color: #005baa;
            border-radius: 12px;
            padding: 6px 10px;
            color: white;
        }

        /* CHART CARD */
        .chart-card {
            border-radius: 16px;
            background: white;
            padding: 25px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.08);
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="#">🏪 Inventaris Barang</a>
    </div>
</nav>

<div class="container my-5">
    <div class="card p-4">

        <!-- HEADER -->
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <h4 class="fw-bold mb-0">📦 Data Inventaris Barang</h4>

            <div class="d-flex gap-2">
                <a href="tambah.php" class="btn btn-alfamart">+ Tambah Barang</a>
                <a href="kategori.php" class="btn btn-kat"> Kategori</a>
                <a href="export.php" target="_blank" class="btn btn-export"> Export</a>
            </div>
        </div>

        <!-- FILTER -->
        <form method="GET" class="row g-3 mb-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" 
                       placeholder="Cari nama barang..."
                       value="<?= $_GET['search'] ?? '' ?>">
            </div>

            <div class="col-md-3">
                <select name="kategori" class="form-select">
                    <option value="">-- Semua Kategori --</option>
                    <?php
                    $cat = mysqli_query($conn, "SELECT * FROM categories ORDER BY nama_kategori ASC");
                    while ($c = mysqli_fetch_assoc($cat)) {
                        $sel = (isset($_GET['kategori']) && $_GET['kategori'] == $c['id']) ? 'selected' : '';
                        echo "<option value='{$c['id']}' $sel>{$c['nama_kategori']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="col-md-2 d-grid">
                <button class="btn btn-success">Filter</button>
            </div>

            <div class="col-md-2 d-grid">
                <a href="index.php" class="btn btn-secondary">Reset</a>
            </div>
        </form>

        <!-- TABEL -->
        <div class="table-responsive">
            <table class="table table-hover align-middle text-center">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Harga</th>
                        <th>Tanggal Masuk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                // FILTER
                $where = [];
                if (!empty($_GET['search'])) {
                    $search = mysqli_real_escape_string($conn, $_GET['search']);
                    $where[] = "i.nama_barang LIKE '%$search%'";
                }
                if (!empty($_GET['kategori'])) {
                    $kategori = intval($_GET['kategori']);
                    $where[] = "i.kategori_id = $kategori";
                }

                // PAGINATION
                $limit = 10;
                $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                $offset = ($page - 1) * $limit;

                // COUNT DATA
                $countSQL = "SELECT COUNT(*) AS total FROM items i";
                if ($where) {
                    $countSQL .= " WHERE " . implode(" AND ", $where);
                }
                $total = mysqli_fetch_assoc(mysqli_query($conn, $countSQL))['total'];
                $totalPages = ceil($total / $limit);

                // AMBIL DATA
                $sql = "SELECT i.*, c.nama_kategori FROM items i
                        LEFT JOIN categories c ON i.kategori_id = c.id";
                if ($where) {
                    $sql .= " WHERE " . implode(" AND ", $where);
                }
                $sql .= " ORDER BY i.id DESC LIMIT $limit OFFSET $offset";

                $result = mysqli_query($conn, $sql);

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "
                        <tr>
                            <td>{$row['id']}</td>
                            <td class='text-start'>{$row['nama_barang']}</td>
                            <td><span class='badge-kategori'>{$row['nama_kategori']}</span></td>
                            <td><strong>{$row['stok']}</strong></td>
                            <td>Rp " . number_format($row['harga'],0,',','.') . "</td>
                            <td>{$row['tanggal_masuk']}</td>
                            <td>
                                <a href='edit.php?id={$row['id']}' class='btn btn-warning btn-sm'>Edit</a>
                                <a onclick='return confirm(\"Hapus?\")'
                                   href='delete.php?id={$row['id']}'
                                   class='btn btn-danger btn-sm'>Hapus</a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='7' class='text-muted py-4'>Tidak ada data.</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        <?php if ($totalPages > 1): ?>
        <nav>
            <ul class="pagination justify-content-center mt-3">
                <?php
                for ($i=1; $i<=$totalPages; $i++) {
                    $active = ($i == $page) ? 'active' : '';
                    $q = $_GET;
                    $q['page'] = $i;
                    echo "
                    <li class='page-item $active'>
                        <a class='page-link' href='?".http_build_query($q)."'>$i</a>
                    </li>";
                }
                ?>
            </ul>
        </nav>
        <?php endif; ?>

    </div>
</div>

<!-- DIAGRAM ALFAMART -->
<?php
$chartQuery = mysqli_query($conn, "
    SELECT c.nama_kategori, COUNT(i.id) AS total_barang
    FROM categories c
    LEFT JOIN items i ON i.kategori_id = c.id
    GROUP BY c.id
");
$chartLabels = [];
$chartValues = [];

while ($r = mysqli_fetch_assoc($chartQuery)) {
    $chartLabels[] = $r['nama_kategori'];
    $chartValues[] = $r['total_barang'];
}
?>

<div class="container my-5">
    <div class="chart-card">
        <h4 class="fw-bold mb-3">📊 Diagram Barang per Kategori</h4>
        <canvas id="chartKategori"></canvas>
    </div>
</div>

<!-- FOOTER -->
<footer class="text-center text-muted py-3">
    <small>© <?= date('Y'); ?> Inventaris Barang</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
var ctx = document.getElementById('chartKategori').getContext('2d');

// WARNA ALFAMART
var warna = [
    "#e60012", // merah
    "#f7c600", // kuning
    "#005baa", // biru
    "#0097d8", // biru muda
    "#ff5c5c", // merah soft
];

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($chartLabels) ?>,
        datasets: [{
            label: 'Jumlah Barang',
            data: <?= json_encode($chartValues) ?>,
            backgroundColor: warna,
            borderColor: "#333",
            borderWidth: 2,
            borderRadius: 12
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>

</body>
</html>
