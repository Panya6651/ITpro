<?php
session_start();

// สร้างตะกร้าว่างถ้าไม่มี
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// ฟังก์ชันตรวจสอบรูป
function checkImage($path) {
    if (file_exists($path) && is_file($path)) {
        return $path;
    } else {
        return "assets/imgs/j2-removebg-preview.png"; // รูปสำรองถ้าไฟล์ไม่เจอ
    }
}

// จัดการ action
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    $id = isset($_GET['product_id']) ? (int) $_GET['product_id'] : 0;

    switch ($action) {
        case 'add':
            // ถ้าสินค้าถูกเพิ่มจากหน้า product.php หรือ product2.php จะมีข้อมูล image ใน POST
            if (isset($_POST['name'], $_POST['price'], $_POST['image'])) {
                // ตรวจสอบว่ามีสินค้าในตะกร้าอยู่แล้วหรือยัง
                $found = false;
                foreach ($_SESSION['cart'] as &$item) {
                    if ($item['id'] == $id) {
                        $item['quantity']++;
                        $found = true;
                        break;
                    }
                }
                if (!$found) {
                    $_SESSION['cart'][] = [
                        "id" => $id,
                        "name" => $_POST['name'],
                        "price" => $_POST['price'],
                        "image" => $_POST['image'],
                        "quantity" => 1
                    ];
                }
            }
            break;

        case 'remove':
            foreach ($_SESSION['cart'] as $key => $item) {
                if ($item['id'] == $id) {
                    unset($_SESSION['cart'][$key]);
                    break;
                }
            }
            $_SESSION['cart'] = array_values($_SESSION['cart']);
            break;

        case 'increase':
            foreach ($_SESSION['cart'] as &$item) {
                if ($item['id'] == $id) {
                    $item['quantity']++;
                    break;
                }
            }
            break;

        case 'decrease':
            foreach ($_SESSION['cart'] as $key => &$item) {
                if ($item['id'] == $id) {
                    $item['quantity']--;
                    if ($item['quantity'] <= 0) {
                        unset($_SESSION['cart'][$key]);
                    }
                    break;
                }
            }
            $_SESSION['cart'] = array_values($_SESSION['cart']);
            break;

        case 'clear':
            $_SESSION['cart'] = [];
            break;
    }

    header("Location: cart.php");
    exit;
    $_SESSION['cart_success'] = $name; // ชื่อสินค้าที่เพิ่งเพิ่ม
     header("Location: index.php");
        exit;

}
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        background-color: #f8f9fa;
    }

    .cart-img {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 8px;
        display: block;
        margin: 0 auto;
    }

    .table td,
    .table th {
        vertical-align: middle;
        text-align: center;
    }

    .quantity-btn {
        width: 32px;
        height: 32px;
        padding: 0;
        text-align: center;
    }

    .cart-actions a {
        margin: 0 2px;
    }

    /* Responsive: มือถือซ่อน thead */
    @media (max-width: 768px) {
        .table thead {
            display: none;
        }

        .table,
        .table tbody,
        .table tr,
        .table td {
            display: block;
            width: 100%;
        }

        .table tr {
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 10px;
            background: #fff;
        }

        .table td {
            text-align: right;
            padding-left: 50%;
            position: relative;
        }

        .table td::before {
            content: attr(data-label);
            position: absolute;
            left: 15px;
            font-weight: bold;
            text-align: left;
        }
    }
    </style>
</head>

<body class="bg-light">
    <?php include './components/header.php'; ?>
    <div class="container py-5">
        <h2 class="mb-4">🛒 ตะกร้าสินค้า</h2>

        <?php if (!empty($_SESSION['cart'])): ?>
        <table class="table table-bordered bg-white text-center">
            <thead class="table-secondary">
                <tr>
                    <th>รูป</th>
                    <th>ชื่อสินค้า</th>
                    <th>ราคา</th>
                    <th>จำนวน</th>
                    <th>รวม</th>
                    <th>จัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php 
            $total = 0;
            foreach ($_SESSION['cart'] as $index => $item): 
                $price = isset($item['price']) ? $item['price'] : 0;
                $id = isset($item['id']) ? $item['id'] : '';
                $name = isset($item['name']) ? $item['name'] : '';
                $quantity = isset($item['quantity']) ? $item['quantity'] : 1;
                $sum = $price * $quantity;
                $total += $sum;
                $img = isset($item['image']) ? checkImage($item['image']) : "assets/imgs/j2-removebg-preview.png";

            ?>
                <tr>
                    <td data-label="รูป"><img src="<?= $img ?>" class="cart-img" alt="<?= $name ?>"></td>
                    <td data-label="ชื่อสินค้า"><?= $name ?></td>
                    <td data-label="ราคา"><?= number_format($price) ?> บาท</td>
                    <td data-label="จำนวน">
                        <div class="d-flex justify-content-center align-items-center">
                            <a href="cart.php?action=decrease&product_id=<?= $id ?>"
                                class="btn btn-outline-danger quantity-btn">−</a>
                            <span class="mx-2"><?= $quantity ?></span>
                            <a href="cart.php?action=increase&product_id=<?= $id ?>"
                                class="btn btn-outline-success quantity-btn">+</a>
                        </div>
                    </td>
                    <td data-label="รวม"><?= number_format($sum) ?> บาท</td>
                    <td data-label="จัดการ" class="cart-actions">
                        <a href="cart.php?action=remove&product_id=<?= $id ?>" class="btn btn-danger btn-sm">ลบ</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="4" class="text-end"><b>รวมทั้งหมด</b></td>
                    <td colspan="2"><b><?= number_format($total) ?> บาท</b></td>
                </tr>
            </tbody>
        </table>

        <div class="d-flex justify-content-between mt-3 flex-wrap">
            <div class="mb-2">
                <a href="index.php" class="btn btn-secondary">⬅️ เลือกสินค้าเพิ่ม</a>
                <a href="cart.php?action=clear" class="btn btn-warning">🗑️ ล้างตะกร้า</a>
            </div>
            <a href="checkout.php" class="btn btn-primary">💳 ไปชำระเงิน</a>
        </div>

        <?php else: ?>
        <div class="alert alert-warning">ตะกร้าว่าง</div>
        <a href="index.php" class="btn btn-secondary">⬅️ กลับไปเลือกสินค้า</a>
        <?php endif; ?>
    </div>
</body>

</html>