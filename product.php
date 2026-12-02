<?php
require_once 'product.php';

$name = $_POST['name'] ?? '';
$category_id = $_POST['category_id'] ?? '';
$description = $_POST['description'] ?? '';
$price = $_POST['price'] ?? '';
$image_file = $_FILES['image']['tmp_name'] ?? '';
$picture = $_FILES['image']['name'] ?? '';

move_uploaded_file($image_file, 'uploads/' . $picture);

// Koneksi database yang benar:
$conn = new mysqli('id', 'category_id', 'name', 'description', 'price', 'image'); // Ganti sesuai config

// Cek koneksi
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "INSERT INTO products (name, category_id, description, price, image) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param('sisss', $name, $category_id, $description, $price, $picture);

if ($stmt->execute()) {
    echo "<script>
            alert('Tambah Produk Berhasil!');
            location.href = 'product_create.php';
          </script>";
} else {
    echo "<script>
            alert('Tambah produk gagal!');
            location.href = 'product_list.php';
          </script>";
}

$stmt->close();
$conn->close();
?>