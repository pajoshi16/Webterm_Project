<?php
session_start();
if (!isset($_SESSION["admin_logged_in"])) {
    header("Location: ../login.php");
    exit();
}

include("../includes/header.php");
?>

<style>
.admin-layout {
    display: flex;
}

.admin-sidebar {
    width: 240px;
    background: #0d1117;
    height: 100vh;
    padding: 20px;
    border-right: 1px solid #1f2937;
}

.admin-sidebar h3 {
    color: #15e0ff;
    font-weight: bold;
    margin-bottom: 25px;
}

.admin-sidebar a {
    display: block;
    padding: 10px 5px;
    color: #fff;
    text-decoration: none;
    margin-bottom: 10px;
    border-radius: 6px;
    transition: 0.3s;
}

.admin-sidebar a:hover {
    background: #1f2937;
}

.admin-sidebar .logout-btn {
    background: #e63946;
    text-align: center;
    color: white;
    margin-top: 20px;
}

.admin-content {
    flex: 1;
    padding: 40px;
}

.admin-content h1 {
    color: #15e0ff;
    text-shadow: 0 0 10px #15e0ff;
}

.admin-boxes {
    display: flex;
    justify-content: space-between;
    margin-top: 40px;
}

.admin-card {
    background: #0d1117;
    border: 1px solid #1f2937;
    padding: 25px;
    width: 30%;
    border-radius: 10px;
    text-align: center;
}

.admin-card h3 {
    color: #15e0ff;
}

.admin-card a {
    margin-top: 15px;
    display: inline-block;
    color: #00b4ff;
}
</style>

<div class="admin-layout">

    <!-- LEFT SIDEBAR -->
    <div class="admin-sidebar">
        <h3>Admin Panel</h3>

        <a href="index.php">Dashboard</a>
        <a href="products.php">Products</a>
        <a href="add_product.php">Add Product</a>
        <a href="orders.php">Orders</a>

        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="admin-content">
        <h1>Welcome, Admin</h1>
        <p>Here is an overview of your store.</p>

        <div class="admin-boxes">
            <!-- Box 1 -->
            <div class="admin-card">
                <h3>Products</h3>
                <p>Manage all available products.</p>
                <a href="products.php">View Products</a>
            </div>

            <!-- Box 2 -->
            <div class="admin-card">
                <h3>Add Product</h3>
                <p>Add new inventory items.</p>
                <a href="add_product.php">Add Product</a>
            </div>

            <!-- Box 3 -->
            <div class="admin-card">
                <h3>Orders</h3>
                <p>View all customer orders.</p>
                <a href="orders.php">View Orders</a>
            </div>
        </div>

    </div>

</div>

<?php include("../includes/footer.php"); ?>
