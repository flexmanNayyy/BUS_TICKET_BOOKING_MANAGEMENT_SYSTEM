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

// Initialize variables
$departure_date = isset($_GET['departure_date']) ? $_GET['departure_date'] : "";
$tid = isset($_GET['tid']) ? $_GET['tid'] : "";

// Fetch unique departure dates
$dates_sql = "SELECT DISTINCT departure_date FROM Ticket ORDER BY departure_date ASC";
$dates_result = $conn->query($dates_sql);

// Fetch buses running on the selected date with routes and times
$buses_result = null;
if (!empty($departure_date)) {
    $buses_sql = "SELECT t.tid, b.bus_name, b.bus_no, r.from_location, r.to_location, 
                         t.departure_time, t.arrival_time
                  FROM Ticket t
                  JOIN Bus b ON t.bid = b.bid
                  JOIN Routes r ON t.rid = r.rid
                  WHERE t.departure_date = '$departure_date'";
    $buses_result = $conn->query($buses_sql);
}

// Fetch seat details for the selected bus
$seats_result = null;
if (!empty($departure_date) && !empty($tid)) {
    $seats_sql = "SELECT s.seat_no, s.available 
                  FROM Seats s
                  JOIN Bus b ON s.bid = b.bid
                  JOIN Ticket t ON b.bid = t.bid
                  WHERE t.tid = '$tid' AND t.departure_date = '$departure_date'";
    $seats_result = $conn->query($seats_sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Bus</title>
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
    <div class="content">
<div class="container mt-5">
    <h2 class="mb-4">Manage Bus Seats</h2>

    <!-- Select Departure Date -->
    <form method="GET" action="admin_view_seat.php" class="mb-3">
        <label for="departure_date">Select Departure Date:</label>
        <select name="departure_date" id="departure_date" class="form-control" onchange="this.form.submit()">
            <option value="">-- Select Date --</option>
            <?php while ($row = $dates_result->fetch_assoc()): ?>
                <option value="<?= htmlspecialchars($row['departure_date']); ?>" 
                        <?= ($departure_date == $row['departure_date']) ? 'selected' : ''; ?>>
                    <?= htmlspecialchars($row['departure_date']); ?>
                </option>
            <?php endwhile; ?>
        </select>
    </form>

    <!-- Select Bus Based on Date -->
    <?php if (!empty($departure_date) && $buses_result && $buses_result->num_rows > 0): ?>
        <form method="GET" action="admin_view_seat.php">
            <input type="hidden" name="departure_date" value="<?= htmlspecialchars($departure_date); ?>">
            <label for="tid">Select Bus:</label>
            <select name="tid" id="tid" class="form-control" onchange="this.form.submit()">
                <option value="">-- Select Bus --</option>
                <?php while ($row = $buses_result->fetch_assoc()): ?>
                    <option value="<?= htmlspecialchars($row['tid']); ?>" 
                            <?= ($tid == $row['tid']) ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($row['bus_name']) . " - " . htmlspecialchars($row['bus_no']) . " (" . 
                            htmlspecialchars($row['from_location']) . " → " . htmlspecialchars($row['to_location']) . 
                            " | " . htmlspecialchars($row['departure_time']) . " - " . htmlspecialchars($row['arrival_time']) . ")"; ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </form>
    <?php elseif (!empty($departure_date)): ?>
        <p class="mt-3 text-danger">No buses available for this date.</p>
    <?php endif; ?>

    <!-- Show Seat Details -->
    <?php if (!empty($tid) && $seats_result && $seats_result->num_rows > 0): ?>
        <h4 class="mt-4">Seat Availability</h4>
        <table class="table table-bordered mt-2">
            <thead>
                <tr>
                    <th>Seat Number</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($seat = $seats_result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($seat['seat_no']); ?></td>
                        <td><?= ($seat['available'] == 0) ? "<span class='text-danger'>Booked</span>" : "<span class='text-success'>Available</span>"; ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php elseif (!empty($tid)): ?>
        <p class="mt-3 text-warning">No seat details available for this bus.</p>
    <?php endif; ?>
    </div>
</div>
    </div>
</body>
</html>
