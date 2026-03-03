<?php
session_start();
 
// If already logged in, redirect to index
if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
 
$error = "";
 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
 
    $username = $_POST['username'];
    $password = $_POST['password'];
 
    // Static admin login
    if ($username === "seth30decena" && $password === "12345") {
 
        $_SESSION['username'] = "Seth";
        header("Location: index.php");
        exit();
 
    } else {
        $error = "Invalid username or password!";
    }
}
?>
 
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-body">

<div class="login-wrapper">

    <div class="login-card">

        <h2>Admin Login</h2>
        <p class="login-sub">Booking Management System</p>

        <?php if ($error != ""): ?>
            <p class="login-error"><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="POST" class="login-form">

            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <button type="submit" class="btn-login">Login</button>

        </form>

    </div>

</div>

</body>
</html>