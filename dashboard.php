<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_name = $_SESSION['user_name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TradeX Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#0f172a;
            color:white;
            font-family:Arial;
        }

        .sidebar{
            width:250px;
            height:100vh;
            position:fixed;
            background:#111827;
            padding:20px;
        }

        .main{
            margin-left:250px;
            padding:20px;
        }

        .card-box{
            background:#1e293b;
            padding:20px;
            border-radius:15px;
            transition:0.3s;
        }

        .card-box:hover{
            transform:translateY(-5px);
            box-shadow:0 0 20px rgba(59,130,246,0.5);
        }

        .btn-logout{
            background:red;
            color:white;
            border:none;
            padding:8px 15px;
            border-radius:10px;
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h3>📈 TradeX</h3>
    <hr>
    <p>👤 <?php echo $user_name; ?></p>
    <a href="dashboard.php" class="d-block text-white mb-2">Dashboard</a>
    <a href="portfolio.php" class="d-block text-white mb-2">Portfolio</a>
    <a href="buy.php" class="d-block text-white mb-2">🛒 Buy Stock</a>
    <a href="watchlist.php" class="d-block text-white mb-2">Watchlist</a>

    <a href="logout.php" class="btn btn-logout mt-3">Logout</a>
</div>

<!-- Main Content -->
<div class="main">
    <h2>Welcome, <?php echo $user_name; ?> 👋</h2>
    <p>Virtual Balance: <b>₹10,00,000</b></p>
    <div class="row g-4 mt-3">
        <div class="col-md-4">
            <div class="card-box">
                <h5>📊 Portfolio Value</h5>
                <h3>₹0</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-box">
                <h5>💰 Profit/Loss</h5>
                <h3 class="text-success">+₹0</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-box">
                <h5>⭐ Watchlist</h5>
                <h3>0 Stocks</h3>
            </div>
        </div>
    </div>
    <div class="card-box mt-4">
        <h4>📈 Market Overview</h4>
        <p>Top stocks will appear here...</p>
    </div>
</div>
</body>
</html>