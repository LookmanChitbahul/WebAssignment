<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign In - Car Rental</title>
    <link rel="stylesheet" href="Login.css">
    <link rel="icon" type="image/x-icon" href="logo.png">
</head>
<body>

<?php
session_start();
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Dummy credentials for demo (replace with DB query)
    $valid_email = "user@example.com";
    $valid_password = "secure123";

    if ($email === $valid_email && $password === $valid_password) {
        $_SESSION['user'] = $email;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid email or password.";
    }
}
?>

<div class="container-1">
    <div class="left-box">
        <p id="left-text">Hi<br>Welcome Back!</p>
    </div>

    <div class="sign-box">
        <div class="form-content">
            <form method="POST" action="login.php" id="form-1">
                <h1 id="h1">Sign In</h1>

                <?php if ($error): ?>
                    <p style="color: red; font-size: 0.9rem;"><?= htmlspecialchars($error) ?></p>
                <?php endif; ?>

                <label for="email-box">Email</label>
                <input id="email-box" name="email" type="email" placeholder="e.g. email@gmail.com" required><br>

                <label for="password-box">Password</label>
                <input id="password-box" name="password" type="password" placeholder="Enter Password" required><br>

                <button class="signup-btn" type="submit">
                    Log in <span class="arrow"></span>
                </button><br>

                <p style="margin-top: 10px;">
                    Don't have an account yet?
                    <a id="reference" href="Account.php">Register now!</a>
                </p>
            </form>
        </div>
    </div>
</div>

</body>
</html>