<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$stocks = mysqli_query($conn, "SELECT * FROM stocks");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Buy Stock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">

<div class="container mt-5">
    <h2>🛒 Buy Stock</h2>

    <form action="buy_process.php" method="POST">

        <label class="form-label">Select Stock</label>
        <select name="stock_id" class="form-select mb-3" required>

            <?php while($stock = mysqli_fetch_assoc($stocks)){ ?>

                <option value="<?php echo $stock['id']; ?>">
                    <?php echo $stock['symbol']; ?>
                    - ₹<?php echo $stock['price']; ?>
                </option>

            <?php } ?>

        </select>

        <label class="form-label">Quantity</label>
        <input type="number" name="quantity" class="form-control mb-3" min="1" required>

        <button type="submit" class="btn btn-success">
            Buy Stock
        </button>

    </form>

    <a href="dashboard.php" class="btn btn-secondary mt-3">
        Back
    </a>

</div>

</body>
</html>