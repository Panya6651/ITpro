<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // ดึงชื่อรูปภาพก่อนลบ
    $stmt = $pdo->prepare("SELECT image FROM products WHERE id=?");
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($product) {
        // ลบไฟล์รูปภาพ
        if (file_exists('../' . $product['image'])) {
            unlink('../' . $product['image']);
        }

        // ลบข้อมูลสินค้าในฐานข้อมูล
        $stmt = $pdo->prepare("DELETE FROM products WHERE id=?");
        $stmt->execute([$id]);
    }
}

header("Location: product.php"); // กลับไปหน้าแสดงสินค้า
exit;
?>
