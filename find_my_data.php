<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'db_connect.php';

echo "<h2>📈 Master Data Verification & System Log</h2>";

function show_table($conn, $tableName, $title)
{
    echo "<h3>$title (Table: $tableName)</h3>";
    $result = $conn->query("SELECT * FROM $tableName ORDER BY id DESC LIMIT 5");

    if ($result && $result->num_rows > 0) {
        echo "<table border='1' cellpadding='5' style='border-collapse: collapse; min-width: 600px;'>";
        echo "<tr style='background: #eee;'><th>ID</th><th>Name</th><th>Email</th><th>Date/Time</th></tr>";
        while ($row = $result->fetch_assoc()) {
            $name = htmlspecialchars($row['fullname'] ?? $row['name'] ?? 'N/A');
            $dateInfo = ($row['test_date'] ?? $row['start_date'] ?? $row['date'] ?? 'N/A');
            if (isset($row['test_time']))
                $dateInfo .= " " . $row['test_time'];

            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $name . "</td>";
            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
            echo "<td>" . $dateInfo . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='color:orange'>Empty table.</p>";
    }
}

show_table($conn, "bmw_testdrive", "✅ BMW TEST DRIVE TABLE");
show_table($conn, "bmwreservations", "✅ BMW RESERVATIONS TABLE");
show_table($conn, "porsche_testdrive", "🏎️ PORSCHE TEST DRIVE TABLE");
show_table($conn, "porschereservations", "🏎️ PORSCHE RESERVATIONS TABLE");
show_table($conn, "mclaren_testdrive", "🏁 MCLAREN TEST DRIVE TABLE");
show_table($conn, "mclarenreservations", "🏁 MCLAREN RESERVATIONS TABLE");
show_table($conn, "rollsroyce_testdrive", "🎩 ROLLS-ROYCE TEST DRIVE TABLE");
show_table($conn, "rollsroycereservations", "🎩 ROLLS-ROYCE RESERVATIONS TABLE");
show_table($conn, "test_drive", "📂 GENERAL TEST DRIVE TABLE");
show_table($conn, "rental_requests", "📂 GENERAL RENTAL TABLE");

echo "<hr>";
echo "<h3>📜 Recent System Logs (sql_debug.log)</h3>";
$logFile = 'sql_debug.log';
if (file_exists($logFile)) {
    $logs = array_reverse(file($logFile));
    echo "<pre style='background:#f4f4f4; padding:10px; max-height:300px; overflow-y:auto;'>";
    foreach (array_slice($logs, 0, 20) as $line) {
        echo htmlspecialchars($line);
    }
    echo "</pre>";
} else {
    echo "<p>No log file found yet.</p>";
}

echo "<hr>";
echo "<h3>🛠️ Next Steps To Fix This:</h3>";
echo "1. Go to your <b>BMW</b>, <b>Porsche</b>, <b>McLaren</b> or <b>Rolls-Royce</b> Page.<br>";
echo "2. Press <b>Ctrl + F5</b> on your keyboard (Very Important!).<br>";
echo "3. Submit the form again.<br>";
echo "4. Refresh this page. You should see the data in the <b>TOP</b> tables now!";

$conn->close();
?>