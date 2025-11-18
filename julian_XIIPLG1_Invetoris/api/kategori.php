<?php
header("Content-Type: application/json");
include '../includes/db.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $result = mysqli_query($conn, "SELECT * FROM categories");
        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        echo json_encode(["status" => "success", "data" => $data]);
        break;

    case 'POST':
        $nama = $_POST['nama_kategori'];
        $query = "INSERT INTO categories (nama_kategori) VALUES ('$nama')";
        if (mysqli_query($conn, $query)) {
            echo json_encode(["status" => "success", "message" => "Kategori berhasil ditambahkan"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Gagal menambah kategori"]);
        }
        break;
}
?>
