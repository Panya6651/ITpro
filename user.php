<?php
include './controls/fetchUser.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="./assets/css/style.css">
 <style>
    body {
        margin: 0;
        padding: 0;
        background: linear-gradient(135deg, #1a1a1a 40%, #6a0dad 100%);
        
    }

    .hero {
        padding: 80px 0;
    }

    .hero img {
        border-radius: 12px;
        max-width: 100%;
        height: auto;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.6);
    }

    .btn-custom {
        background: #6a0dad;
        color: white;
        border-radius: 30px;
        padding: 12px 25px;
    }

    .btn-custom:hover {
        background: #4b0082;
        color: #fff;
    }
    </style>
</head>

<body>
    <?php include './components/header.php'; ?>

    <section id="fecth_user" class="py-5">
        <div class="container">
            <h2 class="mb-4" style="color: white;">แสดงข้อมูลผู้ใช้งาน</h2>
            <?php if ($stmt->rowCount() > 0) : ?>
                <div class="container mt-5">
                    <div class="row">
                        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
                            <div class="col-md-3 mb-4">
                                <div class="card h-100">
                                    <img src="./assets/imgs/<?= htmlspecialchars($row['profile_image']); ?>" class="card-img-top" style="object-fit:contain; height:200px;">
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo htmlspecialchars($row['first_name'] . " " . htmlspecialchars($row['last_name'])); ?></h5>
                                        <p class="card-text"><strong>อีเมล์:</strong><?php echo htmlspecialchars($row['email']); ?></p>
                                        <p class="card-text"><strong>เบอร์โทร:</strong><?php echo htmlspecialchars($row['phone']); ?></p>
                                        <p class="card-text"><strong>ที่อยู่:</strong><?php echo htmlspecialchars($row['address']); ?></p>
                                        <p class="card-text"><strong>วันที่สมัคร:</strong><?php echo htmlspecialchars($row['created_at']); ?></p>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            <?php endif ?>
        </div>
    </section>

</body>

</html>