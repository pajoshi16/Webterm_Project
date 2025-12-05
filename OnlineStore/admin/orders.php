<?php 
include("admin_header.php");
include("admin_sidebar.php");
include("../includes/db.php");
?>

<div class="content">

    <h2 class="text-info fw-bold mb-4" style="text-shadow:0px 0px 12px #00a3ff;">
        Orders
    </h2>

    <div class="table-responsive">
        <table class="table table-dark table-striped align-middle">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>User ID</th>
                    <th>Total Price</th>
                    <th>Date</th>
                    <th style="width:150px;">Actions</th>
                </tr>
            </thead>
            <tbody>

                <?php
                $sql = "SELECT * FROM orders ORDER BY id DESC";
                $res = mysqli_query($conn, $sql);

                while ($row = mysqli_fetch_assoc($res)) {
                ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['user_id'] ?></td>
                    <td>$<?= $row['total_price'] ?></td>
                    <td><?= $row['order_date'] ?></td>
                    <td>
                        <a href="order_items.php?id=<?= $row['id'] ?>" 
                           class="btn btn-sm btn-tech">View Items</a>
                    </td>
                </tr>
                <?php } ?>

            </tbody>
        </table>
    </div>

</div>

<?php include("admin_footer.php"); ?>
