<?php 
session_start();
include("connection.php");

// 🔒 Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login first!'); window.location.href='login.php';</script>";
    exit;
}

// Check if the `id` is provided in the URL
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']); // ✅ Sanitize input

    // 🔒 Prevent users from editing other profiles
    if ($id != $_SESSION['user_id']) {
        echo "<script>alert('Unauthorized access!'); window.location.href='profile.php';</script>";
        exit;
    }

    // Fetch user data using prepared statement
    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE user_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) > 0) {
        $user_data = mysqli_fetch_assoc($result);
    } else {
        echo "<script>alert('User not found!'); window.location.href='profile.php';</script>";
        exit;
    }
} else {
    echo "<script>alert('Invalid user ID!'); window.location.href='profile.php';</script>";
    exit;
}

// Handle form submission
if (isset($_POST['updateprofile'])) {
    $id       = mysqli_real_escape_string($conn, $_POST['id']);
    $fname    = mysqli_real_escape_string($conn, $_POST['fname']);
    $lname    = mysqli_real_escape_string($conn, $_POST['lname']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $username = mysqli_real_escape_string($conn, $_POST['user_name']);

    // ✅ Use prepared statement for UPDATE
    if (!empty($_POST['password'])) {
        // 🔒 Hash the password
        $hashed_password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $stmt = mysqli_prepare($conn, "UPDATE users SET First_Name=?, Last_Name=?, email=?, username=?, password=? WHERE user_id=?");
        mysqli_stmt_bind_param($stmt, "sssssi", $fname, $lname, $email, $username, $hashed_password, $id);
    } else {
        // Don't update password if field is empty
        $stmt = mysqli_prepare($conn, "UPDATE users SET First_Name=?, Last_Name=?, email=?, username=? WHERE user_id=?");
        mysqli_stmt_bind_param($stmt, "ssssi", $fname, $lname, $email, $username, $id);
    }

    $query_run = mysqli_stmt_execute($stmt);

    if ($query_run) {
        echo "<script>
            window.alert('Successfully updated your profile!');
            window.location.href='profile.php';
        </script>";
    } else {
        echo '<script>alert("Profile not updated! Try again.")</script>';
    }
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="utf-8">
    <title>Update Profile</title>
    <link rel="stylesheet" href="css/addroute.css">
</head>
<body>

<div class="wrapper">
    <div class="registration_form">
        <div class="title">Update Your Profile</div>
        <form action="#" method="POST">
            <div class="form_wrap">
                <div class="input_grp">

                    <div class="input_wrap">
                        <label for="title">Id</label>
                        <input type="number" id="title" name="id" class="idclass" 
                               value="<?php echo htmlspecialchars($user_data['user_id']); ?>" readonly>
                    </div>

                    <div class="input_wrap">
                        <label for="fname">First Name</label>
                        <input type="text" id="fname" name="fname" 
                               value="<?php echo htmlspecialchars($user_data['First_Name']); ?>" 
                               placeholder="First Name" required>
                    </div>

                    <div class="input_wrap">
                        <label for="lname">Last Name</label>
                        <input type="text" id="lname" name="lname" 
                               value="<?php echo htmlspecialchars($user_data['Last_Name']); ?>" 
                               placeholder="Last Name">
                    </div>

                    <div class="input_wrap">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" 
                               value="<?php echo htmlspecialchars($user_data['email']); ?>" 
                               placeholder="E-mail" required>
                    </div>

                    <div class="input_wrap">
                        <label for="user_name">Username</label>
                        <input type="text" id="user_name" name="user_name" 
                               value="<?php echo htmlspecialchars($user_data['username']); ?>" 
                               placeholder="Username" required>
                    </div>

                    <div class="input_wrap">
                        <label for="password">
                            New Password 
                            <small style="color:gray;">(leave blank to keep current)</small>
                        </label>
                        <!-- ✅ Never pre-fill password -->
                        <input type="password" id="password" name="password" 
                               placeholder="Enter new password (optional)">
                    </div>

                    <div class="input_wrap">
                        <input type="submit" value="Update Now" class="submit_btn" name="updateprofile">
                    </div>

                </div>
            </div>
        </form>
    </div>
</div>

</body>
</html>