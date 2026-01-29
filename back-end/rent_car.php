<?php
session_start();
require '../db_connect.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

// Get form data
$name = trim($_POST['fullname'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$model = trim($_POST['model'] ?? '');
$color = trim($_POST['color'] ?? '');
$from_date = $_POST['start_Date'] ?? $_POST['from_date'] ?? '';
$to_date = $_POST['end_Date'] ?? $_POST['to_date'] ?? '';
$notes = trim($_POST['requests'] ?? $_POST['notes'] ?? '');
$brand = strtolower(trim($_POST['brand'] ?? 'bmw'));

// Validate required fields
if (empty($name) || empty($email) || empty($phone) || empty($model) || empty($color) || empty($from_date) || empty($to_date)) {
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

// Validate dates
if (strtotime($from_date) >= strtotime($to_date)) {
    echo json_encode(['success' => false, 'message' => 'Start date must be before end date.']);
    exit;
}

if (strtotime($from_date) < strtotime('today')) {
    echo json_encode(['success' => false, 'message' => 'Start date must be in the future.']);
    exit;
}

// Insert rental request
$sql = "INSERT INTO rental_requests (brand, name, email, phone, model, color, from_date, to_date, notes, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
log_query($sql);

$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
    exit;
}
$stmt->bind_param("sssssssss", $brand, $name, $email, $phone, $model, $color, $from_date, $to_date, $notes);

if ($stmt->execute()) {
    // BACKUP: If it's a BMW or Porsche, also try to put it in their specific table
    if ($brand === 'bmw') {
        $sql2 = "INSERT INTO bmwreservations (fullname, email, phone, model, color, start_date, end_date, requests) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        log_query($sql2);
        $stmt2 = $conn->prepare($sql2);
        if ($stmt2) {
            $stmt2->bind_param("ssssssss", $name, $email, $phone, $model, $color, $from_date, $to_date, $notes);
            $stmt2->execute();
            $stmt2->close();
        }
    } elseif ($brand === 'porsche') {
        $sql2 = "INSERT INTO porschereservations (fullname, email, phone, model, color, start_date, end_date, requests) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        log_query($sql2);
        $stmt2 = $conn->prepare($sql2);
        if ($stmt2) {
            $stmt2->bind_param("ssssssss", $name, $email, $phone, $model, $color, $from_date, $to_date, $notes);
            $stmt2->execute();
            $stmt2->close();
        }
    } elseif ($brand === 'mclaren') {
        $sql2 = "INSERT INTO mclarenreservations (fullname, email, phone, model, color, start_date, end_date, requests) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        log_query($sql2);
        $stmt2 = $conn->prepare($sql2);
        if ($stmt2) {
            $stmt2->bind_param("ssssssss", $name, $email, $phone, $model, $color, $from_date, $to_date, $notes);
            $stmt2->execute();
            $stmt2->close();
        }
    } elseif ($brand === 'rollsroyce') {
        $sql2 = "INSERT INTO rollsroycereservations (fullname, email, phone, model, color, start_date, end_date, requests) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        log_query($sql2);
        $stmt2 = $conn->prepare($sql2);
        if ($stmt2) {
            $stmt2->bind_param("ssssssss", $name, $email, $phone, $model, $color, $from_date, $to_date, $notes);
            $stmt2->execute();
            $stmt2->close();
        }
    }
    echo json_encode(['success' => true, 'message' => 'Rental request submitted successfully.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Submission failed: ' . $stmt->error]);
}
$stmt->close();
$conn->close();
?>