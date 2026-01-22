<?php
session_start();
$hostName = "localhost";
$dbUser = "root";
$dbPassword = "";
$dbName = "car_website";
// Connect to database
$conn = mysqli_connect($hostName, $dbUser, $dbPassword, $dbName);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Sanitize inputs
    $name = trim($_POST["fullname"]);
    $email = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
    $password = $_POST["Password"];
    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    // Prepare SQL statement
    $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sss", $name, $email, $hashedPassword);
        if (mysqli_stmt_execute($stmt)) {
            echo "✅ Account created successfully!";
        } else {
            echo "❌ Error: " . mysqli_stmt_error($stmt);
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "❌ SQL preparation failed: " . mysqli_error($conn);
    }
}
mysqli_close($conn);
?>



