<?php
include("config/db.php");
if (isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Password Hash (IMPORTANT SECURITY)
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Check email already exists
    $check = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {
        $error = "Email already exists!";
    } else {

        // Insert user
        $query = "INSERT INTO users (name, email, password) 
                  VALUES ('$name', '$email', '$hashedPassword')";

        if (mysqli_query($conn, $query)) {
            $success = "Registration successful! You can login now.";
        } else {
            $error = "Something went wrong!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TradeX Register</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:linear-gradient(135deg,#0f172a,#1e3a8a);
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }
        .card-box{
            width:420px;
            background:rgba(255,255,255,0.08);
            padding:30px;
            border-radius:20px;
            color:white;
            backdrop-filter:blur(10px);
        }
    </style>
</head>
<body>
<div class="card-box">
    <h2 class="text-center mb-3">📈 Register</h2>
    <?php if(isset($error)) { ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php } ?>
    <?php if(isset($success)) { ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php } ?>
    <form method="POST">
        <input type="text" name="name" class="form-control mb-2" placeholder="Full Name" required>
        <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
        <button type="submit" name="register" class="btn btn-primary w-100">
            Register
        </button>
    </form>
    <p class="text-center mt-3">
        Already have account? <a href="login.php">Login</a>
    </p>
</div>
</body>
</html>