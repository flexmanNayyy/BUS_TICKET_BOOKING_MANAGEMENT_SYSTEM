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
</html><?php
require 'bbdb.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['ticket_id']) || !isset($_POST['seats'])) {
    die("Invalid request.");
}

$ticket_id = $_POST['ticket_id'];
$passenger_name = $_POST['passenger_name'];
$passenger_email = $_POST['passenger_email'];
$passenger_phone = $_POST['passenger_phone'];
$passenger_address = $_POST['passenger_address'];
$gender=$_POST['gender'];
$selected_seats = $_POST['seats']; // Array of seat IDs
$total_price = $_POST['total_price'];
$payment = $_POST['payment'];
$transaction_no = $_POST['transaction_no'];
$booking_date = date("Y-m-d");
$special_request=$_POST['special_request'];

// **Step 1: Insert Passenger Data into `Passenger` Table**
$passenger_sql = "INSERT INTO Passenger (p_email, p_phone, p_address, pname,gender) 
                  VALUES ('$passenger_email', '$passenger_phone', '$passenger_address', '$passenger_name','$gender')";

if ($conn->query($passenger_sql) === TRUE) {
    $passenger_id = $conn->insert_id;

    // **Step 2: Insert Booking Data into `Booking` Table**
    $booking_sql = "INSERT INTO Booking (pid, tid, no_of_seats, total_price, booking_date,special_request) 
                    VALUES ($passenger_id, $ticket_id, " . count($selected_seats) . ", '$total_price', '$booking_date','$special_request')";

    if ($conn->query($booking_sql) === TRUE) {
        $booking_id = $conn->insert_id;

        // **Step 3: Assign Selected Seats & Mark as Booked**
        foreach ($selected_seats as $seat_id) {
            // Insert into Booking_Seats table
            $seat_booking_sql = "INSERT INTO Booking_Seats (bookid, sid) VALUES ($booking_id, $seat_id)";
            $conn->query($seat_booking_sql);

            // Update seat availability
            $seat_update_sql = "UPDATE Seats SET available = 0 WHERE sid = $seat_id";
            $conn->query($seat_update_sql);
        }

        // **Step 4: Insert Payment Details into `Payment` Table**
        $payment_sql = "INSERT INTO Payment (bookid, payment_type, transaction_no) 
                        VALUES ($booking_id, '$payment', '$transaction_no')";

        if ($conn->query($payment_sql) === TRUE) {
            echo "<div style='display: flex; justify-content: center; align-items: center; height: 100vh;'>
                    <div style='padding: 20px; background-color: orange; color: white; border-radius: 5px; font-size: 18px; text-align: center; width: 50%;'>
                        <strong>Booking Confirmed!</strong><br>Thank You For Choosing Our Service.<br>
                        Your Ticket No is<strong>$booking_id</strong><br><br>
                        <a href='test.php' class='btn btn-primary'>Go Back</a>
                    </div>
                  </div>";
        } else {
            echo "<div style='padding: 20px; background-color: red; color: white; border-radius: 5px; font-size: 18px; text-align: center; width: 50%;'>
                     <strong>Payment Error:</strong> " . $conn->error . "
                  </div>";
        }
    } else {
        echo "<div style='padding: 20px; background-color: red; color: white; border-radius: 5px; font-size: 18px; text-align: center; width: 50%;'>
                 <strong>Booking Error:</strong> " . $conn->error . "
              </div>";
    }
} else {
    echo "<div style='padding: 20px; background-color: red; color: white; border-radius: 5px; font-size: 18px; text-align: center; width: 50%;'>
             <strong>Entry Error:</strong> " . $conn->error . "
          </div>";
}

$conn->close();

