<?php
require 'bbdb.php'; // Include the database connection

// Allow both GET and POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'GET') {
    $from = $_REQUEST['from'];
    $to = $_REQUEST['to'];
    $date = $_REQUEST['date'];

    // Fetch unique buses for the selected route and date, along with seat prices
    $sql = "SELECT DISTINCT t.tid, t.departure_date, t.departure_time, t.arrival_time,
                   r.rid, r.from_location, r.to_location, 
                   b.bid, b.bus_name, b.bus_no,
                   MIN(s.price_per_seat) AS min_price, MAX(s.price_per_seat) AS max_price
            FROM Ticket t
            JOIN Routes r ON t.rid = r.rid
            JOIN Bus b ON t.bid = b.bid
            JOIN Seats s ON b.bid = s.bid
            WHERE r.from_location = '$from' 
            AND r.to_location = '$to' 
            AND t.departure_date = '$date'
            GROUP BY t.tid, t.departure_date, t.departure_time, t.arrival_time, 
                     r.rid, r.from_location, r.to_location, 
                     b.bid, b.bus_name, b.bus_no";

    $result = $conn->query($sql);
    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Available Buses</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

        <style>
            body {
                background-color: #f8f9fa;
            }
            .container {
                max-width: 800px;
                margin-top: 30px;
            }
            .card {
                border-radius: 10px;
                border: none;
                box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
            }
            .card-body {
                padding: 20px;
            }
            .btn-book {
                background-color: #ffcc00;
                color: white;
                font-weight: bold;
                border-radius: 5px;
            }
            .btn-book:hover {
                background-color: #e6b800;
            }
            .no-routes {
                text-align: center;
                font-size: 18px;
                font-weight: bold;
                color: #ff6600;
                margin-top: 20px;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h2 class="text-center text-warning mb-4"><i class="fas fa-bus"></i> Available Routes</h2>
            <?php if ($result->num_rows > 0) { ?>
                <?php while ($route = $result->fetch_assoc()) { ?>
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="card-title text-success"><i class="fas fa-bus"></i> <?php echo $route['bus_name']; ?></h5>
                            <p class="card-text"><strong>From:</strong> <?php echo $route['from_location']; ?> <i class="fas fa-arrow-right"></i> <strong>To:</strong> <?php echo $route['to_location']; ?></p>
                            <p class="card-text"><i class="far fa-calendar-alt"></i> <strong>Departure:</strong> <?php echo $route['departure_date']; ?> | <i class="far fa-clock"></i> <?php echo $route['departure_time']; ?></p>
                            <p class="card-text"><i class="fas fa-clock"></i> <strong>Arrival Time:</strong> <?php echo $route['arrival_time']; ?></p>
                            <p class="card-text"><i class="fas fa-id-badge"></i> <strong>Bus No:</strong> <?php echo $route['bus_no']; ?></p>
                            <p class="card-text"><i class="fas fa-dollar-sign"></i> <strong>Seat Price:</strong> <?php echo number_format($route['max_price']); ?> MMK</p>
                            <a href="book.php?ticket_id=<?php echo $route['tid']; ?>" class="btn btn-book w-100"><i class="fas fa-ticket-alt"></i> Book Now</a>
                        </div>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <div class="alert alert-warning text-center">
                    <i class="fas fa-exclamation-circle"></i> No routes found for the selected locations.
                </div>
            <?php } ?>
        </div>
    </body>
    </html>

    <?php
} else {
    echo "<div class='alert alert-danger'>Invalid request.</div>";
}

$conn->close();
?>
