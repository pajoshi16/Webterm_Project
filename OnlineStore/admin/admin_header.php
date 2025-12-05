<?php
include("../includes/header.php");

if (!isset($_SESSION["admin_logged_in"])) {
    header("Location: ../login.php");
    exit;
}
?>

<div class="container-fluid">
    <div class="row">

        <div class="col-md-2 bg-dark p-3" style="min-height:100vh; border-right:2px solid #0f2a3a;">
            <h4 class="text-info mb-4" style="text-shadow:0px 0px 8px #00a3ff;">Admin Panel</h4>

            <ul class="nav flex-column">
                <li class="nav-item mb-2">
                    <a href="index.php" class="nav-link text-light">Dashboard</a>
                </li>

                <li class="nav-item mb-2">
                    <a href="products.php" class="nav-link text-light">Products</a>
                </li>

                <li class="nav-item mb-2">
                    <a href="add_product.php" class="nav-link text-light">Add Product</a>
                </li>

                <li class="nav-item mb-2">
                    <a href="orders.php" class="nav-link text-light">Orders</a>
                </li>

                <li class="nav-item mt-3">
                    <a href="../logout.php" class="btn btn-danger w-100">Logout</a>
                </li>
            </ul>
        </div>

        <div class="col-md-10 p-4">
