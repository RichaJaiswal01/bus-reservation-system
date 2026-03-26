<?php
session_start();
include("connection.php");

// Check login
if(!isset($_SESSION['username'])){
    header("Location: adminLogin.php");  
    exit();
}

// Handle UPDATE
if (isset($_POST['BusUpdate'])) {
    $id        = $_POST['id'];
    $busName   = $_POST['bus_name'];
    $tel       = $_POST['tel'];
    $busNumber = $_POST['bus_number'];

    $stmt = $conn->prepare("UPDATE bus SET Bus_Name=?, Tel=?, Bus_Number=? WHERE id=?");
    $stmt->bind_param("sssi", $busName, $tel, $busNumber, $id);
    $query_run = $stmt->execute();
    $stmt->close();

    if ($query_run) {
        echo "<script>
            alert('Successfully updated the bus!');
            window.location.href='ManageBuses.php';
        </script>";
        exit();
    } else {
        echo "<script>alert('Update failed!');</script>";
    }
}

// Get ID from GET or POST
$id = isset($_GET['id']) ? $_GET['id'] : (isset($_POST['id']) ? $_POST['id'] : null);

if (!$id) {
    echo "<script>
        alert('No Bus ID provided!');
        window.location.href='ManageBuses.php';
    </script>";
    exit();
}

// Fetch bus data
$stmt = $conn->prepare("SELECT * FROM bus WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $busData = $result->fetch_assoc();
} else {
    echo "<script>
        alert('Bus not found!');
        window.location.href='ManageBuses.php';
    </script>";
    exit();
}

$stmt->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Buses</title>
    <link rel="stylesheet" href="css/addroute.css">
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
        <li><a href="PaymentManage.php">Transactions</a></li>
        <li><a href="adminLogout.php">Logout</a></li>
    </ul>
</div>

<div class="sidebar2">
    <div class="wrapper">
        <div class="registration_form">
            <div class="title">Buses Update/Edit</div>

            <form method="POST">
                <div class="form_wrap">

                    <div class="input_wrap">
                        <label>ID</label>
                        <input type="number" name="id" value="<?php echo $busData['id'] ?? ''; ?>" readonly>
                    </div>

                    <div class="input_wrap">
                        <label>Bus Name</label>
                        <input type="text" name="bus_name" 
                               value="<?php echo $busData['Bus_Name'] ?? ''; ?>" required>
                    </div>

                    <div class="input_wrap">
                        <label>Telephone</label>
                        <input type="text" name="tel" 
                               value="<?php echo $busData['Tel'] ?? ''; ?>" required>
                    </div>

                    <div class="input_wrap">
                        <label>Bus Number Plate</label>
                        <input type="text" name="bus_number"
                               value="<?php echo $busData['Bus_Number'] ?? ''; ?>"
                               pattern="[A-Z]{1} [A-Z]{2} \d{4}" 
                               title="Format: B DE 1234" required>
                    </div>

                    <div class="input_wrap">
                        <input type="submit" value="Update Bus Now" class="submit_btn" name="BusUpdate">
                    </div>

                </div>
            </form>

        </div>
    </div>
</div>

</body>
</html>