<?php
session_start();
include("connection.php");
if(!isset($_SESSION['username'])){
    header("Location: adminLogin.php");  
  }

// Fetch data for the specific ID
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Fetch the booking data
    $query = "SELECT * FROM `booking` WHERE id = $id";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $booking = mysqli_fetch_assoc($result);
    } else {
        echo ("<script >
            window.alert('Booking not found!');
            window.location.href='BookingManage.php';
            </script>");
    }
} else {
    echo ("<script >
        window.alert('No Booking ID provided!');
        window.location.href='BookingManage.php';
        </script>");
}

// Handle form submission for updating
if (isset($_POST['updateBooking'])) {
    $id = $_POST['id'];
    $passenger = $_POST['passenger_name'];
    $tel = $_POST['telephone'];
    $email = $_POST['email'];
    $Source = $_POST['Source'];
    $desti = $_POST['Your_destination'];
    $seats_booked = $_POST['seats_booked'];
    
    $query = "UPDATE `booking` 
    SET passenger_name='$passenger', telephone='$tel', email='$email', 
        Source='$Source', Your_destination='$desti', 
        seats_booked='$seats_booked' 
    WHERE id=$id";


    $query_run = mysqli_query($conn, $query);

    if ($query_run) {
        echo ("<script>
            window.alert('Successfully updated the booking!');
            window.location.href='BookingManage.php';
            </script>");
    } else {
        echo '<script>alert("Booking not updated!")</script>';
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Booking</title>
    <link rel="stylesheet" href="css/addroute.css">
    <link rel="stylesheet" href="css/slide.css">
</head>
<body>
    <div class="sidebar">
        <header>
            <img src="image/img.jpg">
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
                <div class="title">Update Passenger Booking...</div>

                <form action="#" method="POST">
                    <div class="form_wrap">
                        <div class="input_wrap">
                            <label for="id">ID</label>
                            <input type="number" id="id" name="id" value="<?php echo $booking['id']; ?>" readonly>
                        </div>
                        
                        <div class="input_wrap">
                            <label for="passenger_name">Passenger Name</label>
                            <input type="text" id="passenger_name" name="passenger_name" value="<?php echo $booking['passenger_name']; ?>" required>
                        </div>

                        <div class="input_wrap">
                            <label for="telephone">Telephone</label>
                            <input type="text" id="telephone" name="telephone" value="<?php echo $booking['telephone']; ?>" required>
                        </div>

                        <div class="input_wrap">
                            <label for="email">E-mail</label>
                            <input type="email" id="email" name="email" value="<?php echo $booking['email']; ?>" required>
                        </div>

                        <div class="input_wrap">
                            <label for="Source">Source</label>
                            <input type="text" id="Source" name="Source" value="<?php echo $booking['Source']; ?>" required>
                        </div>

                        <div class="input_wrap">
                            <label for="Your_destination">Your Destination</label>
                            <input type="text" id="Your_destination" name="Your_destination" value="<?php echo $booking['Your_destination']; ?>" required>
                        </div>
                        <div class="input_wrap">
            <label for="seats_booked">Seats Booked</label>
            <input type="number" id="seats_booked" name="seats_booked" value="<?php echo $booking['seats_booked']; ?>" required>
        </div>

                        <div class="input_wrap">
                            <input type="submit" value="Update Now" class="submit_btn" name="updateBooking">
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
