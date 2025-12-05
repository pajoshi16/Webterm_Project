<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>The TechStore</title>

    <!-- BOOTSTRAP -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <!-- ICONS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background-color: #040b14;
            color: #fff;
            font-family: 'Segoe UI';
        }

        /* NAVBAR LINKS */
        .nav-link {
            color: #d5eaff !important;
            font-weight: 500;
            margin-right: 18px;
        }
        .nav-link:hover {
            color: #00c8ff !important;
            text-shadow: 0 0 8px #00c8ff;
        }

        /* LOGO TEXT */
        .logo-text {
            font-size: 28px;
            font-weight: 700;
            color: #00c8ff;
            text-shadow: 0 0 12px #00c8ff;
            cursor: pointer;
        }

        /* DEVELOPED BAR */
        .dev-bar {
            text-align: center;
            padding: 8px 0 12px 0;
            color: #ffdd88;
            font-size: 15px;
            text-shadow: 0 0 10px #ffaa00;
        }

        /* CUSTOMER BUTTON FIX (white text) */
        .btn-tech,
        .btn-primary,
        .btn-info,
        .product-card .btn,
        .card .btn,
        .btn {
            color: #ffffff !important;
            font-weight: 600;
            text-shadow: 0 0 6px #00c8ff;
        }

        /* FIX BANNER CENTER */
        .banner-wrapper {
            width: 100%;
            display: flex;
            justify-content: center;
            margin-top: 0;
        }

        .banner-wrapper img {
            width: 100%;
            max-width: 1400px;
            border-radius: 10px;
        }
        .btn-tech {
    background: #00aaff;
    color: black;
    font-weight: 600;
    border: none;
    padding: 10px;
    border-radius: 6px;
    width: 100%;
    transition: 0.3s;
}

.btn-tech:hover {
    background: #00c8ff;
    box-shadow: 0 0 12px #00c8ff;
    color: black;
}
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="d-flex justify-content-between align-items-center px-4 py-3 border-bottom border-info" style="background:#020813;">
    
    <!-- LEFT LOGO (CLICKABLE) -->
    <div class="d-flex align-items-center">
        <i class="fa-solid fa-bolt" style="color:#00c8ff; font-size:22px; margin-right:8px;"></i>

        <!-- CLICK → HOME -->
        <a href="index.php" style="text-decoration:none;">
            <span class="logo-text">The TechStore</span>
        </a>
    </div>

    <!-- RIGHT NAVIGATION -->
    <div>
        <a href="products.php" class="nav-link d-inline">
            <i class="fa-solid fa-store"></i> Products
        </a>

        <?php if (isset($_SESSION["user"])): ?>

            <a href="my_orders.php" class="nav-link d-inline">
                <i class="fa-solid fa-receipt"></i> My Orders
            </a>

            <a href="cart.php" class="nav-link d-inline">
                <i class="fa-solid fa-cart-shopping"></i> Cart 
                <span style="color:#00eaff;">
                    <?= isset($_SESSION["cart"]) ? array_sum($_SESSION["cart"]) : 0 ?>
                </span>
            </a>

            <a href="logout.php" class="nav-link d-inline">
                <i class="fa-solid fa-right-from-br"></i> Logout
            </a>

        <?php else: ?>

            <a href="login.php" class="nav-link d-inline">
                <i class="fa-solid fa-right-to-br"></i> Login
            </a>

        <?php endif; ?>

    </div>
</nav>

<!-- DEVELOPED BAR -->
<div class="dev-bar">
    ⚡ Developed by Parth and Vishwa ⚡
</div>
