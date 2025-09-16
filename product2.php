<?php
session_start();

// สินค้าตัวอย่าง
$product = [
    "id" => 2,
    "name" => "🎧 AULA S608 Gaming Headset (3.5mm + USB, Black, ประกัน 2 ปี)",
    "price" => 329,
    "old_price" => 790,
    "image" => "assets/imgs/pppp.png", // ใช้รูปเดิมตามที่คุณต้องการ
    "details" => [
        "ช่วงความถี่เสียง: 20Hz – 20kHz",
        "ขนาดไดรเวอร์ลำโพง: 50 มิลลิเมตร",
        "ความต้านทาน (Impedance): 21 ± 15% โอห์ม",
        "ความไวลำโพง (Speaker Sensitivity): 115 ± 3 dB"
    ]
];

// เพิ่มลงตะกร้า
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $qty = intval($_POST['quantity']);
    if ($qty < 1) $qty = 1;

    $cartItem = [
        "id" => $product['id'],
        "name" => $product['name'],
        "price" => $product['price'],
        "quantity" => $qty
    ];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // ตรวจสอบว่ามีสินค้าในตะกร้าแล้วหรือไม่
    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $cartItem['id']) {
            $item['quantity'] += $qty; // เพิ่มจำนวนแทนสร้างใหม่
            $found = true;
            break;
        }
    }
    unset($item); // ป้องกัน reference ค้าง

    if (!$found) {
        $_SESSION['cart'][] = $cartItem; // เพิ่มใหม่ถ้ายังไม่มี
    }

    // แยกปุ่ม Buy Now และ Add to Cart
    if (isset($_POST['buy_now'])) {
        header("Location: checkout.php");
        exit();
    } else {
        header("Location: cart.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Product Detail</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .product-img {
            width: 100%;
            height: auto;
            max-height: 400px;
            object-fit: contain;
            border-radius: 15px;
            border: 1px solid #ddd;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            background-color: #fff;
        }
        .product-card { 
            max-width: 1200px; 
            margin: 50px auto;     
            border: 2px solid #ddd; 
            padding: 40px; 
            border-radius: 20px; 
            background-color: #fff;
        }
        h5 { font-size: 1.8rem; font-weight: bold; margin-bottom: 20px; }
        ul li { font-size: 1.2rem; margin-bottom: 8px; }
        h4 { font-size: 1.8rem; font-weight: bold; margin-top: 15px; }
        .btn-qty { 
            width: 40px; 
            height: 40px; 
            font-size: 20px; 
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 0;
        }
        .col-md-5, .col-md-7 { display: flex; flex-direction: column; justify-content: center; }
        .form-control { font-size: 1.2rem; }
        .btn { font-size: 1.2rem; padding: 8px 20px; }
        header .navbar { padding: 0.5rem 1rem; font-size: 1rem; }
    </style>
</head>
<?php include './components/header.php'; ?>
<body>
<div class="product-card shadow">
    <div class="row g-4 align-items-center">
        <!-- รูปสินค้า -->
        <div class="col-md-5" style="height:100%;">
            <img src="assets/imgs/pppp.png" alt="Product Image" class="product-img shadow img-fluid">
        </div>

        <!-- รายละเอียดสินค้า -->
        <div class="col-md-7">
            <h5>🎧 <?= $product['name'] ?></h5>
            <ul>
                <?php foreach ($product['details'] as $d): ?>
                    <li><?= $d ?></li>
                <?php endforeach; ?>
            </ul>
            <h4 class="text-danger"><?= number_format($product['price']) ?> บาท</h4>

            <!-- ฟอร์มเลือกจำนวน -->
            <form method="post" class="mt-3">
                <div class="d-flex align-items-center mb-3">
                    <label class="me-3"><h6>จำนวน</h6></label>
                    <button type="button" class="btn btn-outline-danger btn-qty" onclick="decreaseQty()">−</button>
                    <input type="number" name="quantity" id="quantity" value="1" min="1" 
                           class="form-control text-center mx-2" style="width:80px;">
                    <button type="button" class="btn btn-outline-danger btn-qty" onclick="increaseQty()">+</button>
                </div>

                <!-- ปุ่ม -->
                <div class="d-flex gap-3 mt-3">
                    <button type="submit" name="add_cart" class="btn btn-outline-danger">เพิ่มในตะกร้า</button>
                    <button type="submit" name="buy_now" class="btn btn-danger">ซื้อเลย</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function increaseQty() {
        let qty = document.getElementById('quantity');
        qty.value = parseInt(qty.value) + 1;
    }
    function decreaseQty() {
        let qty = document.getElementById('quantity');
        if (qty.value > 1) qty.value = parseInt(qty.value) - 1;
    }
</script>

</body>
</html>
