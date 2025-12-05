<?php 
include("includes/header.php");
require_once "includes/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    // ADMIN LOGIN
    if ($email === "admin@techstore.com" && $password === "admin123") {
        $_SESSION["admin_logged_in"] = true;
        header("Location: admin/index.php");
        exit;
    }

    // CUSTOMER LOGIN
    $sql = "SELECT * FROM users WHERE email=? AND password=?";
    $stmt = mysqli_stmt_init($conn);

    if (mysqli_stmt_prepare($stmt, $sql)) {
        mysqli_stmt_bind_param($stmt, "ss", $email, $password);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) === 1) {
            $user = mysqli_fetch_assoc($result);

            // FIXED SESSION FORMAT
            $_SESSION["user"] = [
                "id"    => $user["id"],
                "name"  => $user["name"],
                "email" => $user["email"]
            ];

            header("Location: index.php");
            exit;
        } else {
            $error = "Invalid email or password";
        }
    }
}
?>

<div class="container mt-5" style="max-width:450px;">
    <h2 class="text-info fw-bold text-center mb-4">Login</h2>

    <?php if (!empty($error)) { ?>
        <p class="text-danger text-center mb-3"><?= $error ?></p>
    <?php } ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Email" class="form-control mb-3" required>
        <input type="password" name="password" placeholder="Password" class="form-control mb-3" required>
        <button class="btn btn-tech w-100">Login</button>
    </form>

    <div class="text-center mt-3">
        <a href="register.php" class="text-info">Create an Account</a>
    </div>
</div>

<?php include("includes/footer.php"); ?>
