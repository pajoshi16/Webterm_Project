<?php
require_once("../includes/db.php");
include("admin_header.php");

$query = "SELECT * FROM products ORDER BY id ASC";
$result = mysqli_query($conn, $query);
?>

<h3 class="text-info fw-bold mb-4" style="text-shadow:0px 0px 8px #00a3ff;">
    Manage Products
</h3>

<a href="add_product.php" class="btn btn-tech mb-3">+ Add New Product</a>

<table class="table table-dark table-striped">
    <thead>
        <tr>
            <th>Image</th>
            <th>Name</th>
            <th>Price</th>
            <th>Category</th>
            <th>Stock</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td style="width:90px;">
                    <?php 
                    $img = $row['image_url'];  // <<< FIXED HERE

                    // fallback if missing
                    if (!file_exists("../" . $img) || empty($img)) {
                        $img = "images/placeholder.jpg";
                    }
                    ?>
                    <img src="../<?= $img ?>" style="width:70px; height:70px; object-fit:cover; border-radius:6px;">
                </td>

                <td class="text-light"><?= $row['name'] ?></td>
                <td class="text-light">$<?= number_format($row['price'], 2) ?></td>
                <td class="text-light"><?= $row['category'] ?></td>
                <td class="text-light"><?= $row['stock'] ?></td>

                <td>
                    <a href="edit_product.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">Edit</a>
                    <a href="delete_product.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<?php include("admin_footer.php"); ?>
