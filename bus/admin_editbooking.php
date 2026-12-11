<?php
require 'bbdb.php';

if (!isset($_GET['booking_id'])) {
    die("Invalid request.");
}

$booking_id = $_GET['booking_id'];

// Fetch booking details
$booking_sql = "SELECT b.*, p.pname AS passenger_name, p.p_email AS passenger_email, p.p_phone AS passenger_phone, p.p_address AS passenger_address 
                 FROM Booking b 
                 JOIN Passenger p ON b.pid = p.pid 
                 WHERE b.bookid = $booking_id";
$booking_result = $conn->query($booking_sql);

if ($booking_result->num_rows == 0) {
    die("Booking not found.");
}

$booking = $booking_result->fetch_assoc();

// Fetch route details for the booking
$route_sql = "SELECT * FROM Routes WHERE rid = (SELECT rid FROM Ticket WHERE tid = " . $booking['tid'] . ")";
$route_result = $conn->query($route_sql);
$route = $route_result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Edit Booking</h2>
        
        <form method="POST" action="admin_updatebooking.php">
            <input type="hidden" name="booking_id" value="<?php echo $booking['bookid']; ?>">

            <div class="mb-3">
                <label for="passenger_name" class="form-label">Passenger Name</label>
                <input type="text" class="form-control" id="passenger_name" name="passenger_name" value="<?php echo $booking['passenger_name']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="passenger_email" class="form-label">Passenger Email</label>
                <input type="email" class="form-control" id="passenger_email" name="passenger_email" value="<?php echo $booking['passenger_email']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="passenger_phone" class="form-label">Passenger Phone</label>
                <input type="text" class="form-control" id="passenger_phone" name="passenger_phone" value="<?php echo $booking['passenger_phone']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="passenger_address" class="form-label">Passenger Address</label>
                <input type="text" class="form-control" id="passenger_address" name="passenger_address" value="<?php echo $booking['passenger_address']; ?>" required>
            </div>

            <button type="submit" class="btn btn-warning">Update Booking</button>
        </form>
    </div>
</body>
</html>
