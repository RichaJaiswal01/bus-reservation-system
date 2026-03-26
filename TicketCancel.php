<?php
session_start();
include("userNav.php");
include("connection.php");

// Check authentication
if(!isset($_SESSION['user_id'])) {
    header("Location: user-login.php");
    exit();
}

// Handle cancellation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bus_id']) && isset($_POST['seat_numbers'])) {
    $bus_id = $_POST['bus_id'];
    $seat_numbers = explode(',', $_POST['seat_numbers']); // e.g. "3,7,12" -> [3, 7, 12]
    $user_id = $_SESSION['user_id'];
    $trip_date = $_POST['trip_date'];

    // Check departure time
    $departure_time = new DateTime($trip_date);
    $current_time = new DateTime();
    $interval = $current_time->diff($departure_time);
    $hours = $interval->h + ($interval->days * 24);

    if ($hours > 6) {
        $all_cancelled = true;
        foreach ($seat_numbers as $seat_number) {
            $seat_number = trim($seat_number);
            $delete_stmt = $conn->prepare("DELETE FROM bookings WHERE bus_id = ? AND seat_number = ? AND user_id = ?");
            $delete_stmt->bind_param("isi", $bus_id, $seat_number, $user_id);
            if (!$delete_stmt->execute()) {
                $all_cancelled = false;
            }
        }
        if ($all_cancelled) {
            echo "<script>window.alert('Ticket(s) Cancelled Successfully!'); window.location.href='TicketCancel.php';</script>";
        } else {
            echo "<script>window.alert('Some tickets could not be cancelled.'); window.location.href='TicketCancel.php';</script>";
        }
    } else {
        echo "<script>window.alert('Cannot cancel ticket within 6 hours of departure!'); window.location.href='TicketCancel.php';</script>";
    }
}

// Fetch bookings grouped by bus, route, trip_date — seats combined into one row
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("
    SELECT b.bus_id, bus.bus_number, b.route, b.trip_date, b.passengers, b.status,
           GROUP_CONCAT(b.seat_number ORDER BY b.seat_number ASC SEPARATOR ', ') AS seat_numbers
    FROM bookings b
    JOIN bus ON b.bus_id = bus.id
    WHERE b.user_id = ?
    GROUP BY b.bus_id, b.route, b.trip_date, b.passengers, b.status
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cancel Ticket</title>
    <link rel="stylesheet" href="css/slide.css">
</head>
<body>
    <div class="container">

        <div class="header" style="margin-top:60px;">
            <h1>Ticket Cancellation</h1>
        </div>

        <?php if ($result->num_rows === 0): ?>
            <p style="text-align:center; margin-top:20px;">No bookings found.</p>
        <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Bus Number</th>
                    <th>Route</th>
                    <th>Seat Number(s)</th>
                    <th>Trip Date</th>
                    <th>Passengers</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['bus_number']) ?></td>
                        <td><?= htmlspecialchars($row['route']) ?></td>
                        <td><?= htmlspecialchars($row['seat_numbers']) ?></td>
                        <td><?= htmlspecialchars($row['trip_date']) ?></td>
                        <td><?= htmlspecialchars($row['passengers']) ?></td>
                        <td><?= htmlspecialchars($row['status']) ?></td>
                        <td>
                            <form method="POST">
                                <input type="hidden" name="bus_id" value="<?= $row['bus_id'] ?>">
                                <input type="hidden" name="seat_numbers" value="<?= htmlspecialchars($row['seat_numbers']) ?>">
                                <input type="hidden" name="trip_date" value="<?= htmlspecialchars($row['trip_date']) ?>">
                                <button type="submit" class="btn btn-delete">Cancel All</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php endif; ?>

    </div>
</body>
</html>