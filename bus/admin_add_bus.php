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

$routes_result = $conn->query("SELECT * FROM Routes");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $rid = $_POST['rid'];
    $bus_no = $_POST['bus_no'];
    $bus_name = $_POST['bus_name'];
    $price_per_seat = $_POST['price_per_seat']; // Get manual seat price input

    // Insert bus into the Bus table
    $sql = "INSERT INTO Bus (rid, bus_no, bus_name) VALUES ('$rid', '$bus_no', '$bus_name')";

    if ($conn->query($sql) === TRUE) {
        $bus_id = $conn->insert_id; // Get the last inserted bus ID

        // Determine seat pattern based on VIP status
        $is_vip = stripos($bus_name, 'VIP') !== false;
        $seat_pattern = ($is_vip) ? ['A1', 'A2', 'A3', 'B1', 'B2', 'B3', 'C1', 'C2', 'C3', 
                                     'D1', 'D2', 'D3', 'E1', 'E2', 'E3', 'F1', 'F2', 'F3', 
                                     'G1', 'G2', 'G3', 'H1', 'H2', 'H3', 'I1', 'I2', 'I3', 
                                     'J1', 'J2', 'J3', 'K1', 'K2', 'K3']
                                : ['A1', 'A2', 'B1', 'B2', 'C1', 'C2', 'D1', 'D2', 'E1', 'E2', 
                                   'F1', 'F2', 'G1', 'G2', 'H1', 'H2', 'I1', 'I2', 'J1', 'J2', 'K1', 'K2'];

        // Insert seats for the new bus with manually entered price
        foreach ($seat_pattern as $seat_no) {
            $conn->query("INSERT INTO Seats (bid, seat_no, available, price_per_seat) VALUES ('$bus_id', '$seat_no', 1, '$price_per_seat')");
        }

        echo "<script>alert('Bus and seats added successfully'); window.location.href='admin_add_bus.php';</script>";
    } else {
        echo "<script>alert('Error adding bus');</script>";
    }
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
            <h2>Add New Bus</h2>
            <form method="POST">
                <div class="mb-3">
                    <label>Select Route:</label>
                    <select class="form-control" name="rid" required>
                        <option value="">Select Route</option>
                        <?php while ($route = $routes_result->fetch_assoc()): ?>
                            <option value="<?= $route['rid'] ?>"><?= $route['from_location'] ?> to <?= $route['to_location'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Bus Number:</label>
                    <input type="text" class="form-control" name="bus_no" required>
                </div>
                <div class="mb-3">
                    <label>Bus Name:</label>
                    <input type="text" class="form-control" name="bus_name" required>
                </div>
                <div class="mb-3">
                    <label>Price Per Seat:</label>
                    <input type="number" class="form-control" name="price_per_seat" required>
                </div>
                <button type="submit" class="btn btn-warning">Add Bus</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
