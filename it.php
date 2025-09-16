<?php


include 'controls/db.php';

// ดึงสินค้าทั้งหมด
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll();

// ฟังก์ชันตรวจสอบรูป
function getProductImage($filename) {
    $default = "assets/imgs/default.png"; 
    $path = "assets/imgs/" . $filename;
    if (empty($filename) || !is_file($path)) return $default;
    return $path;
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>ร้านขายสินค้า</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background-color: #f4f6f9; }
.card { border: none; border-radius: 15px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); transition: transform 0.2s; }
.card:hover { transform: translateY(-5px); }
.product-img { width: 100%; height: 180px; object-fit: cover; border-top-left-radius: 15px; border-top-right-radius: 15px; }
.card-body { padding: 15px; }
.card-title { font-size: 1.1rem; font-weight: 600; min-height: 50px; }
.card-text { font-size: 1rem; color: #555; }
.btn-primary { border-radius: 8px; }
.search-bar { max-width: 400px; margin: 20px auto; }
</style>
</head>
<body>
<div class="container py-5">
<h2 class="text-center mb-4">🛒 รายการสินค้า</h2>

<?php
// แสดง alert ถ้ามีสินค้าเพิ่งเพิ่ม
if(isset($_SESSION['cart_success'])): ?>
<script>
    alert("<?= $_SESSION['cart_success'] ?> เพิ่มลงตะกร้าเรียบร้อย!");
</script>
<?php unset($_SESSION['cart_success']); endif; ?>

<form method="get" class="search-bar d-flex">
    <input type="text" name="search" class="form-control me-2" placeholder="ค้นหาสินค้า..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
    <button type="submit" class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
</form>

<div class="row mt-4">
<?php 
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
foreach ($products as $product): 
    if ($search && stripos($product['name'], $search) === false) continue;
    $img = getProductImage($product['image']);
?>
<div class="col-lg-3 col-md-4 col-sm-6 mb-4">
    <div class="card">
        <img src="<?= $img ?>" class="product-img" alt="<?= htmlspecialchars($product['name']) ?>">
        <div class="card-body text-center">
            <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
            <p class="card-text text-primary fw-bold"><?= number_format($product['price']) ?> บาท</p>
            <form method="post" action="cart.php?action=add&product_id=<?= $product['id'] ?>">
                <input type="hidden" name="name" value="<?= htmlspecialchars($product['name']) ?>">
                <input type="hidden" name="price" value="<?= $product['price'] ?>">
                <input type="hidden" name="image" value="<?= $img ?>">
                <button type="submit" class="btn btn-primary"><i class="bi bi-cart-plus"></i> เพิ่มลงตะกร้า</button>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>
</div>
</div>
</body>
</html>
