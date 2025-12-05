<?php 
include("includes/header.php");
require_once "includes/db.php";

if (!isset($_GET['id'])) {
    header("Location: products.php");
    exit();
}

$id = intval($_GET['id']);

$query = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
?>

<div class="container mt-5">

    <h2 class="text-center text-info fw-bold mb-4"
        style="text-shadow:0px 0px 12px #00bfff;">
        <?= $product["name"] ?>
    </h2>

    <div class="text-center">
        <img src="<?= $product["image_url"] ?>" 
             style="height:350px; object-fit:contain; border-radius:10px;">
        
        <h3 class="mt-4">$<?= number_format($product["price"], 2) ?></h3>

        <a href="add_to_cart.php?id=<?= $product['id'] ?>"
           class="btn btn-tech mt-3">
           Add to Cart
        </a>
    </div>

    <div class="mt-5">
        <h4 class="text-info">Description</h4>
        <p class="text-secondary"><?= $product["description"] ?></p>

        <a href="products.php" class="btn btn-secondary mt-3">
            ← Back to Products
        </a>
    </div>

</div>

<?php include("includes/footer.php"); ?>
