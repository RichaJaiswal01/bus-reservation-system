<?php
session_start();
include("userNav.php");
include("connection.php");

// Check if bus_id is provided
if (!isset($_GET['bus_id']) || !isset($_SESSION['search_results'])) {
    header("Location: userHome.php");
    exit();
}

$bus_id = $_GET['bus_id'];
$results = $_SESSION['search_results'];
$bus = null;

// Find the selected bus from search results
foreach ($results as $item) {
    if ($item['id'] == $bus_id) {
        $bus = $item;
        break;
    }
}

if (!$bus) {
    header("Location: userHome.php");
    exit();
}

// Fetch total_seats and cost from the route table
$total_seats = $bus['total_seats'] ?? 0;
$cost_per_seat = $bus['cost'] ?? 0;

// Delete pending bookings older than 1 minute
$query = "DELETE FROM bookings WHERE status = 'pending' AND created_at < (NOW() - INTERVAL 1 MINUTE)";
$conn->query($query);

// Fetch booked and pending seats from the bookings table
$booked_seats = [];
$pending_seats = [];
$query = "SELECT seat_number, status FROM bookings WHERE bus_id = ? AND (status = 'booked' OR status = 'pending')";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $bus_id);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    if ($row['status'] === 'booked') {
        $booked_seats[] = $row['seat_number'];
    } elseif ($row['status'] === 'pending') {
        $pending_seats[] = $row['seat_number'];
    }
}
$stmt->close();

// Calculate available seats
$available_seats = $total_seats - count($booked_seats) - count($pending_seats);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bus Seat Selection</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #0a1f3d;
            color: white;
            margin: 0;
            padding: 0;
            padding-top: 80px;
            min-height: 100vh;
        }

        .container {
            max-width: 600px;
            margin: 10px auto;
            padding: 30px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }

        h2 {
            text-align: center;
            color: #fff;
            margin-bottom: 30px;
            font-size: 2.2em;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .bus-info {
            margin-bottom: 25px;
            padding: 20px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .bus-info h3 {
            margin: 0;
            font-size: 1.5em;
            color: #89cff0;
        }

        .bus-info p {
            margin: 10px 0;
            font-size: 16px;
        }

        .legend {
            display: flex;
            justify-content: space-around;
            margin-bottom: 20px;
            padding: 15px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
        }

        .legend div {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .legend div span {
            width: 15px;
            height: 15px;
            border-radius: 4px;
            display: inline-block;
        }

        .legend .selected { background-color: #4CAF50; }
        .legend .available { background-color: white; }
        .legend .booked { background-color: gray; }

        .seat-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 25px;
        }

        .seat {
            width: 20px;
            height: 20px;
            text-align: center;
            line-height: 20px;
            border-radius: 4px;
            cursor: pointer;
            background-color: white;
            color: black;
            font-size: 12px;
            transition: all 0.3s ease;
        }

        .seat.booked {
            background-color: gray;
            color: white;
            cursor: not-allowed;
        }

        .seat.selected {
            background-color: #4CAF50;
            color: white;
        }

        .footer {
            margin-top: 20px;
            padding: 20px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer .total-price {
            font-size: 16px;
        }

        .book-now {
            padding: 12px 25px;
            background: linear-gradient(135deg, #89cff0, #1e90ff);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .book-now:disabled {
            background: gray;
            cursor: not-allowed;
        }

        .book-now:hover:not(:disabled) {
            background: linear-gradient(135deg, #1e90ff, #89cff0);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(30, 144, 255, 0.4);
        }

        @media (max-width: 768px) {
            .container {
                margin: 20px;
                padding: 20px;
            }

            .legend {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .footer {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2><i class="fas fa-chair"></i> Select Your Seat</h2>
        <div class="bus-info">
            <h3><?= htmlspecialchars($bus['bus_name']) ?> (Bus No: <?= htmlspecialchars($bus['bus_number']) ?>)</h3>
            <p><i class="fas fa-money-bill-wave"></i> Cost per Seat: NPR <?= htmlspecialchars($cost_per_seat) ?></p>
            <p><i class="fas fa-chair"></i> Available Seats: <?= htmlspecialchars($available_seats) ?>/<?= htmlspecialchars($total_seats) ?></p>
        </div>

        <div class="legend">
            <div><span class="selected"></span> Selected</div>
            <div><span class="available"></span> Available</div>
            <div><span class="booked"></span> Booked</div>
        </div>

        <div class="seat-grid"></div>

        <div class="footer">
            <div>
                <p>Selected Seat(s): <span id="selected-seats">Not selected</span></p>
                <p>Total Price: <span id="total-price">NPR 0</span></p>
            </div>
            <form action="AddBooking.php" method="POST" id="bookingForm">
                <input type="hidden" name="selected_bus" value='<?= json_encode($bus); ?>'>
                <input type="hidden" name="selected_seats" id="hidden-seats" value="">
                <input type="hidden" name="total_amount" id="hidden-amount" value="">
                <button type="submit" class="book-now" id="book-now" disabled>BOOK NOW</button>
            </form>
        </div>
    </div>

    <script>
        const seatGrid = document.querySelector('.seat-grid');
        const selectedSeatsEl = document.getElementById('selected-seats');
        const totalPriceEl = document.getElementById('total-price');
        const bookNowBtn = document.getElementById('book-now');
        const hiddenSeats = document.getElementById('hidden-seats');
        const hiddenAmount = document.getElementById('hidden-amount');

        let selectedSeats = [];
        let seatPrice = <?= json_encode($cost_per_seat); ?>;
        let bookedSeats = <?= json_encode($booked_seats); ?>;
        let pendingSeats = <?= json_encode($pending_seats); ?>;

        let seatNumber = 1;
        const totalSeats = <?= json_encode($total_seats); ?>;
        const rows = Math.ceil(totalSeats / 4);

        // Generate seat grid
        for (let row = 0; row < rows; row++) {
            for (let col = 1; col <= 4; col++) {
                if (seatNumber > totalSeats) break;

                const seatDiv = document.createElement('div');
                seatDiv.classList.add('seat');
                seatDiv.dataset.seat = seatNumber;
                seatDiv.textContent = seatNumber;

                if (bookedSeats.includes(seatNumber)) {
                    seatDiv.classList.add('booked');
                    seatDiv.style.pointerEvents = "none"; // Disable clicking
                } else if (pendingSeats.includes(seatNumber)) {
                    seatDiv.classList.add('pending');
                    seatDiv.style.pointerEvents = "none"; // Disable clicking
                } else {
                    seatDiv.classList.add('available');
                }

                seatGrid.appendChild(seatDiv);
                seatNumber++;
            }
        }

        // Handle seat selection
        seatGrid.addEventListener('click', (e) => {
            const seat = e.target;

            if (seat.classList.contains('available')) {
                const seatNo = parseInt(seat.dataset.seat);

                if (seat.classList.contains('selected')) {
                    seat.classList.remove('selected');
                    selectedSeats = selectedSeats.filter(s => s !== seatNo);
                } else {
                    seat.classList.add('selected');
                    selectedSeats.push(seatNo);
                }

                updateSelection();
            }
        });

        function updateSelection() {
            selectedSeatsEl.textContent = selectedSeats.length > 0 ? selectedSeats.join(', ') : 'Not selected';
            const totalPrice = selectedSeats.length * seatPrice;
            totalPriceEl.textContent = `NPR ${totalPrice}`;

            hiddenSeats.value = JSON.stringify(selectedSeats);
            hiddenAmount.value = totalPrice;

            bookNowBtn.disabled = selectedSeats.length === 0;
        }
    </script>
</body>
</html>