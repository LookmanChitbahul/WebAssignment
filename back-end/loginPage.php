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
    require '../db_connect.php';
    $error = '';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        // Validate inputs
        if (empty($email) || empty($password)) {
            $error = "Email and password are required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Invalid email format.";
        } else {
            // Query database
            $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
            if ($stmt) {
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    $user = $result->fetch_assoc();
                    // Verify password
                    if (password_verify($password, $user['password'])) {
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['user'] = $user['name'];
                        $_SESSION['email'] = $email;
                        header("Location: ../index.html");
                        exit();
                    } else {
                        $error = "Invalid email or password.";
                    }
                } else {
                    $error = "Invalid email or password.";
                }
                $stmt->close();
            } else {
                $error = "Database error: " . $conn->error;
            }
        }
        $conn->close();
    }
    ?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <title>Sign In - Car Rental</title>
        <link rel="stylesheet" href="Login.css">
        <link rel="icon" type="image/x-icon" href="logo.png">
    </head>

    <body>

        <div class="container-1">
            <div class="left-box">
                <p id="left-text">Hi<br>Welcome Back!</p>
            </div>

            <div class="sign-box">
                <div class="form-content">
                    <form method="POST" action="loginPage.php" id="form-1">
                        <h1 id="h1">Sign In</h1>

                        <?php if ($error): ?>
                            <p style="color: red; font-size: 0.9rem;"><?= htmlspecialchars($error) ?></p>
                        <?php endif; ?>

                        <label for="email-box">Email</label>
                        <input id="email-box" name="email" type="email" placeholder="e.g. email@gmail.com" required><br>

                        <label for="password-box">Password</label>
                        <input id="password-box" name="password" type="password" placeholder="Enter Password"
                            required><br>

                        <button class="signup-btn" type="submit">
                            Log in <span class="arrow"></span>
                        </button><br>

                        <p style="margin-top: 10px;">
                            Don't have an account yet?
                            <a id="reference" href="registerPage.php">Register now!</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>

    </body>

    </html>