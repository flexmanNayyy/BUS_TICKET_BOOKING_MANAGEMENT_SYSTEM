<?php
require 'bbdb.php'; // Include database connection

$pname = isset($_GET['pname']) ? trim($_GET['pname']) : '';
$bookid = isset($_GET['bookid']) ? trim($_GET['bookid']) : '';

if (!empty($pname) && !empty($bookid)) {
    // SQL to fetch booking and passenger details
    $sql = "SELECT 
                Booking.bookid, Passenger.pname, Passenger.p_email, Passenger.p_phone, 
                Ticket.departure_date, Ticket.departure_time, Ticket.arrival_time, 
                Routes.from_location, Routes.to_location, 
                Bus.bus_no, Bus.bus_name, Booking.no_of_seats, Booking.total_price
            FROM Booking
            JOIN Passenger ON Booking.pid = Passenger.pid
            JOIN Ticket ON Booking.tid = Ticket.tid
            JOIN Routes ON Ticket.rid = Routes.rid
            JOIN Bus ON Ticket.bid = Bus.bid
            WHERE Passenger.pname = '$pname' AND Booking.bookid = '$bookid'";

    $result = $conn->query($sql);

    // Fetch booked seat numbers for the booking
    if ($result && $result->num_rows > 0) {
        // Get the seat numbers from Booking_Seats and Seats tables
        $seats_sql = "SELECT Seats.seat_no 
                      FROM Booking_Seats 
                      JOIN Seats ON Booking_Seats.sid = Seats.sid 
                      WHERE Booking_Seats.bookid = '$bookid' AND Seats.available = 0";
        $seats_result = $conn->query($seats_sql);
        $seats = [];
        while ($seat = $seats_result->fetch_assoc()) {
            $seats[] = $seat['seat_no']; // Store booked seats
        }
        $seats_str = implode(", ", $seats); // Convert the seat array to a string like "A1, A2"
    }
} else {
    $result = false;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background-color: #f4f4f4;
        }
        .container {
            width: 80%;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px gray;
            margin-top: 50px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            margin-bottom: 40px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: orange;
            color: white;
        }
        .not-found {
            color: red;
            font-size: 18px;
            margin-top: 20px;
        }
        .back-btn {
            margin-top: 50px;
            padding: 10px 20px;
            background-color: orange;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Search Results</h2>
        <?php if ($result && $result->num_rows > 0) { ?>
            <table>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Bus No</th>
                    <th>Bus Name</th>
                    <th>Departure Date</th>
                    <th>Departure Time</th>
                    <th>Arrival Time</th>
                    <th>No. of Seats</th>
                    <th>Total Price</th>
                    <th>Booked Seats</th> <!-- New column for booked seats -->
                </tr>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $row['pname']; ?></td>
                        <td><?php echo $row['p_email']; ?></td>
                        <td><?php echo $row['p_phone']; ?></td>
                        <td><?php echo $row['from_location']; ?></td>
                        <td><?php echo $row['to_location']; ?></td>
                        <td><?php echo $row['bus_no']; ?></td>
                        <td><?php echo $row['bus_name']; ?></td>
                        <td><?php echo $row['departure_date']; ?></td>
                        <td><?php echo $row['departure_time']; ?></td>
                        <td><?php echo $row['arrival_time']; ?></td>
                        <td><?php echo $row['no_of_seats']; ?></td>
                        <td><?php echo $row['total_price']; ?></td>
                        <td><?php echo !empty($seats_str) ? $seats_str : "No seats booked"; ?></td> <!-- Display booked seats -->
                    </tr>
                <?php } ?>
            </table>
        <?php } else { ?>
            <p class="not-found">Ticket Not Found. Please check your Name and Ticket No.</p>
        <?php } ?>
        <a href="search_booking.php" class="back-btn">Search Again</a>
        <a href="test.php" class="back-btn">Back To Home.</a>
    </div>
</body>
</html>

<?php
$conn->close();
?>
