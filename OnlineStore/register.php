<?php
include("includes/header.php");
require_once "includes/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
    $stmt = mysqli_stmt_init($conn);

    if (mysqli_stmt_prepare($stmt, $sql)) {
        mysqli_stmt_bind_param($stmt, "sss", $name, $email, $password);
        mysqli_stmt_execute($stmt);

        header("Location: login.php");
        exit;
    }
}
?>

<div class="container mt-5" style="max-width:450px;">
    <h2 class="text-info fw-bold text-center mb-4">Register</h2>

    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" class="form-control mb-3" required>
        <input type="email" name="email" placeholder="Email" class="form-control mb-3" required>
        <input type="password" name="password" placeholder="Password" class="form-control mb-3" required>

        <button class="btn btn-tech w-100">Register</button>
    </form>
</div>

<?php include("includes/footer.php"); ?>
