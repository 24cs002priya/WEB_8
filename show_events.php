<?php
include 'db_connect.php';

$sql = "SELECT * FROM events ORDER BY id DESC LIMIT 5";
$result = $conn->query($sql);

echo "<h2>Latest 5 Events</h2>";

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<p><b>{$row['event_name']}</b> ({$row['event_date']})<br>{$row['description']}</p><hr>";
    }
} else {
    echo "<p>No events found.</p>";
}
?>
