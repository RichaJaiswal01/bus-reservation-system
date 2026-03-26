<?php 
    session_start();
    include("connection.php");
    if(!isset($_SESSION['username'])){
        header("Location: adminLogin.php");  
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Manage Routes</title>
    <link rel="stylesheet" href="css/slide.css">
</head>
<body>

    <div class="sidebar">
        <header>
            <p><?php echo $_SESSION['username']; ?></p>
        </header>
        <ul>
            <li><a href="adminDash.php">Dashboard</a></li>
            <li><a href="ManageRoute.php">Manage Routes</a></li>
            <li><a href="ManageBuses.php">Manage Buses</a></li>
            <li><a href="ManageBooking.php">Manage Bookings</a></li>
            <li><a href="adminLogout.php">Logout</a></li>
        </ul>
    </div>

    <div class="content">
        <div class="header">
            <h1>Manage Routes of Buses</h1>
        </div>

        <?php
            // Fetch data from route table including both total_seats and available_seats
            $sqlget = "SELECT id, Source, destination, bus_name, bus_number, departure_date, 
                       DATE_FORMAT(departure_time, '%h:%i %p') AS departure_time, 
                       total_seats, available_seats, cost 
                       FROM route";

            $sqldata = mysqli_query($conn, $sqlget) or die('Error getting data');

            echo "<table class='table'>";
            echo "<tr>
                    <th>ID</th>
                    <th>Source</th>
                    <th>Destination</th>
                    <th>Bus Name</th>
                    <th>Bus Number</th>
                    <th>Departure Date</th>
                    <th>Departure Time</th>
                    <th>Seats</th>
                    <th>Cost</th>
                    <th>Update</th>
                    <th>Delete</th>
                </tr>";

            while ($row = mysqli_fetch_assoc($sqldata)) {

                $route_id       = $row['id'];
                $total_seats    = (int) $row['total_seats'];
                $departure_date = $row['departure_date'];

                // Count booked seats from bookings table for this route
                $booking_query = "SELECT COUNT(*) AS booked_seats 
                                  FROM bookings 
                                  WHERE bus_id = '$route_id' 
                                  AND trip_date = '$departure_date' 
                                  AND status = 'booked'";
                $booking_result = mysqli_query($conn, $booking_query);
                $booked_row     = mysqli_fetch_assoc($booking_result);
                $booked_seats   = (int)($booked_row['booked_seats'] ?? 0);

                // Calculate available seats dynamically
                $available_seats = $total_seats - $booked_seats;
                if ($available_seats < 0) $available_seats = 0;

                // Calculate percentage for progress bar
                $percentage = ($total_seats > 0) ? ($available_seats / $total_seats) * 100 : 0;

                // Color the progress bar based on availability
                if ($percentage > 50) {
                    $bar_color = '#4CAF50'; // green
                } elseif ($percentage > 20) {
                    $bar_color = '#FF9800'; // orange
                } else {
                    $bar_color = '#F44336'; // red
                }

                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['Source']}</td>
                        <td>{$row['destination']}</td>
                        <td>{$row['bus_name']}</td>
                        <td>{$row['bus_number']}</td>
                        <td>{$row['departure_date']}</td>
                        <td>{$row['departure_time']}</td>
                        <td>
                            <div class='seats-info'>
                                <span>{$available_seats} / {$total_seats} Available</span>
                                <div class='progress-bar'>
                                    <div class='progress' style='width: {$percentage}%; background-color: {$bar_color};'></div>
                                </div>
                                <span style='font-size:11px; color:#888;'>{$booked_seats} booked</span>
                            </div>
                        </td>
                        <td>{$row['cost']}</td>
                        <td><a class='btn btn-update' href='updateRoute.php?id={$row['id']}'>Update</a></td>
                        <td><a class='btn btn-delete' href='deleteRoute.php?id={$row['id']}'>Delete</a></td>
                    </tr>";
            }

            echo "</table>";
        ?>

        <a href="Addroute.php">
            <button class="btn-add">Add Route</button>
        </a>
    </div>
</body>
</html>