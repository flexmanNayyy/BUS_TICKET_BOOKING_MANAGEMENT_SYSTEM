<?php
require 'bbdb.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['ticket_id']) || !isset($_POST['seats'])) {
    die("Invalid request.");
}

$ticket_id = $_POST['ticket_id'];
$passenger_name = $_POST['passenger_name'];
$passenger_email = $_POST['passenger_email'];
$passenger_phone = $_POST['passenger_phone'];
$passenger_address = $_POST['passenger_address'];
$selected_seats = $_POST['seats'];
$payment = $_POST['payment'];
$gender = $_POST['gender'];
$special_request = $_POST['special_request'];

$ticket_sql = "SELECT t.tid, t.departure_date, t.departure_time, r.from_location, r.to_location, b.bid, b.bus_name, b.bus_no FROM Ticket t JOIN Routes r ON t.rid = r.rid JOIN Bus b ON t.bid = b.bid WHERE t.tid = $ticket_id";
$ticket_result = $conn->query($ticket_sql);

if ($ticket_result->num_rows == 0) {
    die("Ticket not found.");
}
$ticket = $ticket_result->fetch_assoc();

$seat_numbers = [];
$total_price = 0;
foreach ($selected_seats as $seat_id) {
    $seat_sql = "SELECT seat_no, price_per_seat FROM Seats WHERE sid = $seat_id";
    $seat_result = $conn->query($seat_sql);
    if ($seat_row = $seat_result->fetch_assoc()) {
        $seat_numbers[] = $seat_row['seat_no'];
        $total_price += $seat_row['price_per_seat'];
    }
}
$seat_list = implode(", ", $seat_numbers);

$qr = "";
if ($payment == "KBZ Pay") {
    $qr = "img/kpayqr.jpg";
} else if ($payment == "AYA Pay") {
    $qr = "img/aya.jpg";
} else if ($payment == "CB Pay") {
    $qr = "img/cb.jpg";
} else if ($payment == "Wave Pay") {
    $qr = "img/wave.jpg";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .divider{
            border-left: 2px solid #ffc107;
            height: 100%;
        }
    </style>
</head>
<body>
<div class="container mt-5">
        <h2 >Confirm Your Booking</h2>
        <div class="row mt-4">
            <!-- Left Section: Bus and Passenger Details -->
            <div class="col-md-6">
                <div class="card border-warning mb-3">
                    <div class="card-body">
                        <h5 class="card-title text-warning">Bus Details</h5>
                        <p class="card-text"><strong><?php echo $ticket['bus_name']; ?> (<?php echo $ticket['bus_no']; ?>)</strong></p>
                        <p>From: <?php echo $ticket['from_location']; ?> | To: <?php echo $ticket['to_location']; ?></p>
                        <p>Departure: <?php echo $ticket['departure_date']; ?> | Time: <?php echo $ticket['departure_time']; ?></p>
                        <hr>
                        
                        <h5 class="text-warning">Passenger Details</h5>
                        <p>Name: <?php echo $passenger_name; ?></p>
                        <p>Email: <?php echo $passenger_email; ?></p>
                        <p>Phone: <?php echo $passenger_phone; ?></p>
                        <p>Address: <?php echo $passenger_address; ?></p>
                        <p>Gender: <?php echo $gender; ?></p>
                        <p>Seats: <?php echo $seat_list; ?></p>
                        <p><strong>Total Price: <span class="text-warning">Ks<?php echo $total_price; ?></span></strong></p>
                        <p>Special Request: <?php echo $special_request; ?></p>
                    </div>
                </div>
            </div>
            
            <!-- Divider -->
            <div class="col-md-1 d-flex justify-content-center align-items-center">
                <div class="divider"></div>
            </div>
            
            <!-- Right Section: QR Code and Transaction Input -->
            <div class="col-md-5">
                <div class="text-center">
                    <h5 >Scan to Pay</h5>
                    <?php if ($qr): ?>
                        <img src="<?php echo $qr; ?>" alt="QR Code" class="img-fluid mb-3" style="max-width: 250px;">
                    <?php endif; ?>
                    
                    <form method="POST" action="confirm_booking.php">
                        <input type="hidden" name="ticket_id" value="<?php echo $ticket_id; ?>">
                        <input type="hidden" name="passenger_name" value="<?php echo $passenger_name; ?>">
                        <input type="hidden" name="passenger_email" value="<?php echo $passenger_email; ?>">
                        <input type="hidden" name="passenger_phone" value="<?php echo $passenger_phone; ?>">
                        <input type="hidden" name="passenger_address" value="<?php echo $passenger_address; ?>">
                        <input type="hidden" name="gender" value="<?php echo $gender; ?>">
                        <input type="hidden" name="payment" value="<?php echo $payment; ?>">
                        <input type="hidden" name="special_request" value="<?php echo $special_request; ?>">
                        
                        <?php foreach ($selected_seats as $seat_id): ?>
                            <input type="hidden" name="seats[]" value="<?php echo $seat_id; ?>">
                        <?php endforeach; ?>
                        
                        <div class="mb-3">
                            <label for="transaction_no" class="form-label">Enter Transaction ID</label>
                            <input type="text" class="form-control border-warning" id="transaction_no" name="transaction_no" required>
                        </div>
                        
                        <input type="hidden" name="total_price" value="<?php echo $total_price; ?>">
                        
                        <button type="submit" class="btn btn-warning mt-3">Confirm Booking</button>
                        <a href="book.php?ticket_id=<?php echo $ticket_id; ?>" class="btn btn-danger mt-3">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>