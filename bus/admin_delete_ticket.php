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
// Fetch routes
$routes_result = $conn->query("SELECT * FROM Routes");
$tickets = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['rid'])) {
        // Fetch available tickets for the selected route
        $rid = $_POST['rid'];
        $tickets_result = $conn->query("SELECT Ticket.*, Bus.bus_name,Bus.bus_no FROM Ticket INNER JOIN Bus ON Ticket.bid = Bus.bid WHERE Ticket.rid = '$rid'");        while ($row = $tickets_result->fetch_assoc()) {
            $tickets[] = $row;
        }
    }

    if (isset($_POST['delete_ticket'])) {
        // Delete the selected ticket
        $ticket_id = $_POST['tid'];
        $delete_sql = "DELETE FROM Ticket WHERE tid = '$ticket_id'";
        if ($conn->query($delete_sql) === TRUE) {
            echo "<script>alert('Ticket deleted successfully'); window.location.href='admin_create_ticket.php';</script>";
        } else {
            echo "<script>alert('Error deleting ticket');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Tickets</title>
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
            background: orange;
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
        </ul>
    </div>
    <div class="content">
<div class="container mt-5">
    <h2>Manage Tickets</h2>
    <form method="POST">
        <div class="mb-3">
            <label>Select Route:</label>
            <select class="form-control" name="rid" required onchange="this.form.submit()">
                <option value="">Select Route</option>
                <?php while ($route = $routes_result->fetch_assoc()): ?>
                    <option value="<?= $route['rid'] ?>" <?= isset($_POST['rid']) && $_POST['rid'] == $route['rid'] ? 'selected' : '' ?>>
                        <?= $route['from_location'] ?> to <?= $route['to_location'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
    </form>
    
    <?php if (!empty($tickets)): ?>
        <h4>Available Tickets</h4>
        <table class="table table-bordered">
            <thead>
                <tr>
                   
                    <th>Bus Name</th>
                    <th>Bus No</th>
                    <th>Departure Date</th>
                    <th>Departure Time</th>
                    <th>Arrival Time</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tickets as $ticket): ?>
                    <tr>
                        
                        <td><?= $ticket['bus_name'] ?></td>
                        <td><?= $ticket['bus_no'] ?></td>
                        <td><?= $ticket['departure_date'] ?></td>
                        <td><?= $ticket['departure_time'] ?></td>
                        <td><?= $ticket['arrival_time'] ?></td>
                        <td>
                            <form method="POST" onsubmit="return confirm('Are you sure you want to delete this ticket?');">
                                <input type="hidden" name="tid" value="<?= $ticket['tid'] ?>">
                                <button type="submit" name="delete_ticket" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
</div>
                </div>
</body>
</html>
