<?php
require 'bbdb.php';

if (!isset($_GET['ticket_id'])) {
    die("Invalid request.");
}

$ticket_id = $_GET['ticket_id'];

// Fetch ticket details
$ticket_sql = "SELECT t.tid, t.departure_date, t.departure_time, 
                      r.from_location, r.to_location, 
                      b.bid, b.bus_name, b.bus_no
               FROM Ticket t
               JOIN Routes r ON t.rid = r.rid
               JOIN Bus b ON t.bid = b.bid
               WHERE t.tid = $ticket_id";
$ticket_result = $conn->query($ticket_sql);

if ($ticket_result->num_rows == 0) {
    die("Ticket not found.");
}

$ticket = $ticket_result->fetch_assoc();

// Fetch available seats
$seats_sql = "SELECT COUNT(*) AS available_seats 
              FROM Seats 
              WHERE bid = " . $ticket['bid'] . " AND available = 1";
$seats_result = $conn->query($seats_sql);
$seat_data = $seats_result->fetch_assoc();
$available_seats = $seat_data['available_seats'];

// Checking if VIP bus (bus_name contains 'VIP')
$vip = (stripos($ticket['bus_name'], 'VIP') !== false);
$seat_img = $vip ? "img/VIP.png" : "img/STANDARDD.png";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Ticket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            background-color: #f8f9fa;
        }
        .booking-card {
            max-width: 600px;
            margin: auto;
            margin-top: 50px;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }
        .btn-custom {
            width: 100%;
        }
        .form-label{
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="booking-card">
            <h2 class="text-center">Book Your Ticket</h2>
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="card-title text-warning"><?php echo $ticket['bus_name']; ?> (<?php echo $ticket['bus_no']; ?>)</h5>
                    <p class="card-text">From: <strong><?php echo $ticket['from_location']; ?></strong> | To: <strong><?php echo $ticket['to_location']; ?></strong></p>
                    <p class="card-text">Departure: <strong><?php echo $ticket['departure_date']; ?></strong> | Time: <strong><?php echo $ticket['departure_time']; ?></strong></p>
                </div>
            </div>

            <form method="POST" action="booking_review.php">
                <input type="hidden" name="ticket_id" value="<?php echo $ticket_id; ?>">
                <div class="mb-3">
                    <label class="form-label">Passenger Name</label>
                    <input type="text" class="form-control" name="passenger_name" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Passenger Email</label>
                    <input type="email" class="form-control" name="passenger_email" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Passenger Phone</label>
                    <input type="text" class="form-control" name="passenger_phone" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Passenger Address</label>
                    <input type="text" class="form-control" name="passenger_address" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Gender</label>
                    <div class="d-flex gap-3">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="gender" value="Male" required>
                            <label class="form-check-label">Male</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="gender" value="Female" required>
                            <label class="form-check-label">Female</label>
                        </div>
                    </div>
                </div>
                <h4 class="mt-4">Select Seats</h4>
                <?php if ($available_seats > 0): ?>
                    <div class="row">
                        <?php 
                        $seats_sql = "SELECT sid, seat_no FROM Seats WHERE bid = " . $ticket['bid'] . " AND available = 1";
                        $seats_result = $conn->query($seats_sql);
                        while ($seat = $seats_result->fetch_assoc()): 
                        ?>
                            <div class="col-md-3 mb-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="seats[]" value="<?php echo $seat['sid']; ?>">
                                    <label class="form-check-label">Seat <?php echo $seat['seat_no']; ?></label>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <p class="text-danger">No seats available for this bus.</p>
                <?php endif; ?>
                <div class="mb-3">
                    <label class="form-label">Select Payment</label>
                    <select class="form-control" name="payment" required>
                        <option value="" disabled selected>Select Payment Method</option>
                        <option value="KBZ Pay">KBZ PAY</option>
                        <option value="AYA Pay">AYA PAY</option>
                        <option value="CB Pay">CB PAY</option>
                        <option value="Wave Pay">Wave PAY</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Special Request (Optional)</label>
                    <textarea class="form-control" name="special_request" rows="3" placeholder="Enter any special requests here..."></textarea>
                </div>
                <button type="button" class="btn btn-info btn-custom mb-2" data-bs-toggle="modal" data-bs-target="#seatMapModal">
                Show Seat Map
            </button>
                <button type="submit" class="btn btn-warning btn-custom">Review Booking</button>
                
            </form>
        </div>
    </div>

    <!-- Seat Map Modal -->
    <div class="modal fade" id="seatMapModal" tabindex="-1" aria-labelledby="seatMapModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="seatMapModalLabel">Seat Map</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="<?php echo $seat_img; ?>" alt="Seat Map" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
    </div>
</body>
</html>
