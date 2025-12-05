<?php
include("admin_header.php");
include("admin_sidebar.php");
include("../includes/db.php");

$id = $_GET["id"];
$message = "";

$result = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
$product = mysqli_fetch_assoc($result);

if (!$product) {
    echo "<h3 class='text-info'>Product not found.</h3>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $desc = $_POST["description"];
    $price = $_POST["price"];
    $img = $_POST["image_url"];
    $category = $_POST["category"];
    $stock = $_POST["stock"];

    $sql = "UPDATE products SET 
            name='$name',
            description='$desc',
            price='$price',
            image_url='$img',
            category='$category',
            stock='$stock'
            WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        $message = "<div class='alert alert-success'>Product updated!</div>";
    }
}
?>

<div class="content">

    <h2 class="text-info fw-bold mb-4">Edit Product</h2>

    <?= $message ?>

    <form method="POST">

        <label class="text-light">Product Name</label>
        <input type="text" name="name" class="form-control mb-3" value="<?= $product['name'] ?>" required>

        <label class="text-light">Description</label>
        <textarea name="description" class="form-control mb-3" required><?= $product['description'] ?></textarea>

        <label class="text-light">Price</label>
        <input type="number" name="price" class="form-control mb-3" value="<?= $product['price'] ?>" required>

        <label class="text-light">Image URL</label>
        <input type="text" name="image_url" class="form-control mb-3" value="<?= $product['image_url'] ?>" required>

        <label class="text-light">Category</label>
        <input type="text" name="category" class="form-control mb-3" value="<?= $product['category'] ?>" required>

        <label class="text-light">Stock</label>
        <input type="number" name="stock" class="form-control mb-3" value="<?= $product['stock'] ?>" required>

        <button class="btn btn-tech w-100">Update Product</button>

    </form>

</div>

<?php include("admin_footer.php"); ?>
