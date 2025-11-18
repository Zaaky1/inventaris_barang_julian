<?php
include __DIR__ . '/includes/db.php';

// 🔹 Ambil parameter
$type = isset($_GET['type']) ? strtolower($_GET['type']) : '';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$kategori = isset($_GET['kategori']) ? intval($_GET['kategori']) : 0;

// 🔹 Filter SQL
$where = [];
if ($search !== '') $where[] = "i.nama_barang LIKE '%" . mysqli_real_escape_string($conn, $search) . "%'";
if ($kategori > 0) $where[] = "i.kategori_id = $kategori";
$whereSQL = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

// 🔹 Query
$query = "
SELECT i.*, c.nama_kategori 
FROM items i 
LEFT JOIN categories c ON i.kategori_id = c.id 
$whereSQL
ORDER BY i.id DESC
";
$result = mysqli_query($conn, $query);

// 🔹 Build HTML tabel
$html = '
<h3 style="text-align:center; color:#005baa; margin-bottom:20px; font-family:Poppins;">
📦 Laporan Inventaris Barang
</h3>

<table border="1" cellspacing="0" cellpadding="6" width="100%" 
style="border-collapse:collapse; font-family:Poppins; font-size:13px; background:white;">
<thead style="background-color:#005baa; color:white;">
<tr>
<th>ID</th>
<th>Nama Barang</th>
<th>Kategori</th>
<th>Stok</th>
<th>Harga</th>
<th>Tanggal Masuk</th>
</tr>
</thead>
<tbody>';

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $html .= "<tr>
            <td>{$row['id']}</td>
            <td>{$row['nama_barang']}</td>
            <td>{$row['nama_kategori']}</td>
            <td>{$row['stok']}</td>
            <td>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>
            <td>{$row['tanggal_masuk']}</td>
        </tr>";
    }
} else {
    $html .= "<tr><td colspan='6' style='text-align:center;'>Tidak ada data</td></tr>";
}

$html .= "</tbody></table>";
$html .= "<p style='text-align:right; margin-top:10px; font-family:Poppins;'>
Dicetak pada: " . date("d M Y, H:i") . "</p>";

// 🔹 Export Excel
if ($type === 'excel') {
    $filename = "Laporan_Inventaris_" . date('Ymd_His') . ".xls";

    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=\"$filename\"");
    header("Pragma: no-cache");
    header("Expires: 0");

    echo "<html><head><meta charset='UTF-8'></head><body>";
    echo $html;
    echo "</body></html>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Cetak Laporan Inventaris</title>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

    body {
        font-family: Poppins, sans-serif;
        background: #f7f8fa;
        margin: 0;
        padding: 0;
    }

    /* NAVBAR */
    .navbar {
        background: linear-gradient(90deg, #e60012, #f7c600, #005baa);
        padding: 14px;
        color: white;
        font-weight: 700;
        font-size: 20px;
        text-align: center;
        letter-spacing: 0.5px;
    }

    .container {
        max-width: 900px;
        margin: 40px auto;
        background: white;
        padding: 25px;
        border-radius: 16px;
        box-shadow: 0 6px 12px rgba(0,0,0,0.08);
    }

    /* Buttons */
    .btn {
        padding: 8px 14px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        margin-right: 5px;
    }

    .btn-back { background:#6c757d; color:white; }
    .btn-export { background:#198754; color:white; }
    .btn-print { background:#005baa; color:white; }

    .top-actions {
        display: flex;
        justify-content: space-between;
        margin-bottom: 20px;
    }

    /* PRINT MODE */
    @media print {
        .no-print { display: none; }
        body { background: white; }
        .container { box-shadow: none; }
        .navbar { display:none; }
    }
</style>
</head>

<body>

<div class="navbar">📄 Cetak Laporan Inventaris</div>

<div class="container">

    <div class="no-print top-actions">
        <a href="index.php" class="btn btn-back">⬅ Kembali</a>

        <div>
            <a href="?type=excel<?= $search ? '&search='.urlencode($search) : '' ?>
               <?= $kategori ? '&kategori='.$kategori : '' ?>" 
               class="btn btn-export">📊 Export Excel</a>

            <button onclick="window.print()" class="btn btn-print">🖨 Cetak</button>
        </div>
    </div>

    <?= $html ?>

</div>

</body>
</html>
