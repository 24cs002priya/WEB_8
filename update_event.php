<?php
include 'db_connect.php';

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['event_name'];
    $date = $_POST['event_date'];
    $desc = $_POST['description'];

    $sql = "UPDATE events SET event_name='$name', event_date='$date', description='$desc' WHERE id=$id";

    if ($conn->query($sql)) {
        echo "<p style='color:green;'>✅ Event updated successfully!</p>";
    } else {
        echo "<p style='color:red;'>❌ Error updating event: " . $conn->error . "</p>";
    }
}
?>

<h2>Update Event</h2>
<form method="post">
    <label>Event ID:</label><br>
    <input type="number" name="id" required><br><br>

    <label>New Event Name:</label><br>
    <input type="text" name="event_name" required><br><br>

    <label>New Event Date:</label><br>
    <input type="date" name="event_date" required><br><br>

    <label>New Description:</label><br>
    <textarea name="description" required></textarea><br><br>

    <button type="submit" name="update">Update Event</button>
</form>
