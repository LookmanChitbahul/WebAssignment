<?php
// Central database connection file
$host = 'localhost';
$user = 'root'; // Default XAMPP user
$password = ''; // Default XAMPP password (leave empty)
$dbname = 'car_website';

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Database connection failed.']));
}
?>