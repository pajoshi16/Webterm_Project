<?php 
include("includes/header.php");
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}

// TEMP product data (replace with DB later)
$products = [
    1 => ["name" => "Gaming Laptop", "price" => 1499],
    2 => ["name" => "RTX 4080", "price" => 999],
    3 => ["name" => "Mechanical Keyboard", "price" => 149],
    4 => ["name" => "Gaming Headset", "price" => 89],
    5 => ["name" => "Wireless Mouse", "price" => 49],
    6 => ["name" => "RGB Headset Stand", "price" => 39],
];

// STOP if cart empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<div class='container mt-5 text-center'>
            <h3 class='text-info'>Your cart is empty.</h3>
          </div>";
    include("includes/footer.php");
    exit();
}

// Calculate total
$grandTotal = 0;
foreach ($_SESSION["cart"] as $id => $qty) {
    $grandTotal += $products[$id]["price"] * $qty;
}

// PLACE ORDER
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    include("includes/db.php");

    $user_id = $_SESSION["user"]["id"];  // FIXED ✔
    $name = $_POST["full_name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $address = $_POST["address"];
    $city = $_POST["city"];
    $postal = $_POST["postal"];
    $province = $_POST["province"];
    $country = $_POST["country"];

    // Insert order
    $sql = "INSERT INTO orders (user_id, total_price, order_date)
            VALUES ($user_id, $grandTotal, NOW())";

    mysqli_query($conn, $sql);
    $order_id = mysqli_insert_id($conn);

    // Insert items
    foreach ($_SESSION["cart"] as $id => $qty) {
        $price_each = $products[$id]["price"];

        $sql2 = "INSERT INTO order_items (order_id, product_id, quantity, price_each)
                VALUES ($order_id, $id, $qty, $price_each)";

        mysqli_query($conn, $sql2);
    }

    // Clear cart
    $_SESSION["cart"] = [];

    header("Location: success.php");
    exit();
}
?>

<div class="container mt-4">

    <h2 class="text-info fw-bold mb-4" style="text-shadow:0px 0px 12px #00a3ff;">
        Checkout
    </h2>

    <div class="row">

        <!-- ORDER SUMMARY -->
        <div class="col-lg-5 mb-4">
            <div class="p-3" style="background:#111; border-radius:10px; border:1px solid #0f2a3a;">
                
                <h4 class="text-info mb-3">Order Summary</h4>

                <ul class="list-group">
                    <?php foreach ($_SESSION["cart"] as $id => $qty) { ?>
                        <li class="list-group-item d-flex justify-content-between bg-dark text-light">
                            <span><?= $products[$id]["name"] ?> (x<?= $qty ?>)</span>
                            <strong>$<?= $products[$id]["price"] * $qty ?></strong>
                        </li>
                    <?php } ?>
                </ul>

                <h4 class="text-info text-end mt-3">Total: $<?= $grandTotal ?></h4>
            </div>
        </div>

        <!-- CHECKOUT FORM -->
        <div class="col-lg-7">
            <div class="p-3" style="background:#111; border-radius:10px; border:1px solid #0f2a3a;">

                <h4 class="text-info mb-3">Shipping Details</h4>

                <form method="POST">

                    <label class="text-light">Full Name</label>
                    <input type="text" name="full_name" class="form-control mb-3" required>

                    <label class="text-light">Email</label>
                    <input type="email" name="email" class="form-control mb-3" required>

                    <label class="text-light">Phone Number</label>
                    <input type="text" name="phone" class="form-control mb-3" required>

                    <label class="text-light">Address</label>
                    <input type="text" name="address" class="form-control mb-3" required>

                    <div class="row">
                        <div class="col-md-6">
                            <label class="text-light">City</label>
                            <input type="text" name="city" class="form-control mb-3" required>
                        </div>
                        <div class="col-md-6">
                            <label class="text-light">Postal Code</label>
                            <input type="text" name="postal" class="form-control mb-3" required>
                        </div>
                    </div>

                    <label class="text-light">Province / State</label>
                    <input type="text" name="province" class="form-control mb-3" required>

                    <label class="text-light">Country</label>
                    <input type="text" name="country" class="form-control mb-4" required>

                    <button class="btn btn-tech w-100 py-2">
                        Place Order
                    </button>

                </form>

            </div>
        </div>

    </div>

</div>

<?php include("includes/footer.php"); ?>
