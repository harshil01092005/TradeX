<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    header("Location: portfolio.php");
    exit();
}

$portfolio_id = $_GET['id'];

$query = "SELECT * FROM portfolio WHERE id='$portfolio_id' AND user_id='$user_id'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {

    $row = mysqli_fetch_assoc($result);

    $stock_id = $row['stock_id'];
    $quantity = $row['quantity'];
    $buy_price = $row['buy_price'];

    $total = $quantity * $buy_price;

    // Balance add
    mysqli_query($conn,
        "UPDATE users SET balance = balance + $total WHERE id='$user_id'");

    // Transaction save
    mysqli_query($conn,
        "INSERT INTO transactions
        (user_id, stock_id, transaction_type, quantity, price)
        VALUES
        ('$user_id','$stock_id','SELL','$quantity','$buy_price')");

    // Portfolio delete
    mysqli_query($conn,
        "DELETE FROM portfolio WHERE id='$portfolio_id'");
}

header("Location: portfolio.php");
exit();
?>