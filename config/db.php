<?php

// Database Configuration
$host = "localhost";
$user = "root";
$password = "";
$database = "stock_market";

// Connection Create
$conn = mysqli_connect($host, $user, $password, $database);

// Check Connection
if (!$conn) {
    die("❌ Database Connection Failed: " . mysqli_connect_error());
}

// Optional: Set UTF-8 (good practice)
mysqli_set_charset($conn, "utf8");

?>