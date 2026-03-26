<?php
session_start();
include("connection.php");

if(!isset($_SESSION['user_id'])) {
    header("Location: user-login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user data - FIX: changed 'id' to 'user_id'
$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user_data = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html>
<head>
<title>Profile</title>
<style>
body {
    background-image: url(image/6.jpg);
    background-size: cover;
}
.wrapper {
    width: 60%;
    margin: auto;
    margin-top: 100px;
    display: flex;
}
.left {
    width: 30%;
    background: #3A5795;
    padding: 30px;
    text-align: center;
    color: white;
    border-radius: 15px 0 0 15px;
}
.right {
    width: 70%;
    background: white;
    padding: 30px;
    border-radius: 0 15px 15px 0;
}
.left img {
    width: 150px;
    height: 150px;
    border-radius: 50%;
}
.btn3 {
    padding: 10px;
    width: 80%;
    background-color: #F9522E;
    border: none;
    color: white;
    border-radius: 7px;
    margin-top: 10px;
    cursor: pointer;
}
.btn3:hover {
    background-color: orange;
}
</style>
</head>

<body>

<h2 style="text-align:center;">Hello <?php echo $user_data['username']; ?> !!!</h2>

<div class="wrapper">

<div class="left">
    <br><br>
    <a href="userHome.php"><button class="btn3">Home</button></a>
</div>

<div class="right">
    <h3>Account Information</h3>
    <p><b>Username:</b> <?php echo $user_data['username']; ?></p>
    <p><b>Email:</b> <?php echo $user_data['email']; ?></p>
    <p><b>First Name:</b> <?php echo $user_data['First_Name']; ?></p>
    <p><b>Last Name:</b> <?php echo $user_data['Last_Name']; ?></p>

    <h3>Security</h3>

    <!-- FIX: changed 'id' to 'user_id' -->
    <a href="updateProfile.php?id=<?php echo $user_data['user_id']; ?>">
        <button class="btn3">Update</button>
    </a>

    <a href="logout.php">
        <button class="btn3">Logout</button>
    </a>

    <!-- FIX: changed 'id' to 'user_id' -->
    <button class="btn3" onclick="confirmDelete(<?php echo $user_data['user_id']; ?>)">
        Delete Profile
    </button>
</div>
</div>

<script>
function confirmDelete(userId) {
    if (confirm("Are you sure you want to delete your profile? This action cannot be undone!")) {
        window.location.href = "deleteProfile.php?id=" + userId;
    }
}
</script>

</body>
</html>