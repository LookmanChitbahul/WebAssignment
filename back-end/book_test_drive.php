<?php
session_start();
require '../db_connect.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

// Get form data with flexible field names
$name = trim($_POST['fullname'] ?? $_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$model = trim($_POST['model'] ?? 'BMW Model');
$date = $_POST['date'] ?? $_POST['td_date'] ?? '';
$time = $_POST['time'] ?? $_POST['td_time'] ?? '';
$brand = strtolower(trim($_POST['brand'] ?? 'bmw'));

// Validate required fields
if (empty($name) || empty($email) || empty($phone) || empty($date) || empty($time)) {
    echo json_encode(['success' => false, 'message' => 'All required fields must be filled.']);
    exit;
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email format.']);
    exit;
}

// Validate phone
if (!preg_match('/^\+?[0-9\s\-]{7,15}$/', $phone)) {
    echo json_encode(['success' => false, 'message' => 'Invalid phone number.']);
    exit;
}

// Validate date
if (strtotime($date) < strtotime('today')) {
    echo json_encode(['success' => false, 'message' => 'Date must be in the future.']);
    exit;
}

// Validate time format
if (!preg_match('/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/', $time)) {
    echo json_encode(['success' => false, 'message' => 'Invalid time format.']);
    exit;
}

// Insert test drive booking
$sql = "INSERT INTO test_drive (brand, name, email, phone, model, date, time, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
log_query($sql);

$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
    exit;
}
$stmt->bind_param("sssssss", $brand, $name, $email, $phone, $model, $date, $time);

if ($stmt->execute()) {
    // BACKUP: If it's a BMW or Porsche, also try to put it in their specific table
    if ($brand === 'bmw') {
        $sql2 = "INSERT INTO bmw_testdrive (fullname, email, phone, test_date, test_time) VALUES (?, ?, ?, ?, ?)";
        log_query($sql2);
        $stmt2 = $conn->prepare($sql2);
        if ($stmt2) {
            $stmt2->bind_param("sssss", $name, $email, $phone, $date, $time);
            $stmt2->execute();
            $stmt2->close();
        }
    } elseif ($brand === 'porsche') {
        $sql2 = "INSERT INTO porsche_testdrive (fullname, email, phone, test_date, test_time) VALUES (?, ?, ?, ?, ?)";
        log_query($sql2);
        $stmt2 = $conn->prepare($sql2);
        if ($stmt2) {
            $stmt2->bind_param("sssss", $name, $email, $phone, $date, $time);
            $stmt2->execute();
            $stmt2->close();
        }
    } elseif ($brand === 'mclaren') {
        $sql2 = "INSERT INTO mclaren_testdrive (fullname, email, phone, test_date, test_time) VALUES (?, ?, ?, ?, ?)";
        log_query($sql2);
        $stmt2 = $conn->prepare($sql2);
        if ($stmt2) {
            $stmt2->bind_param("sssss", $name, $email, $phone, $date, $time);
            $stmt2->execute();
            $stmt2->close();
        }
    } elseif ($brand === 'rollsroyce') {
        $sql2 = "INSERT INTO rollsroyce_testdrive (fullname, email, phone, test_date, test_time) VALUES (?, ?, ?, ?, ?)";
        log_query($sql2);
        $stmt2 = $conn->prepare($sql2);
        if ($stmt2) {
            $stmt2->bind_param("sssss", $name, $email, $phone, $date, $time);
            $stmt2->execute();
            $stmt2->close();
        }
    }
    echo json_encode(['success' => true, 'message' => 'Test drive booked successfully.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Booking failed: ' . $stmt->error]);
}
$stmt->close();
$conn->close();
?>