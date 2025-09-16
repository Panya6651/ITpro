<!-- sidebar.php -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<aside class="sidebar bg-dark text-white vh-100 p-3">
    <h4 class="text-center mb-4 fw-bold">Admin Panel</h4>
    <ul class="nav flex-column">
        <li class="nav-item mb-2">
            <a href="index.php" class="nav-link text-white d-flex align-items-center p-2 rounded hover-bg">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="user.php" class="nav-link text-white d-flex align-items-center p-2 rounded hover-bg">
                <i class="bi bi-people-fill me-2"></i> จัดการผู้ใช้งาน
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="product.php" class="nav-link text-white d-flex align-items-center p-2 rounded hover-bg">
                <i class="bi bi-box-seam me-2"></i> จัดการสินค้า
            </a>
        </li>
        <li class="nav-item mt-4">
            <a href="../" class="nav-link text-white d-flex align-items-center p-2 rounded hover-bg">
                <i class="bi bi-house-door-fill me-2"></i> ITSHOP
            </a>
        </li>
    </ul>
</aside>

<style>
/* Sidebar container */
.sidebar {
    width: 250px; /* ปรับขนาดตามต้องการ */
    min-width: 200px;
    max-width: 300px;
    overflow-y: auto;
}

/* Hover Effect */
.hover-bg:hover {
    background-color: #343a40;
    text-decoration: none;
    transition: 0.2s;
}

/* Active Link Example */
.nav-link.active {
    background-color: #495057;
    font-weight: bold;
}

/* Responsive */
@media (max-width: 768px) {
    .sidebar {
        position: fixed;
        left: -260px;
        top: 0;
        height: 100%;
        z-index: 999;
        transition: 0.3s;
    }
    .sidebar.show {
        left: 0;
    }
}
</style>
