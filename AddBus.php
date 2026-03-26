<?php 
session_start();
include("connection.php");

// Check login
if(!isset($_SESSION['username'])){
    header("Location: adminLogin.php");  
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bus Adding</title>
    <link rel="stylesheet" href="css/addroute.css">
    <link rel="stylesheet" href="css/slide.css">
</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
    <header>
        <p><?php echo $_SESSION['username']; ?></p>
    </header>
    <ul>
        <li><a href="adminDash.php">Dashboard</a></li>
        <li><a href="ManageRoute.php">Manage Route</a></li>
        <li><a href="ManageBuses.php">Manage Buses</a></li>
        <li><a href="ManageBooking.php">Manage Booking</a></li>
        <li><a href="PaymentManage.php">Transactions</a></li>
        <li><a href="adminLogout.php">Logout</a></li>
    </ul>
</div>

<div class="sidebar2">

<?php 
if (isset($_POST['AddBus'])) {

    // Get form data
    $nameOFbus = $_POST['bus_name'];
    $tel = $_POST['tel'];
    $bus_number = $_POST['bus_number'];
    $total_seat = $_POST['total_seat'];

    if ($conn->connect_error) {
        die('Connection Failed: ' . $conn->connect_error);
    }

    // Check duplicate bus number
    $checkQuery = "SELECT * FROM bus WHERE Bus_Number = ?";
    $stmt = $conn->prepare($checkQuery);
    $stmt->bind_param("s", $bus_number);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo ("<script>
            alert('Bus Number already exists!');
            window.location.href='AddBus.php';
        </script>");
    } else {

        // Insert data
        $insertQuery = $conn->prepare("INSERT INTO bus (Bus_Name, Tel, Bus_Number, Total_Seats) VALUES (?, ?, ?, ?)");
        $insertQuery->bind_param("sssi", $nameOFbus, $tel, $bus_number, $total_seat);
        $insertQuery->execute();

        echo ("<script>
            alert('Bus Added Successfully!');
            window.location.href='ManageBuses.php';
        </script>");

        $insertQuery->close();
    }

    $stmt->close();
    $conn->close();
}
?>

<!-- Form -->
<div class="wrapper">
    <div class="registration_form">
        <div class="title">Bus Adding</div>

        <form method="POST">
            <div class="form_wrap">

                <div class="input_wrap">
                    <label>Bus Name</label>
                    <input type="text" name="bus_name" placeholder="Bus Name" required>
                </div>

                <div class="input_wrap">
                    <label>Telephone</label>
                    <input type="tel" name="tel" placeholder="98XXXXXXXX" required>
                </div>

                <div class="input_wrap">
                    <label>Bus Number</label>
                    <input type="text" name="bus_number" 
                           placeholder="e.g., B DE 1234"
                           pattern="[A-Z]{1} [A-Z]{2} \d{4}" 
                           title="Format: B DE 1234" required>
                </div>

                <div class="input_wrap">
                    <label>Total Seats</label>
                    <input type="number" name="total_seat" placeholder="Total Seats" required>
                </div>

                <div class="input_wrap">
                    <input type="submit" value="Add Bus Now" class="submit_btn" name="AddBus">
                </div>

            </div>
        </form>
    </div>
</div>

</div>

</body>
</html>