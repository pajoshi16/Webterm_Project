<?php
include("includes/header.php");
require_once "includes/db.php";

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user"]["id"];


$sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC";
$stmt = mysqli_stmt_init($conn);

$orders = [];
if (mysqli_stmt_prepare($stmt, $sql)) {
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    while ($row = mysqli_fetch_assoc($result)) {
        $orders[] = $row;
    }
}
?>

<div class="container mt-5">

    <h2 class="text-info fw-bold mb-4" style="text-shadow:0px 0px 12px #00a3ff;">
        My Orders
    </h2>

    <?php if (empty($orders)) { ?>
        <p class="text-secondary">You have no orders yet.</p>

    <?php } else { ?>

        <table class="table table-dark table-striped" style="border:1px solid #0f2a3a;">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Total Price</th>
                    <th>Placed On</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($orders as $o) { ?>
                    <tr>
                        <td>#<?= $o["id"] ?></td>
                        <td>$<?= $o["total_price"] ?></td>
                        <td><?= $o["order_date"] ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

    <?php } ?>

</div>

<?php include("includes/footer.php"); ?>
