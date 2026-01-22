<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    
    // Validate email
    if (empty($email)) {
        echo json_encode(['success' => false, 'message' => 'Email is required.']);
        exit;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
        exit;
    }
    
    
    
    echo json_encode(['success' => true, 'message' => 'You have been subscribed successfully.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>


// Process the subscription (save to database, add to mailing list, etc.)
    // For now, we'll just simulate a successful subscription
    
    // In a real application, you would:
    // 1. Add the email to your mailing list (Mailchimp, etc.)
    // 2. Save to a database for future reference
    // 3. Send a confirmation email