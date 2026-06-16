<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Watchlist</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">

<div class="container mt-5">
    <h2>⭐ My Watchlist</h2>
    <p>Watchlist feature coming soon...</p>

    <a href="dashboard.php" class="btn btn-primary">
        Back to Dashboard
    </a>
</div>

</body>
</html>