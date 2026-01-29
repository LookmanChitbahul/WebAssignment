<?php
include '../db_connect.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Create a log file for debugging
$log_file = 'test_drive_log.txt';
$log_message = "\n\n=== Test Drive Submission at " . date('Y-m-d H:i:s') . " ===\n";

// Set header for JSON response if requested
$is_ajax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
if ($is_ajax) {
    ob_start(); // Buffer any accidental output
    header('Content-Type: application/json');
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Log POST data
    $log_message .= "POST Data Received:\n" . print_r($_POST, true) . "\n";

    // Get and validate input
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $date = $_POST['date'] ?? '';
    $time = $_POST['time'] ?? '';

    $log_message .= "Processed Data:\n";
    $log_message .= "- Fullname: $fullname\n";
    $log_message .= "- Email: $email\n";
    $log_message .= "- Phone: $phone\n";
    $log_message .= "- Date: $date\n";
    $log_message .= "- Time: $time\n";

    // Validation
    $errors = [];
    if (empty($fullname))
        $errors[] = "Full name is required";
    if (empty($email))
        $errors[] = "Email is required";
    if (empty($phone))
        $errors[] = "Phone is required";
    if (empty($date))
        $errors[] = "Date is required";
    if (empty($time))
        $errors[] = "Time is required";

    if (!empty($errors)) {
        $message = "Validation errors: " . implode(", ", $errors);
        $log_message .= "VALIDATION FAILED: $message\n";
        file_put_contents($log_file, $log_message, FILE_APPEND);

        if ($is_ajax) {
            echo json_encode(['success' => false, 'message' => $message]);
        } else {
            echo $message;
        }
        exit;
    }

    // Check database connection
    $log_message .= "Database Connection: " . ($conn ? "OK" : "FAILED") . "\n";
    $log_message .= "Database Name: " . $conn->query("SELECT DATABASE()")->fetch_row()[0] . "\n";

    // Prepare and execute
    $sql = "INSERT INTO bmw_testdrive (fullname, email, phone, test_date, test_time) 
            VALUES (?, ?, ?, ?, ?)";

    $log_message .= "SQL Query: $sql\n";
    log_query($sql); // Log the query attempt

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        $message = "Database error: " . $conn->error;
        $log_message .= "PREPARE FAILED: $message\n";
        file_put_contents($log_file, $log_message, FILE_APPEND);

        if ($is_ajax) {
            echo json_encode(['success' => false, 'message' => $message]);
        } else {
            echo $message;
        }
        exit;
    }

    $stmt->bind_param("sssss", $fullname, $email, $phone, $date, $time);

    if ($stmt->execute()) {
        $insert_id = $stmt->insert_id;
        $log_message .= "INSERT SUCCESS! ID: $insert_id\n";

        // Verify the insert
        $verify = $conn->query("SELECT * FROM bmw_testdrive WHERE id = $insert_id");
        if ($verify && $verify->num_rows > 0) {
            $log_message .= "VERIFICATION: Record found in database\n";
            $row = $verify->fetch_assoc();
            $log_message .= "Verified Data: " . print_r($row, true) . "\n";
        } else {
            $log_message .= "WARNING: Record NOT found after insert!\n";
        }

        // Check total count
        $count = $conn->query("SELECT COUNT(*) as total FROM bmw_testdrive")->fetch_assoc();
        $log_message .= "Total records in table: " . $count['total'] . "\n";

        file_put_contents($log_file, $log_message, FILE_APPEND);

        $message = "Test drive request submitted successfully! Booking ID: " . $insert_id;
        if ($is_ajax) {
            echo json_encode(['success' => true, 'message' => $message, 'id' => $insert_id]);
        } else {
            echo "<div style='color: green; padding: 20px; background: #d4edda; border: 1px solid #c3e6cb; border-radius: 5px;'>";
            echo "<h3>✅ Success!</h3>";
            echo "<p>" . $message . "</p>";
            echo "<p><strong>Debug Info:</strong></p>";
            echo "<ul>";
            echo "<li>Database: rental_cars</li>";
            echo "<li>Table: bmw_testdrive</li>";
            echo "<li>Insert ID: " . $insert_id . "</li>";
            echo "<li>Total Records: " . $count['total'] . "</li>";
            echo "</ul>";
            echo "<p><a href='../view_data.php' target='_blank'>View All Submissions</a></p>";
            echo "<p><a href='javascript:history.back()'>← Go Back</a></p>";
            echo "</div>";
        }
    } else {
        $message = "Error: " . $stmt->error;
        $log_message .= "EXECUTE FAILED: $message\n";
        file_put_contents($log_file, $log_message, FILE_APPEND);

        if ($is_ajax) {
            echo json_encode(['success' => false, 'message' => $message]);
        } else {
            echo "<div style='color: red; padding: 20px; background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 5px;'>";
            echo "<h3>❌ Error!</h3>";
            echo "<p>" . $message . "</p>";
            echo "<p><a href='javascript:history.back()'>← Go Back</a></p>";
            echo "</div>";
        }
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request method. Please submit the form.";
}
?>