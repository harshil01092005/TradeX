<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TradeX</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-white">

<div class="container text-center mt-5">
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="#">
            📈 TradeX
        </a>
        <div>
            <a href="login.php" class="btn btn-outline-light me-2">
                Login
            </a>
            <a href="register.php" class="btn btn-primary">
                Register
            </a>
        </div>
    </div>
</nav>
<section class="hero container">
    <h1>
        Invest Smart <br>
        Trade Virtually
    </h1>
    <p>
        Practice stock trading with virtual money and build your portfolio.
    </p>
    <br>
    <a href="register.php" class="btn btn-custom">
        Start Trading
    </a>
</section>

<section class="container py-5">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card bg-dark text-white border-primary shadow p-4">
                <h3>📈 NIFTY 50</h3>
                <h2 class="text-success">+1.25%</h2>
                <p>Virtual Market Index</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-dark text-white border-success shadow p-4">
                <h3>💹 SENSEX</h3>
                <h2 class="text-success">+0.89%</h2>
                <p>Virtual Market Index</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-dark text-white border-danger shadow p-4">
                <h3>📊 BANK NIFTY</h3>
                <h2 class="text-danger">-0.42%</h2>
                <p>Virtual Market Index</p>
            </div>
        </div>
    </div>
</section>

<section class="container py-5">
    <div class="row">
        <div class="col-lg-6">
            <div class="card bg-dark text-white p-4">
                <h3 class="text-success mb-4">🚀 Top Gainers</h3>
                <div class="d-flex justify-content-between mb-3">
                    <span>RELIANCE</span>
                    <span class="text-success">+3.45%</span>
                </div>

                <div class="d-flex justify-content-between mb-3">
                    <span>TCS</span>
                    <span class="text-success">+2.87%</span>
                </div>

                <div class="d-flex justify-content-between">
                    <span>INFY</span>
                    <span class="text-success">+1.92%</span>
                </div>
            </div>
        </div>
        <div class="col-lg-6 mt-4 mt-lg-0">
            <div class="card bg-dark text-white p-4">
                <h3 class="text-danger mb-4">📉 Top Losers</h3>
                <div class="d-flex justify-content-between mb-3">
                    <span>HDFC</span>
                    <span class="text-danger">-2.15%</span>
                </div>

                <div class="d-flex justify-content-between mb-3">
                    <span>WIPRO</span>
                    <span class="text-danger">-1.80%</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span>SBIN</span>
                    <span class="text-danger">-1.25%</span>
                </div>
            </div>
        </div>
    </div>
</section>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>