<?php 
include("admin_header.php"); 
include("admin_sidebar.php"); 
include("../includes/db.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $desc = $_POST["description"];
    $price = $_POST["price"];
    $img = $_POST["image_url"];
    $category = $_POST["category"];
    $stock = $_POST["stock"];

    $sql = "INSERT INTO products (name, description, price, image_url, category, stock)
            VALUES ('$name', '$desc', '$price', '$img', '$category', '$stock')";

    if (mysqli_query($conn, $sql)) {
        $message = "<div class='alert alert-success'>Product added successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Failed to add product.</div>";
    }
}
?>

<div class="content">

    <h2 class="text-info fw-bold mb-4">Add Product</h2>

    <?= $message ?>

    <form method="POST">

        <label class="text-light">Product Name</label>
        <input type="text" name="name" class="form-control mb-3" required>

        <label class="text-light">Description</label>
        <textarea name="description" class="form-control mb-3" required></textarea>

        <label class="text-light">Price</label>
        <input type="number" name="price" class="form-control mb-3" required>

        <label class="text-light">Image URL</label>
        <input type="text" name="image_url" class="form-control mb-3" required>

        <label class="text-light">Category</label>
        <input type="text" name="category" class="form-control mb-3" required>

        <label class="text-light">Stock</label>
        <input type="number" name="stock" class="form-control mb-3" required>

        <button class="btn btn-tech w-100">Add Product</button>

    </form>

</div>

<?php include("admin_footer.php"); ?>
