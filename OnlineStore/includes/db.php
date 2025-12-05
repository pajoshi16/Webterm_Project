<?php
// DATABASE CONNECTION FOR ONLINESTORE PROJECT

$host = "localhost";
$user = "root";       // default for XAMPP
$pass = "";           // default (empty)
$db   = "onlinestore_db";   // your database name

$conn = mysqli_connect($host, $user, $pass, $db);

// CHECK CONNECTION
if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}
?>
