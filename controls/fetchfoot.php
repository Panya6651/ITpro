<?php
    include './controls/db.php';
   
    // ดึงข้อมูลผู้ใช้งานจาก databse
    if (isset($_GET['product_id'])) {
        $product_id = intval($_GET['product_id']);
        $sql = "SELECT `id`, `name`, `category_id`, `brand_id`, `price`, `stock`, `created_at` FROM `products` WHERE id = :product_id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        $row = null;
    }
?>