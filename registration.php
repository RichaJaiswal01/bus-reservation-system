<?php
session_start();
include("connection.php");
include("nav.php");

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $fname = $_POST['first_name'];
    $lname = $_POST['last_name'];
    $email = $_POST['email'];
    $user_name = $_POST['username'];
    $password = $_POST['password'];

    // $passwordPattern = "/^(?=.[A-Z])(?=.[a-z])(?=.\d)(?=.[\W_]).{8,20}$/";
    $passwordPattern = "/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[^a-zA-Z0-9]).{8,20}$/";

    if (!empty($user_name) && !empty($password) && !is_numeric($user_name)) {

        if (!preg_match($passwordPattern, $password)) {

            echo "<script>
            alert('Password must contain uppercase, lowercase, digit and special character.');
            </script>";

        } else {

            $query = "INSERT INTO users (First_Name, Last_Name, username, email, password)
            VALUES ('$fname','$lname','$user_name','$email','$password')";

            if (mysqli_query($conn, $query)) {

                echo "<script>
                window.location.href='user-login.php';
                </script>";

                exit();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Registration</title>

<link rel="stylesheet" href="css/register.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

/* Update the body to allow for the navbar height */
body {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    background: linear-gradient(135deg, #4e73df, #1cc88a);
}

/* Push this container down so it doesn't hide under the nav */
.main-content {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    padding-top: 80px;    /* This pushes the form below the navbar */
    padding-bottom: 40px; /* Gives some breathing room before the footer */
}

.signup-container{
width:100%;
max-width:450px;
background:#fff;
padding:40px 35px;
border-radius:15px;
box-shadow:0 15px 35px rgba(0,0,0,0.15);
}

.signup-container h2{
text-align:center;
margin-bottom:25px;
color:#333;
}

.signup-form .input-row{
display:flex;
gap:15px;
}

.input-group{
position:relative;
width:100%;
margin-bottom:20px;
}


.input-group i{
position:absolute;
top:50%;
left:15px;
transform:translateY(-50%);
color:#4e73df;
}

.input-group input{
width:100%;
padding:12px 15px 12px 40px;
border:1px solid #ddd;
border-radius:8px;
outline:none;
}

button{
width:100%;
padding:12px;
background:linear-gradient(135deg,#4e73df,#224abe);
border:none;
border-radius:8px;
color:#fff;
cursor:pointer;
}

.signup-container p{
text-align:center;
margin-top:15px;
}

.signup-container a{
color:#4e73df;
text-decoration:none;
}

</style>


</head>

<body>

<div class="main-content">

<div class="signup-container">

<h2>SIGN UP FOR BUS TICKET</h2>

<form method="post" class="signup-form">

<div class="input-row">

<div class="input-group">
<i class="fas fa-user"></i>
<input type="text" name="first_name" placeholder="First Name" required>
</div>

<div class="input-group">
<i class="fas fa-user"></i>
<input type="text" name="last_name" placeholder="Last Name" required>
</div>

</div>

<div class="input-group">
<i class="fas fa-envelope"></i>
<input type="email" name="email" placeholder="Email Address" required>
</div>

<div class="input-group">
<i class="fas fa-user"></i>
<input type="text" name="username" placeholder="Username" required>
</div>

<div class="input-group">
<i class="fas fa-lock"></i>
<input type="password" name="password" placeholder="Password" required>
</div>

<button type="submit">REGISTER NOW</button>

<p style="color:black;">
Already have an account?
<a href="user-login.php">Login</a>
</p>

</form>

</div>

</div>

<?php include("footer.php"); ?>

</body>
</html>