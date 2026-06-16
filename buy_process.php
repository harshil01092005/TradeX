<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stock_id = $_POST['stock_id'];
$quantity = $_POST['quantity'];

// Stock price
$stock_query = "SELECT * FROM stocks WHERE id='$stock_id'";
$stock_result = mysqli_query($conn, $stock_query);
$stock = mysqli_fetch_assoc($stock_result);

$price = $stock['price'];
$total = $price * $quantity;

// User balance
$user_query = "SELECT balance FROM users WHERE id='$user_id'";
$user_result = mysqli_query($conn, $user_query);
$user = mysqli_fetch_assoc($user_result);

if ($user['balance'] >= $total) {

    // Balance update
    mysqli_query($conn, "UPDATE users
                         SET balance = balance - $total
                         WHERE id='$user_id'");

    // Portfolio
    mysqli_query($conn, "INSERT INTO portfolio
    (user_id, stock_id, quantity, buy_price)
    VALUES
    ('$user_id','$stock_id','$quantity','$price')");

    // Transaction
    mysqli_query($conn, "INSERT INTO transactions
    (user_id, stock_id, transaction_type, quantity, price)
    VALUES
    ('$user_id','$stock_id','BUY','$quantity','$price')");

    header("Location: portfolio.php");
    exit();

} else {

    echo "<h2 style='color:red;text-align:center;margin-top:100px;'>
    Insufficient Balance!
    </h2>";
}
?>