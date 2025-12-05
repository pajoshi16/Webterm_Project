<?php 
include("admin_header.php");
include("admin_sidebar.php");
include("../includes/db.php");

$order_id = $_GET["id"];

// Fetch order info
$order = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM orders WHERE id=$order_id"));
?>

<div class="content">

    <h2 class="text-info fw-bold mb-4">Order #<?= $order_id ?> Details</h2>

    <p class="text-secondary">Order Date: <?= $order['order_date'] ?></p>
    <p class="text-secondary">Total Price: $<?= $order['total_price'] ?></p>

    <h4 class="text-info mt-4">Items</h4>

    <div class="table-responsive">
        <table class="table table-dark table-striped align-middle">
            <thead>
                <tr>
                    <th>Product ID</th>
                    <th>Product Name</th>
                    <th>Price Each</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>

                <?php
                $sql = "SELECT order_items.*, products.name 
                        FROM order_items 
                        JOIN products ON products.id = order_items.product_id
                        WHERE order_items.order_id = $order_id";

                $res = mysqli_query($conn, $sql);

                while ($row = mysqli_fetch_assoc($res)) {
                    $subtotal = $row['price_each'] * $row['quantity'];
                ?>
                <tr>
                    <td><?= $row['product_id'] ?></td>
                    <td><?= $row['name'] ?></td>
                    <td>$<?= $row['price_each'] ?></td>
                    <td><?= $row['quantity'] ?></td>
                    <td>$<?= $subtotal ?></td>
                </tr>
                <?php } ?>

            </tbody>
        </table>
    </div>

    <a href="orders.php" class="btn btn-tech mt-3">← Back to Orders</a>

</div>

<?php include("admin_footer.php"); ?>
