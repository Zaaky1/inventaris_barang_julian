<?php
header("Content-Type: application/json");
include '../includes/db.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // ambil semua data
        $query = "SELECT i.*, c.nama_kategori 
                  FROM items i 
                  LEFT JOIN categories c ON i.kategori_id = c.id";
        $result = mysqli_query($conn, $query);
        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        echo json_encode(["status" => "success", "data" => $data]);
        break;

    case 'POST':
        // tambah data
        $nama = $_POST['nama_barang'];
        $kategori = $_POST['kategori_id'];
        $stok = $_POST['stok'];
        $harga = $_POST['harga'];
        $tanggal = $_POST['tanggal_masuk'];

        $query = "INSERT INTO items (nama_barang, kategori_id, stok, harga, tanggal_masuk)
                  VALUES ('$nama', '$kategori', '$stok', '$harga', '$tanggal')";
        if (mysqli_query($conn, $query)) {
            echo json_encode(["status" => "success", "message" => "Barang berhasil ditambahkan"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Gagal menambahkan barang"]);
        }
        break;

    case 'DELETE':
        parse_str(file_get_contents("php://input"), $data);
        $id = $data['id'];
        $delete = mysqli_query($conn, "DELETE FROM items WHERE id = $id");
        if ($delete) {
            echo json_encode(["status" => "success", "message" => "Barang dihapus"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Gagal menghapus"]);
        }
        break;
}
?>
