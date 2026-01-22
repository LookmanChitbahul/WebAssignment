<?php
session_start();
require 'db_connect.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

// Check if user is logged in (optional)
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please log in to book a test drive.']);
    exit;
}

$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$model = trim($_POST['model'] ?? '');
$date = $_POST['date'] ?? '';
$time = $_POST['time'] ?? '';
$brand = trim($_POST['brand'] ?? ''); // Passed from form

if (empty($name) || empty($phone) || empty($model) || empty($date) || empty($time) || empty($brand)) {
    echo json_encode(['success' => false, 'message' => 'All required fields must be filled.']);
    exit;
}

if (!preg_match('/^\+?[0-9\s\-]{7,15}$/', $phone)) {
    echo json_encode(['success' => false, 'message' => 'Invalid phone number.']);
    exit;
}

if (strtotime($date) < time()) {
    echo json_encode(['success' => false, 'message' => 'Date must be in the future.']);
    exit;
}

// Insert test drive booking
$stmt = $conn->prepare("INSERT INTO test_drive (brand, name, phone, model, date, time) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssss", $brand, $name, $phone, $model, $date, $time);
if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Test drive booked successfully.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Booking failed. Please try again.']);
}
$stmt->close();
$conn->close();
?>