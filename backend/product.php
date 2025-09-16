<?php
include 'db.php';

// ดึงข้อมูลสินค้า
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ร้านขายคอมพิวเตอร์</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    .product-card img {
        height: 200px;
        object-fit: cover;
        width: 100%;
        /* ให้เต็มการ์ด */
    }
    </style>
</head>

<body>
    <div class="d-flex">
        <?php include './components/header.php'; ?>
        <div class="container py-5">
            <h1 class="mb-4 text-center">ร้านขายคอมพิวเตอร์</h1>
            <div class="row">
                <?php foreach($products as $product): ?>
                <div class="col-md-4 mb-4">
                    <div class="card product-card shadow-sm">
                        <?php
// โฟลเดอร์เก็บรูป
$imgDir = "../assets/imgs/";
$filename = !empty($product['image']) ? $product['image'] : "default.png";
$imagePath = $imgDir . $filename;

// ถ้าไฟล์ที่เลือกไม่มีจริง → fallback default
if (!is_file($imagePath)) {
    $imagePath = $imgDir . "default.png";
}
?>
                        <img src="<?= htmlspecialchars($imagePath) ?>" alt="<?= htmlspecialchars($product['name']) ?>"
                            class="card-img-top" style="height:200px; object-fit:cover;">

                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                            <p class="card-text"><?= htmlspecialchars($product['category']) ?></p>
                            <p class="card-text text-danger">฿ <?= number_format($product['price'], 2) ?></p>
                            <p class="card-text"><?= htmlspecialchars($product['details']) ?></p>
                            <a href="editproduct.php?id=<?= $product['id'] ?>" class="btn btn-warning btn-sm">แก้ไข</a>
                            <a href="deleteProduct.php?id=<?= $product['id'] ?>" class="btn btn-danger btn-sm"
                                onclick="return confirm('คุณแน่ใจหรือว่าต้องการลบสินค้านี้?')">ลบ</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center">
                <a href="addproduct.php" class="btn btn-success">เพิ่มสินค้า</a>
            </div>
        </div>
    </div>
</body>

</html>