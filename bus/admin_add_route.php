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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $from_location = trim($_POST['from_location']);
    $to_location = trim($_POST['to_location']);
    $estimate_time = trim($_POST['estimate_time']);

    if (!empty($from_location) && !empty($to_location) && !empty($estimate_time)) {
        $sql = "INSERT INTO Routes (from_location, to_location, estimate_time) 
                VALUES ('$from_location', '$to_location', '$estimate_time')";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Route added successfully'); window.location.href='admin_add_route.php';</script>";
        } else {
            echo "<script>alert('Error adding route');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Route</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .wrapper { display: flex; }
        .sidebar { width: 250px; background: orange; color: white; height: 100vh; padding: 20px; position: fixed; top: 0; left: 0; }
        .sidebar h3 { text-align: center; padding-bottom: 20px; }
        .sidebar ul { list-style: none; padding: 0; }
        .sidebar ul li { padding: 10px; border-bottom: 1px solid #474f57; }
        .sidebar ul li a { color: white; text-decoration: none; display: block; }
        .sidebar ul li a:hover { background: #495057; border-radius: 5px; }
        .content { margin-left: 260px; padding: 20px; width: 100%; }
        .table-hover tbody tr:hover { background-color: #f1f1f1; }
        .card { border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); }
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
            <h2>Add New Route</h2>
            <form method="POST">
                <div class="mb-3">
                    <label>From</label>
                    <input type="text" class="form-control" name="from_location" required>
                </div>
                <div class="mb-3">
                    <label>To</label>
                    <input type="text" class="form-control" name="to_location" required>
                </div>
                <div class="mb-3">
                    <label>Estimated Time:</label>
                    <input type="text" class="form-control" name="estimate_time" required>
                </div>
                <button type="submit" class="btn btn-warning">Add Route</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
