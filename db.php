<?php
// db.php
// Update values if your MySQL credentials are different
$servername = "localhost";
$username = "root";
$password = ""; // default XAMPP is empty
$dbname = "petcare";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
