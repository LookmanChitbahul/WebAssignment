<?php
session_start();
require 'db_connect.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

// Check if user is logged in (optional, but good for tracking)
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please log in to rent a car.']);
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$model = trim($_POST['model'] ?? '');
$color = trim($_POST['color'] ?? '');
$from_date = $_POST['from_date'] ?? '';
$to_date = $_POST['to_date'] ?? '';
$notes = trim($_POST['notes'] ?? '');
$brand = trim($_POST['brand'] ?? ''); // Passed from form (e.g., 'porsche')

if (empty($name) || empty($email) || empty($phone) || empty($model) || empty($color) || empty($from_date) || empty($to_date) || empty($brand)) {
    echo json_encode(['success' => false, 'message' => 'All required fields must be filled.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email format.']);
    exit;
}

if (!preg_match('/^\+?[0-9\s\-]{7,15}$/', $phone)) {
    echo json_encode(['success' => false, 'message' => 'Invalid phone number.']);
    exit;
}

if (strtotime($from_date) >= strtotime($to_date)) {
    echo json_encode(['success' => false, 'message' => 'From date must be before to date.']);
    exit;
}

// Insert rental request
$stmt = $conn->prepare("INSERT INTO rental_requests (brand, name, email, phone, model, color, from_date, to_date, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssssss", $brand, $name, $email, $phone, $model, $color, $from_date, $to_date, $notes);
if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Rental request submitted successfully.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Submission failed. Please try again.']);
}
$stmt->close();
$conn->close();
?>