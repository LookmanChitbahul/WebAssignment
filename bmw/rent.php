<?php
include '../db_connect.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Create a log file for debugging
$log_file = 'rent_log.txt';
$log_message = "\n\n=== Rent Submission at " . date('Y-m-d H:i:s') . " ===\n";

// Set header for JSON response if requested
$is_ajax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
if ($is_ajax) {
    header('Content-Type: application/json');
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Log POST data
    $log_message .= "POST Data Received:\n" . print_r($_POST, true) . "\n";

    // Get and validate input
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $model = trim($_POST['model'] ?? '');
    $color = trim($_POST['color'] ?? '');
    $startDate = $_POST['start_Date'] ?? '';
    $endDate = $_POST['end_Date'] ?? '';
    $requests = trim($_POST['requests'] ?? '');

    $log_message .= "Processed Data:\n";
    $log_message .= "- Fullname: $fullname\n";
    $log_message .= "- Email: $email\n";
    $log_message .= "- Phone: $phone\n";
    $log_message .= "- Model: $model\n";
    $log_message .= "- Color: $color\n";
    $log_message .= "- Start Date: $startDate\n";
    $log_message .= "- End Date: $endDate\n";

    // Validation
    $errors = [];
    if (empty($fullname))
        $errors[] = "Full name is required";
    if (empty($email))
        $errors[] = "Email is required";
    if (empty($phone))
        $errors[] = "Phone is required";
    if (empty($model))
        $errors[] = "Model is required";
    if (empty($startDate))
        $errors[] = "Start date is required";
    if (empty($endDate))
        $errors[] = "End date is required";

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
    $db_name_result = $conn->query("SELECT DATABASE()");
    $db_name = $db_name_result ? $db_name_result->fetch_row()[0] : "UNKNOWN";
    $log_message .= "Database Name: " . $db_name . "\n";

    // Prepare and execute
    $sql = "INSERT INTO bmwreservations (fullname, email, phone, model, color, start_date, end_date, requests) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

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

    $stmt->bind_param("ssssssss", $fullname, $email, $phone, $model, $color, $startDate, $endDate, $requests);

    if ($stmt->execute()) {
        $insert_id = $stmt->insert_id;
        $log_message .= "INSERT SUCCESS! ID: $insert_id\n";

        // Verify the insert
        $verify = $conn->query("SELECT * FROM bmwreservations WHERE id = $insert_id");
        if ($verify && $verify->num_rows > 0) {
            $log_message .= "VERIFICATION: Record found in database\n";
            $row = $verify->fetch_assoc();
            $log_message .= "Verified Data: " . print_r($row, true) . "\n";
        } else {
            $log_message .= "WARNING: Record NOT found after insert!\n";
        }

        // Check total count
        $count_result = $conn->query("SELECT COUNT(*) as total FROM bmwreservations");
        $total_count = $count_result ? $count_result->fetch_assoc()['total'] : 0;
        $log_message .= "Total records in table: " . $total_count . "\n";

        file_put_contents($log_file, $log_message, FILE_APPEND);

        $message = "Reservation successful! Booking ID: " . $insert_id;
        if ($is_ajax) {
            echo json_encode(['success' => true, 'message' => $message, 'id' => $insert_id]);
        } else {
            echo "<div style='color: green; padding: 20px; background: #d4edda; border: 1px solid #c3e6cb; border-radius: 5px;'>";
            echo "<h3>✅ Success!</h3>";
            echo "<p>" . $message . "</p>";
            echo "<p><strong>Debug Info:</strong></p>";
            echo "<ul>";
            echo "<li>Database: " . htmlspecialchars($db_name) . "</li>";
            echo "<li>Table: bmwreservations</li>";
            echo "<li>Insert ID: " . $insert_id . "</li>";
            echo "<li>Total Records: " . $total_count . "</li>";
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