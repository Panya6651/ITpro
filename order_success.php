<?php
session_start();

// ตรวจสอบว่ามีรหัสออเดอร์ส่งมาหรือไม่
$order_id = $_GET['order_id'] ?? null;
if (!$order_id) {
    echo "<p>ไม่พบรหัสออเดอร์</p>";
    echo "<p><a href='index.php'>กลับไปหน้าหลัก</a></p>";
    exit;
}

// ล้างตะกร้า (ถ้ายังมี)
unset($_SESSION['cart']);
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>สั่งซื้อสำเร็จ</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5 text-center">
    <h2 class="text-success">คำสั่งซื้อสำเร็จ!</h2>
    <p>รหัสออเดอร์ของคุณ: <strong>#<?= htmlspecialchars($order_id) ?></strong></p>
    <p>ขอบคุณที่ใช้บริการของเรา</p>
    <a href="index.php" class="btn btn-primary mt-3">กลับไปหน้าหลัก</a>
</div>
</body>
</html>
