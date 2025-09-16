<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $details = $_POST['details'];

    // อัพโหลดรูปภาพ
    $image = 'images/' . $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], $image);

    $stmt = $pdo->prepare("INSERT INTO products (name, category, price, image, details) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$name, $category, $price, $image, $details]);

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>เพิ่มสินค้า</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
    <h2 class="mb-4">เพิ่มสินค้า</h2>
    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label>ชื่อสินค้า</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>หมวดหมู่</label>
            <input type="text" name="category" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>ราคา</label>
            <input type="number" step="0.01" name="price" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>รายละเอียด</label>
            <textarea name="details" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label>รูปภาพ</label>
            <input type="file" name="image" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">เพิ่มสินค้า</button>
        <a href="index.php" class="btn btn-secondary">ยกเลิก</a>
    </form>
</div>
</body>
</html>
