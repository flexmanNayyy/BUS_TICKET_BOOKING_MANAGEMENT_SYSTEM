<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>
    
</body>
</html>
<?php
require 'bbdb.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['booking_id'])) {
    die("Invalid request.");
}

$booking_id = $_POST['booking_id'];
$passenger_name = $_POST['passenger_name'];
$passenger_email = $_POST['passenger_email'];
$passenger_phone = $_POST['passenger_phone'];
$passenger_address = $_POST['passenger_address'];

// Update passenger details in the database
$update_sql = "UPDATE Passenger p 
                JOIN Booking b ON p.pid = b.pid 
                SET p.pname = '$passenger_name', 
                    p.p_email = '$passenger_email', 
                    p.p_phone = '$passenger_phone', 
                    p.p_address = '$passenger_address' 
                WHERE b.bookid = $booking_id";

if ($conn->query($update_sql) === TRUE) {
    echo "<div class='alert alert-warning'>Booking updated successfully!</div>";
} else {
    echo "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
}echo "<a href='admin.php' class='btn btn-warning'>Go Back</a>";
?>
