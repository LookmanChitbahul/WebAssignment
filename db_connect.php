<?php
// db_connect.php
$servername = "127.0.0.1";
$username = "root";   // default XAMPP user
$password = "";       // default XAMPP password is empty
$dbname = "rental_cars"; // database name
$port = 3307;         // MySQL port from my.ini (default is 3306, but yours is 3307)

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Create connection with custom port
$conn = new mysqli($servername, $username, $password, $dbname, $port);

// --- QUERY LOGGING SYSTEM ---
function log_query($sql)
{
    $log_file = dirname(__FILE__) . '/sql_debug.log';
    $msg = "[" . date('Y-m-d H:i:s') . "] REQUEST_URI: " . $_SERVER['REQUEST_URI'] . "\nSQL: $sql\n";
    file_put_contents($log_file, $msg, FILE_APPEND);
}

// Check connection
if ($conn->connect_error) {
    $error_msg = "[" . date('Y-m-d H:i:s') . "] CONNECTION ERROR: " . $conn->connect_error . "\n";
    file_put_contents(dirname(__FILE__) . '/sql_debug.log', $error_msg, FILE_APPEND);
    die("Connection failed: " . $conn->connect_error . "<br>Error Code: " . $conn->connect_errno . "<br>Please ensure XAMPP MySQL is running on port " . $port);
}

// Log successful connection
log_query("--- Database Connection Established ---");

// Set charset to utf8mb4 for better compatibility
$conn->set_charset("utf8mb4");
?>