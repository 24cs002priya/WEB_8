<?php
include 'db_connect.php';

if (isset($_POST['save'])) {
    $name = $_POST['event_name'];
    $date = $_POST['event_date'];
    $desc = $_POST['description'];

    $sql = "INSERT INTO events (event_name, event_date, description) VALUES ('$name', '$date', '$desc')";

    if ($conn->query($sql)) {
        echo "<p style='color:green;'>✅ Event added successfully!</p>";
    } else {
        echo "<p style='color:red;'>❌ Error: " . $conn->error . "</p>";
    }
}
?>

<h2>Add Event</h2>
<form method="post">
    <label>Event Name:</label><br>
    <input type="text" name="event_name" required><br><br>

    <label>Event Date:</label><br>
    <input type="date" name="event_date" required><br><br>

    <label>Description:</label><br>
    <textarea name="description" required></textarea><br><br>

    <button type="submit" name="save">Add Event</button>
</form>
