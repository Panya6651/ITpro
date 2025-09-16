<?php
session_start();
include 'controls/db.php';

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    echo "<p>ตะกร้าว่าง! <a href='index.php'>กลับไปเลือกสินค้า</a></p>";
    exit;
}

$total = 0;
foreach ($cart as $item) $total += $item['price'] * $item['quantity'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];

    $stmt = $pdo->prepare("INSERT INTO orders (name, email, address, phone, total) VALUES (?,?,?,?,?)");
    $stmt->execute([$name, $email, $address, $phone, $total]);
    $order_id = $pdo->lastInsertId();

    // บันทึกรายละเอียดสินค้า
    foreach ($cart as $item) {
        $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?,?,?,?)");
        $stmt->execute([$order_id, $item['product_id'], $item['quantity'], $item['price']]);
    }

    unset($_SESSION['cart']);
    $_SESSION['order_success'] = $order_id;
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

$order_id = $_SESSION['order_success'] ?? null;
if ($order_id) {
    echo "<script>alert('สั่งซื้อสำเร็จ! รหัสออเดอร์ของคุณคือ #$order_id');</script>";
    unset($_SESSION['order_success']);
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ชำระเงิน</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
<h2 class="mb-4">ชำระเงิน</h2>

<h4>รายการสินค้า</h4>
<table class="table table-bordered">
<thead>
<tr>
<th>สินค้า</th>
<th>ราคา/ชิ้น</th>
<th>จำนวน</th>
<th>รวม</th>
</tr>
</thead>
<tbody>
<?php foreach ($cart as $item): ?>
<tr>
<td><?= htmlspecialchars($item['name']) ?></td>
<td><?= number_format($item['price'], 2) ?> บาท</td>
<td><?= $item['quantity'] ?></td>
<td><?= number_format($item['price'] * $item['quantity'], 2) ?> บาท</td>
</tr>
<?php endforeach; ?>
</tbody>
<tfoot>
<tr>
<th colspan="3">รวมทั้งหมด</th>
<th><?= number_format($total, 2) ?> บาท</th>
</tr>
</tfoot>
</table>

<h4>ข้อมูลผู้สั่งซื้อ</h4>
<form method="post">
<div class="mb-3">
<label>ชื่อ</label>
<input type="text" name="name" class="form-control" required>
</div>
<div class="mb-3">
<label>อีเมล</label>
<input type="email" name="email" class="form-control" required>
</div>
<div class="mb-3">
<label>ที่อยู่</label>
<textarea name="address" class="form-control" required></textarea>
</div>
<div class="mb-3">
<label>เบอร์โทร</label>
<input type="tel" name="phone" class="form-control" required>
</div>
<button type="submit" class="btn btn-success">ยืนยันชำระเงิน</button>
<a href="index.php" class="btn btn-secondary">กลับไปเลือกสินค้า</a>
</form>
</div>
</body>
</html>
