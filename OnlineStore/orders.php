<?php
include("includes/header.php");
require_once "includes/db.php";

// FIXED LOGIN CHECK
if (!isset($_SESSION["user"]["id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user"]["id"];

// Fetch orders
$orderQuery = "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($orderQuery);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orderResult = $stmt->get_result();
?>

<div class="container mt-5">
    <h2 class="text-info fw-bold mb-4" style="text-shadow:0 0 10px #00bfff;">My Orders</h2>

    <?php if ($orderResult->num_rows === 0) { ?>
        <div class="alert alert-info">You have no past orders.</div>
    <?php } ?>

    <?php while ($order = $orderResult->fetch_assoc()) { 
        $order_id = $order["id"];

        $itemQuery = "
            SELECT oi.*, p.name, p.image_url 
            FROM order_items oi
            JOIN products p ON oi.product_id = p.id
            WHERE oi.order_id = ?
        ";
        $stmtItems = $conn->prepare($itemQuery);
        $stmtItems->bind_param("i", $order_id);
        $stmtItems->execute();
        $itemsResult = $stmtItems->get_result();
    ?>

    <div class="card bg-dark text-light mb-4 shadow-sm">
        <div class="card-body">

            <h4 class="text-info">Order #<?= $order_id ?></h4>
            <p>Date: <?= $order["created_at"] ?></p>
            <p>Total: <strong>$<?= number_format($order["total_amount"], 2) ?></strong></p>

            <button class="btn btn-tech" 
                    onclick="document.getElementById('items<?= $order_id ?>').classList.toggle('d-none')">
                View Items
            </button>

            <div id="items<?= $order_id ?>" class="mt-3 d-none">
                <table class="table table-dark table-bordered">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Product</th>
                            <th>Qty</th>
                            <th>Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($item = $itemsResult->fetch_assoc()) { ?>
                        <tr>
                            <td><img src="<?= $item['image_url'] ?>" width="60" height="60" style="object-fit:cover;"></td>
                            <td><?= $item['name'] ?></td>
                            <td><?= $item['quantity'] ?></td>
                            <td>$<?= number_format($item['price'], 2) ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <?php } ?>
</div>

<?php include("includes/footer.php"); ?>
