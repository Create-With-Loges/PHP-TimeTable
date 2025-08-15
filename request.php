<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $staff_id = $_SESSION['user_id'];
    $requested_hour = $_POST['requested_hour'];

    $query = "INSERT INTO adjustments (staff_id, requested_hour) VALUES ('$staff_id', '$requested_hour')";
    if (mysqli_query($conn, $query)) {
        echo "Request submitted successfully!";
    } else {
        echo "Error submitting request!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Adjustment</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form method="POST">
        <label for="requested_hour">Requested Hour:</label>
        <input type="text" id="requested_hour" name="requested_hour" required>
        <button type="submit">Submit Request</button>
    </form>
</body>
</html>
