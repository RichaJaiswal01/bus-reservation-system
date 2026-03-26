<?php 
session_start();
include("connection.php");

// 1. Fetch available routes and dates from the database for the JavaScript filter
$available_trips = [];
$date_query = "SELECT Source, destination, departure_date FROM route WHERE departure_date >= CURDATE()";
$date_result = mysqli_query($conn, $date_query);

while ($row = mysqli_fetch_assoc($date_result)) {
    $available_trips[] = [
        'from' => $row['Source'],
        'to' => $row['destination'],
        'date' => $row['departure_date']
    ];
}
$trips_json = json_encode($available_trips);

// Check authentication
if(!isset($_SESSION['user_id'])) {
    header("Location: user-login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['search_bus'])) {
    $from = mysqli_real_escape_string($conn, $_POST['from']);
    $to = mysqli_real_escape_string($conn, $_POST['to']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);

    // Validate date
    if (!empty($date) && strtotime($date) >= strtotime(date('Y-m-d'))) {
        $query = "SELECT * FROM route WHERE Source = '$from' AND destination = '$to' AND departure_date = '$date'";
        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $_SESSION['search_results'] = mysqli_fetch_all($result, MYSQLI_ASSOC);
            header("Location: results.php");
            exit();
        } elseif ($from === $to) {
            echo ("<script>
                window.alert('Source and destination cannot be the same. Please select different locations.');
                window.location.href='userHome.php';
            </script>");
        }
        echo ("<script>
        window.alert('Sorry, no buses found for the selected date. Please choose a different date.');
        window.location.href='userHome.php';
    </script>");
    } 
}
include("userNav.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bus Ticket Search</title>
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
            max-width: 500px;
            margin: 10px auto;
            padding: 35px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }

        h2 {
            text-align: center;
            color: #fff;
            margin-bottom: 20px;
            font-size: 2em;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .input-group {
            margin-bottom: 15px;
            position: relative;
        }

        label {
            display: block;
            margin-bottom: 6px;
            color: #89cff0;
            font-weight: 500;
        }

        .input-icon {
            position: relative;
        }

        .input-icon i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #89cff0;
            z-index: 1;
        }

        select, input[type="date"] {
            width: 100%;
            padding: 12px 12px 12px 40px;
            border: 2px solid rgba(137, 207, 240, 0.3);
            border-radius: 8px;
            font-size: 16px;
            /* background: rgba(255, 255, 255, 0.05); */
            background: #F0F8FF;
            color: black;
            transition: all 0.3s ease;
        }

        select:focus, input[type="date"]:focus {
            outline: none;
            border-color: #89cff0;
            box-shadow: 0 0 15px rgba(137, 207, 240, 0.2);
        }

        button {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #89cff0 0%, #1e90ff 100%);
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 15px;
        }

        button:hover {
            background: linear-gradient(135deg, #1e90ff 0%, #89cff0 100%);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(30, 144, 255, 0.4);
        }

        button i {
            margin-right: 10px;
        }

        input[type="date"]::-webkit-calendar-picker-indicator {
            filter: invert(1);
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .container {
                margin: 15px;
                padding: 25px;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <h2><i class="fas fa-bus"></i> Find Your Journey</h2>
    <form method="POST">
        <div class="input-group">
            <label>From</label>
            <div class="input-icon">
                <i class="fas fa-map-marker-alt"></i>
                <select name="from" id="from" required>
                    <option value="">Select Source</option>
                    <option value="Kathmandu">Kathmandu</option>
                    <option value="Pokhara">Pokhara</option>
                    <option value="Attariya">Attariya</option>
                    <option value="Dhangadhi">Dhangadhi</option>
                </select>
            </div>
        </div>

        <div class="input-group">
            <label>To</label>
            <div class="input-icon">
                <i class="fas fa-map-marker-alt"></i>
                <select name="to" id="to" required>
                    <option value="">Select Destination</option>
                    <option value="Kathmandu">Kathmandu</option>
                    <option value="Pokhara">Pokhara</option>
                    <option value="Attariya">Attariya</option>
                    <option value="Dhangadhi">Dhangadhi</option>
                </select>
            </div>
        </div>

        <div class="input-group">
            <label>Departure Date</label>
            <div class="input-icon">
                <i class="fas fa-calendar-alt"></i>
                <select name="date" id="date" required disabled>
                    <option value="">Select Route First</option>
                </select>
            </div>
        </div>

        <button type="submit" name="search_bus">
            <i class="fas fa-search"></i> Search Buses
        </button>
    </form>
</div>

<script>
// Data from PHP
const availableTrips = <?php echo $trips_json; ?>;

const fromSelect = document.getElementById("from");
const toSelect = document.getElementById("to");
const dateSelect = document.getElementById("date");

function updateDates() {
    const source = fromSelect.value;
    const destination = toSelect.value;

    // Reset date dropdown
    dateSelect.innerHTML = '<option value="">Select Date</option>';
    dateSelect.disabled = true;

    if (source && destination) {
        // Filter trips matching the selected route
        const filteredDates = availableTrips
            .filter(trip => trip.from === source && trip.to === destination)
            .map(trip => trip.date);

        // Remove duplicate dates
        const uniqueDates = [...new Set(filteredDates)];

        if (uniqueDates.length > 0) {
            uniqueDates.forEach(date => {
                let option = document.createElement("option");
                option.value = date;
                option.textContent = date;
                dateSelect.appendChild(option);
            });
            dateSelect.disabled = false;
        } else {
            let option = document.createElement("option");
            option.textContent = "No bus available";
            dateSelect.appendChild(option);
        }
    }

    // Hide destination option if it matches selected source
    const toOptions = toSelect.options;
    for (let i = 0; i < toOptions.length; i++) {
        if (toOptions[i].value === source && source !== "") {
            toOptions[i].style.display = "none";
        } else {
            toOptions[i].style.display = "block";
        }
    }
}

fromSelect.addEventListener("change", updateDates);
toSelect.addEventListener("change", updateDates);
</script>

</body>
</html>