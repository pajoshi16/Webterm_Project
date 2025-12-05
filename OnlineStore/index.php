<?php 
include("includes/header.php"); 
require_once "includes/db.php";
?>

<style>
/* Banner Fix */
.banner-container {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
    overflow: hidden;
    margin-top: 40px; 
}

.banner-container img {
    width: 90%;
    max-width: 1400px;
    border-radius: 12px;
    display: block;
}

/* Section Titles */
.section-title {
    text-align: center;
    font-size: 32px;
    font-weight: 700;
    color: #00c8ff;
    text-shadow: 0px 0px 12px #00c8ff;
    margin-top: 50px;
    margin-bottom: 40px;
}

/* Product Cards */
.product-card {
    background: #0b1a24;
    border-radius: 10px;
    padding: 0;
    overflow: hidden;
    width: 100%;
    transition: 0.3s;
    border: 1px solid #123344;
}

.product-card:hover {
    transform: translateY(-6px);
    box-shadow: 0px 0px 18px #00c3ff8a;
}

.product-card img {
    width: 100%;
    height: 230px;
    object-fit: cover;
}

.product-info {
    padding: 18px;
    color: #fff;
}

.btn-details {
    background: #00aaff;
    border: none;
    width: 100%;
    padding: 10px;
    border-radius: 6px;
    font-weight: 600;
    margin-top: 10px;
}

.btn-details:hover {
    background: #0094dd;
}
</style>


<!-- Banner -->
<div class="banner-container">
    <img src="images/banner.jpg" alt="Banner">
</div>


<!-- Featured Products -->
<h2 class="section-title">Featured Products</h2>

<div class="container">
    <div class="row justify-content-center">

        <!-- Product 1 -->
        <div class="col-md-4 mb-4">
            <div class="product-card">
                <img src="images/laptop.jpg" alt="">
                <div class="product-info">
                    <h5>Gaming Laptop</h5>
                    <p>$1499</p>
                    <a href="product.php?id=1" class="btn btn-details">View Details</a>
                </div>
            </div>
        </div>

        <!-- Product 2 -->
        <div class="col-md-4 mb-4">
            <div class="product-card">
                <img src="images/gpu.jpg" alt="">
                <div class="product-info">
                    <h5>Nvidia RTX 4080</h5>
                    <p>$999</p>
                    <a href="product.php?id=2" class="btn btn-details">View Details</a>
                </div>
            </div>
        </div>

        <!-- Product 3 -->
        <div class="col-md-4 mb-4">
            <div class="product-card">
                <img src="images/keyboard.jpg" alt="">
                <div class="product-info">
                    <h5>Mechanical Keyboard</h5>
                    <p>$149</p>
                    <a href="product.php?id=3" class="btn btn-details">View Details</a>
                </div>
            </div>
        </div>

    </div>
</div>


<?php include("includes/footer.php"); ?>
