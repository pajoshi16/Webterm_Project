<?php 
include("includes/header.php");
require_once "includes/db.php";

// Fetch all products
$query = "SELECT * FROM products ORDER BY id ASC";
$result = mysqli_query($conn, $query);
?>

<div class="container mt-5">
    <h2 class="text-center text-info fw-bold mb-4"
        style="text-shadow:0px 0px 10px #00bfff;">
        Products
    </h2>

    <div class="row">

        <?php while ($p = mysqli_fetch_assoc($result)) { ?>
        
        <div class="col-md-3 mb-4">
            <div class="card bg-dark text-light shadow-sm border-0"
                 style="border-radius: 10px;">
                
                <img src="<?= $p['image_url'] ?>" 
                     class="card-img-top"
                     style="height:200px; object-fit:cover; border-radius: 10px 10px 0 0;">
                
                <div class="card-body">
                    <h5 class="card-title text-info"><?= $p['name'] ?></h5>
                    <p class="card-text">$<?= number_format($p['price'], 2) ?></p>

                    <a href="product.php?id=<?= $p['id'] ?>"
                       class="btn btn-tech w-100 mt-2">
                       View Details
                    </a>
                </div>
            </div>
        </div>

        <?php } ?>

    </div>
</div>

<?php include("includes/footer.php"); ?>
