<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Information Website</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="./assets/css/style.css">
    <style>
    body {
        margin: 0;
        padding: 0;
        background: linear-gradient(135deg, #1a1a1a 40%, #6a0dad 100%);
        color: white;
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
    /* ✅ ทำให้รูปสินค้าเท่ากัน */
    .card-img-top {
        height: 250px;        /* ความสูงที่เท่ากันทุกสินค้า */
        object-fit: cover;    /* ครอปภาพให้เต็มกรอบ */
        border-radius: 8px;   /* มุมโค้งเล็กน้อย */
    }
    </style>
   
</head>

<body>
    <?php include './components/header.php'; ?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <!-- ข้อความด้านซ้าย -->
                <div class="col-md-6 text-white">
                    <h1 class="display-4 fw-bold">Take Your Gadgets <br>To The <span style="color:#c084fc;">Next
                            Level!</span></h1>
                    <p class="lead">ค้นพบอุปกรณ์เกมมิ่งสุดล้ำ ที่ออกแบบมาเพื่อเหล่าแชมป์เปี้ยน
                        ยกระดับประสบการณ์ของคุณให้เหนือกว่าเดิม</p>
                    <a href="#content" class="btn btn-custom btn-lg me-2">Shop Now</a>
                    <a href="#learn" class="btn btn-outline-light btn-lg">Learn More</a>
                </div>

                <!-- รูปภาพด้านขวา -->
                <div class="col-md-6 text-center">
                    <img src="assets/imgs/photo.jpg" alt="Gaming Setup">
                </div>
            </div>
        </div>
    </section>

    <!-- Section เกี่ยวกับข้อมูล -->
    <section id="content" class="py-5">
        <div class="container text-center">
        </div>
    </section>
    <section id="products" class="py-5 bg-light">
      
<?php include 'it.php'; ?>

    <!-- CSS เพิ่มเติม -->
    <style>
    .btn-purple {
        background: #6a0dad;
        color: #fff;
        border-radius: 8px;
        font-weight: 500;
    }

    .btn-purple:hover {
        background: #4b0082;
        color: #fff;
    }

    .text-purple {
        color: #6a0dad;
    }
    </style>


    <?php include './components/footer.php'; ?>

    <script>
    <?php if (isset($_GET['success']) && $_GET['success'] == 'true') : ?>
    Swal.fire({
        icon: 'success',
        title: 'Success!',
        text: 'You have signed in successfully!',
        footer: 'Go Away Teen'
    });
    <?php endif; ?>
    </script>
    

</body>
</html>
