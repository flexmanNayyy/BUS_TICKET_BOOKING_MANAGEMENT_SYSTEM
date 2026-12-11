<?php
require 'bbdb.php';

session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: admin_login.php");
    exit();
}
// Initialize search variable
$search_query = "";

// Check if a search term is entered
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search_query = $_GET['search'];
    $search_sql = "AND (p.pname LIKE '%$search_query%' 
                    OR p.p_email LIKE '%$search_query%' 
                    OR p.p_phone LIKE '%$search_query%' 
                    OR b.bookid LIKE '%$search_query%'
                    OR bus.bus_name LIKE '%$search_query%')";
} else {
    $search_sql = "";
}

// Fetch all bookings with optional search
$bookings_sql = "SELECT b.bookid,b.special_request, p.pname, p.p_email, p.p_phone, p.p_address,p.gender, 
       b.total_price, pay.payment_type, b.booking_date, pay.transaction_no,
       bus.bus_name, r.from_location, r.to_location, t.departure_date,
       GROUP_CONCAT(s.seat_no ORDER BY s.seat_no ASC SEPARATOR ', ') AS seat_numbers
FROM Booking b
JOIN Passenger p ON b.pid = p.pid
JOIN Ticket t ON b.tid = t.tid
JOIN Routes r ON t.rid = r.rid
JOIN Bus bus ON t.bid = bus.bid
JOIN Booking_Seats bs ON b.bookid = bs.bookid  -- Join Booking_Seats table
JOIN Seats s ON bs.sid = s.sid  -- Join Seats table via Booking_Seats
LEFT JOIN Payment pay ON b.bookid = pay.bookid
WHERE 1 $search_sql
GROUP BY b.bookid, p.pname, p.p_email, p.p_phone, p.p_address, 
         b.total_price, pay.payment_type, b.booking_date, 
         bus.bus_name, r.from_location, r.to_location, t.departure_date;
";


$bookings_result = $conn->query($bookings_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage Bookings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .wrapper {
            display: flex;
        }
        .sidebar {
            width: 250px;
            background:orange;
            color: white;
            height: 100vh;
            padding: 20px;
            position: fixed;
            top: 0;
            left: 0;
        }
        .sidebar h3 {
            text-align: center;
            padding-bottom: 20px;
        }
        .sidebar ul {
            list-style: none;
            padding: 0;
        }
        .sidebar ul li {
            padding: 10px;
            border-bottom: 1px solid #474f57;
        }
        .sidebar ul li a {
            color: white;
            text-decoration: none;
            display: block;
        }
        .sidebar ul li a:hover {
            background: #495057;
            border-radius: 5px;
        }
        .content {
            margin-left: 260px;
            padding: 20px;
            width: 100%;
        }
        .table-hover tbody tr:hover {
            background-color: #f1f1f1;
        }
        .card {
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>

<div class="wrapper">
    <!-- Sidebar -->
    <div class="sidebar">
        <h3>Admin Panel</h3>
        <ul>
            <li><a href="admin.php"><i class="fas fa-book"></i> Bookings</a></li>
            <li><a href="admin_add_route.php"><i class="fas fa-map-marked-alt"></i> Add Route</a></li>
            <li><a href="admin_add_bus.php"><i class="fas fa-bus"></i> Add Bus</a></li>
            <li><a href="admin_view_seat.php"><i class="fas fa-chair"></i> View Seats</a></li>
            <li><a href="admin_create_ticket.php"><i class="fas fa-ticket"></i> Create Ticket</a></li>
            <li><a href="admin_delete_ticket.php"><i class="fas fa-trash"></i> Delete Ticket</a></li>
        
                <form method="POST">
                    <button type="submit" name="logout" class="btn btn-danger w-100 mt-3">Logout</button>
                </form>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="content">
        <h2 class="text-dark">Manage Bookings</h2>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <form method="GET" action="admin.php" class="input-group search-box">
                <input type="text" name="search" class="form-control" placeholder="Search by Name, Email, Phone, or ID" value="<?php echo htmlspecialchars($search_query); ?>">
                <button type="submit" class="btn btn-warning"><i class="fas fa-search"></i> Search</button>
            </form>
        </div>

        <?php if ($bookings_result->num_rows > 0): ?>
            <div class="card p-3">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Passenger Name</th>
                            <th>Email</th>
                            <th>Bus Name</th>
                            <th>Route</th>
                            <th>Departure</th>
                            <th>Seats</th>
                            <th>Total Price</th>
                            <th>Payment</th>
                            <th>Transaction</th>
                            <th>Phone</th>
                            <th>gender</th>
                            <th>Address</th>
                            <th>Booked Date</th>
                            <th>Special Request</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($booking = $bookings_result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $booking['pname']; ?></td>
                                <td><?php echo $booking['p_email']; ?></td>
                                <td><?php echo $booking['bus_name']; ?></td>
                                <td><?php echo $booking['from_location'] . " to " . $booking['to_location']; ?></td>
                                <td><?php echo $booking['departure_date']; ?></td>
                                <td><?php echo $booking['seat_numbers']; ?></td>
                                <td><?php echo $booking['total_price']; ?> Ks</td>
                                <td><?php echo $booking['payment_type'] ?? 'Not Paid'; ?></td>
                                <td><?php echo $booking['transaction_no'] ; ?></td>
                                <td><?php echo $booking['p_phone']; ?></td>
                                <td><?php echo $booking['gender']; ?></td>
                                <td><?php echo $booking['p_address']; ?></td>
                                <td><?php echo $booking['booking_date']; ?></td>
                                <td><?php echo $booking['special_request']; ?></td>

                                <td>
                                    <a href="admin_editbooking.php?booking_id=<?php echo $booking['bookid']; ?>" class="btn btn-info btn-sm">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="admin_delete.php?booking_id=<?php echo $booking['bookid']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this booking?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-warning">No bookings found.</div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
