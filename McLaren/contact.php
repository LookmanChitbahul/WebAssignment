<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = filter_var($_POST['user_name'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['user_email'], FILTER_SANITIZE_EMAIL);
    $message = filter_var($_POST['message'], FILTER_SANITIZE_STRING);
    
    // Validate inputs
    if (empty($name) || empty($email) || empty($message)) {
        echo json_encode(['success' => false, 'message' => 'All fields are required.']);
        exit;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
        exit;
    }
    
    // Process the contact form (send email, save to database, etc.)
    // For now, we'll just simulate a successful submission
    
    // In a real application, you would:
    // 1. Send an email to the site owner
    // 2. Possibly save to a database
    // 3. Send a confirmation email to the user
    
    echo json_encode(['success' => true, 'message' => 'Your message has been sent successfully.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>