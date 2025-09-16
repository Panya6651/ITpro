<?php
include 'db.php';
$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: index.php");
    exit;
}

// ดึงข้อมูลสินค้า
$stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die("ไม่พบสินค้า");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $details = $_POST['details'];

    // เริ่มจากใช้รูปเดิม
    $image = $product['image'];
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../assets/imgs/" . $image);
    }

    $stmt = $pdo->prepare("UPDATE products SET name=?, category=?, price=?, image=?, details=? WHERE id=?");
    $stmt->execute([$name, $category, $price, $image, $details, $id]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>แก้ไขสินค้า</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
    <h2 class="mb-4">แก้ไขสินค้า</h2>
    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label>ชื่อสินค้า</label>
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($product['name']) ?>" required>
        </div>
        <div class="mb-3">
            <label>หมวดหมู่</label>
            <input type="text" name="category" class="form-control" value="<?= htmlspecialchars($product['category']) ?>" required>
        </div>
        <div class="mb-3">
            <label>ราคา</label>
            <input type="number" step="0.01" name="price" class="form-control" value="<?= $product['price'] ?>" required>
        </div>
        <div class="mb-3">
            <label>รายละเอียด</label>
            <textarea name="details" class="form-control"><?= htmlspecialchars($product['details']) ?></textarea>
        </div>
        <div class="mb-3">
            <label>รูปภาพ</label>
            <input type="file" name="image" class="form-control">
            <?php if(!empty($product['image'])): ?>
                <img src="../assets/imgs/<?= htmlspecialchars($product['image']) ?>" alt="รูปสินค้า" style="max-width:150px;margin-top:10px;">
            <?php endif; ?>
        </div>
        <button type="submit" class="btn btn-primary">บันทึก</button>
        <a href="index.php" class="btn btn-secondary">ยกเลิก</a>
    </form>
</div>
</body>
</html>
