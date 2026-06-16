<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$query = "SELECT portfolio.id, stocks.symbol, stocks.company_name,
            portfolio.quantity,
            portfolio.buy_price,
            (portfolio.quantity * portfolio.buy_price) AS total
          FROM portfolio
          INNER JOIN stocks
          ON portfolio.stock_id = stocks.id
          WHERE portfolio.user_id = '$user_id'";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Portfolio</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#0f172a;
}

.card{
    border-radius:15px;
}
</style>

</head>

<body>

<div class="container mt-5">

<h2 class="text-white mb-4">📈 My Portfolio</h2>

<table class="table table-dark table-striped table-hover">

<thead>
<tr>
<th>Symbol</th>
<th>Company</th>
<th>Quantity</th>
<th>Buy Price</th>
<th>Total Investment</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

?>

<tr>
<td><?php echo $row['symbol']; ?></td>
<td><?php echo $row['company_name']; ?></td>
<td><?php echo $row['quantity']; ?></td>
<td>₹<?php echo $row['buy_price']; ?></td>
<td>₹<?php echo $row['total']; ?></td>
<td>
<a href="sell.php?id=<?php echo $row['id']; ?>"class="btn btn-danger btn-sm">SELL</a>
</td>
</tr>

<?php

}

}else{

?>

<tr>
<td colspan="5" class="text-center">
No Stocks Found
</td>
</tr>

<?php
}
?>
</tbody>
</table>
</div>
</body>
</html>