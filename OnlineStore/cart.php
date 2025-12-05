<?php
include("includes/header.php");
require_once "includes/db.php";

// Make sure session exists (header already starts session)
if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

// ADD item
if (isset($_GET["add"])) {
    $id = intval($_GET["add"]);
    $_SESSION["cart"][$id] = ($_SESSION["cart"][$id] ?? 0) + 1;
    header("Location: cart.php");
    exit;
}

// REMOVE one quantity
if (isset($_GET["remove"])) {
    $id = intval($_GET["remove"]);
    if ($_SESSION["cart"][$id] > 1) {
        $_SESSION["cart"][$id]--;
    } else {
        unset($_SESSION["cart"][$id]);
    }
    header("Location: cart.php");
    exit;
}

// DELETE product completely
if (isset($_GET["delete"])) {
    $id = intval($_GET["delete"]);
    unset($_SESSION["cart"][$id]);
    header("Location: cart.php");
    exit;
}

// Load product details from database
$productData = [];
if (!empty($_SESSION["cart"])) {
    $ids = implode(",", array_keys($_SESSION["cart"]));

    // FIXED → use correct column names
    $sql = "SELECT id, name, price, image_url FROM products WHERE id IN ($ids)";
    $result = mysqli_query($conn, $sql);

    while ($row = mysqli_fetch_assoc($result)) {
        $productData[$row['id']] = $row;
    }
}
?>

<div class="container mt-4">

    <h2 class="text-info fw-bold mb-4" style="text-shadow:0px 0px 12px #00a3ff;">
        Your Cart
    </h2>

<?php if (empty($_SESSION["cart"])): ?>

    <p class="text-secondary">Your cart is empty.</p>

<?php else: ?>

<!-- DESKTOP TABLE -->
<div class="d-none d-lg-block">
    <table class="table table-dark table-striped align-middle" style="border:1px solid #0f2a3a;">
        <thead>
            <tr>
                <th>Product</th>
                <th style="width:120px;">Price</th>
                <th style="width:120px;">Qty</th>
                <th style="width:120px;">Total</th>
                <th style="width:100px;"></th>
            </tr>
        </thead>

        <tbody>
        <?php 
        $grandTotal = 0;

        foreach ($_SESSION["cart"] as $id => $qty): 
            if (!isset($productData[$id])) continue; 
            $p = $productData[$id];

            $total = $qty * $p["price"];
            $grandTotal += $total;
        ?>
            <tr>
                <td>
                    <img src="<?= $p["image_url"] ?>" style="height:60px; border-radius:6px; margin-right:10px;">
                    <?= $p["name"] ?>
                </td>

                <td>$<?= $p["price"] ?></td>

                <td>
                    <a href="cart.php?remove=<?= $id ?>" class="btn btn-sm btn-outline-info">-</a>
                    <span class="px-2"><?= $qty ?></span>
                    <a href="cart.php?add=<?= $id ?>" class="btn btn-sm btn-outline-info">+</a>
                </td>

                <td>$<?= $total ?></td>

                <td>
                    <a href="cart.php?delete=<?= $id ?>" class="btn btn-sm btn-danger"
                       onclick="return confirm('Remove this item?');">Remove</a>
                </td>
            </tr>

        <?php endforeach; ?>
        </tbody>
    </table>
</div>


<!-- MOBILE CARDS -->
<div class="d-lg-none">

<?php 
foreach ($_SESSION["cart"] as $id => $qty):
    if (!isset($productData[$id])) continue;
    $p = $productData[$id];
    $total = $qty * $p["price"];
?>
    <div class="product-card p-3 mb-3">
        <img src="<?= $p["image_url"] ?>" class="img-fluid mb-2" style="border-radius:6px;">

        <h5 class="text-info"><?= $p["name"] ?></h5>
        <p class="text-light">$<?= $p["price"] ?></p>

        <div class="d-flex align-items-center mb-2">
            <a href="cart.php?remove=<?= $id ?>" class="btn btn-sm btn-outline-info">-</a>
            <span class="px-3"><?= $qty ?></span>
            <a href="cart.php?add=<?= $id ?>" class="btn btn-sm btn-outline-info">+</a>
        </div>

        <p class="text-secondary">Total: $<?= $total ?></p>

        <a href="cart.php?delete=<?= $id ?>" class="btn btn-danger w-100"
           onclick="return confirm('Remove this item?');">Remove</a>
    </div>
<?php endforeach; ?>

</div>


<!-- GRAND TOTAL -->
<div class="text-end mt-4">
    <h4 class="text-info">Grand Total: $<?= $grandTotal ?></h4>
    <a href="checkout.php" class="btn btn-tech mt-3">Proceed to Checkout</a>
</div>

<?php endif; ?>

</div>

<?php include("includes/footer.php"); ?>
