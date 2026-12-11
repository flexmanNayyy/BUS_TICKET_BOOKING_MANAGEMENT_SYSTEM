<?php
require 'bbdb.php';

if (!isset($_GET['booking_id'])) {
    die("Invalid request.");
}

$booking_id = $_GET['booking_id'];

// Step 1: Get all seat IDs linked to this booking from Booking_Seats table
$seat_ids = [];
$seat_query = "SELECT sid FROM Booking_Seats WHERE bookid = $booking_id";
$result = $conn->query($seat_query);
while ($row = $result->fetch_assoc()) {
    $seat_ids[] = $row['sid'];
}

// Step 2: Mark all booked seats as available
if (!empty($seat_ids)) {
    $seat_ids_string = implode(",", $seat_ids);
    $seat_update_sql = "UPDATE Seats SET available = 1 WHERE sid IN ($seat_ids_string)";
    $conn->query($seat_update_sql);
}

// Step 3: Delete seat records from Booking_Seats table for this booking
$delete_booking_seats_sql = "DELETE FROM Booking_Seats WHERE bookid = $booking_id";
$conn->query($delete_booking_seats_sql);

// Step 4: Delete the booking record from Booking table
$delete_booking_sql = "DELETE FROM Booking WHERE bookid = $booking_id";
if ($conn->query($delete_booking_sql) === TRUE) {
    echo "<div class='alert alert-warning'>Booking Deleted Successfully!</div>";
} else {
    echo "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
}

echo "<a href='admin.php' class='btn btn-warning'>Go Back</a>";
?>
