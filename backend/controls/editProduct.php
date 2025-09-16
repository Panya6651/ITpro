<?php
session_start();
include 'db.php'; // เชื่อมต่อฐานข้อมูล ITShop

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id          = $_POST['id'];
    $name        = trim($_POST['name']);
    $category_id = $_POST['category_id'];
    $brand_id    = $_POST['brand_id'];
    $price       = $_POST['price'];
    $stock       = $_POST['stock'];
    $image       = null;

    // 📌 ตรวจสอบการอัปโหลดรูปใหม่
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir  = "../../assets/imgs/";
        $image_name  = time() . "_" . basename($_FILES["image"]["name"]); // กันชื่อซ้ำ
        $target_file = $target_dir . $image_name;

        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($imageFileType, $allowed_types)) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $image = $image_name;
            } else {
                $_SESSION['error'] = "อัปโหลดรูปไม่สำเร็จ กรุณาลองใหม่อีกครั้ง";
                header("Location: ../editproduct.php?id=" . $id);
                exit;
            }
        } else {
            $_SESSION['error'] = "ไฟล์ต้องเป็น JPG, JPEG, PNG หรือ GIF เท่านั้น";
            header("Location: ../editproduct.php?id=" . $id);
            exit;
        }
    }

    try {
        // 📌 อัปเดตข้อมูลสินค้า
        $sql = "UPDATE products 
                SET name = ?, category_id = ?, brand_id = ?, price = ?, stock = ?";

        $params = [$name, $category_id, $brand_id, $price, $stock];

        if ($image) {
            $sql .= ", image = ?";
            $params[] = $image;
        }

        $sql .= " WHERE id = ?";
        $params[] = $id;

        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute($params);

        if ($result) {
            $_SESSION['success'] = "แก้ไขสินค้าสำเร็จแล้ว";
            header("Location: ../product.php");
        } else {
            $_SESSION['error'] = "ไม่สามารถแก้ไขสินค้าได้";
            header("Location: ../editproduct.php?id=" . $id);
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = "Database Error: " . $e->getMessage();
        header("Location: ../editproduct.php?id=" . $id);
    }

    exit;
}
