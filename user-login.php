<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("connection.php");

$error = "";
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (!empty($username) && !empty($password)) {
        $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($result && mysqli_num_rows($result) > 0) {
            $user_data = mysqli_fetch_assoc($result);

            if (trim($user_data['password']) === trim($password)) {
                $_SESSION['user_id'] = $user_data['user_id'];
                header("Location: userHome.php");
                exit();
            } else {
                $error = "Wrong username or password!";
            }
        } else {
            $error = "Wrong username or password!";
        }

        mysqli_stmt_close($stmt);
    } else {
        $error = "Please enter username and password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Login</title>

    <link rel="stylesheet" href="css/register.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #4e73df, #1cc88a);
        }

        .login-section {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 450px;
            background: #ffffff;
            padding: 40px 35px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
            text-align: center;
        }

        .login-container h2 {
            margin-bottom: 25px;
            color: #333;
            font-weight: 600;
        }

        .input-group {
            position: relative;
            width: 100%;
            margin-bottom: 20px;
        }

        .input-group .fa-user,
        .input-group .fa-lock {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            color: #4e73df;
        }

        .input-group input {
            width: 100%;
            padding: 12px 45px 12px 40px;
            border: 1px solid #ddd;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
            box-sizing: border-box;
            transition: border 0.3s;
        }

        .input-group input:focus {
            border-color: #4e73df;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);
            cursor: pointer;
            color: #999;
        }

        .toggle-password:hover {
            color: #4e73df;
        }

        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #4e73df, #224abe);
            border: none;
            border-radius: 8px;
            color: #fff;
            font-weight: 500;
            font-size: 15px;
            cursor: pointer;
            transition: background 0.3s;
        }

        button:hover {
            background: linear-gradient(135deg, #2e59d9, #1a3cad);
        }

        .login-container p {
            margin-top: 18px;
            font-size: 14px;
        }

        .login-container a {
            color: #4e73df;
            text-decoration: none;
            font-weight: 500;
        }

        .login-container a:hover {
            text-decoration: underline;
        }

        .error-msg {
            color: red;
            background: #ffe5e5;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 13px;
        }
    </style>
</head>

<body>

<?php include("nav.php"); ?>

<section class="login-section">
    <div class="login-container">
        <h2>User Login</h2>

        <?php if (!empty($error)) { echo "<p class='error-msg'><i class='fas fa-exclamation-circle'></i> " . htmlspecialchars($error) . "</p>"; } ?>

        <form method="POST" autocomplete="off">
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input 
                    type="text" 
                    name="username" 
                    placeholder="Username"
                    value="<?php echo isset($_POST['username']) ? htmlspecialchars(trim($_POST['username'])) : ''; ?>"
                    required>
            </div>

            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input 
                    type="password" 
                    name="password" 
                    id="password" 
                    placeholder="Password" 
                    required>
                <i class="fas fa-eye toggle-password" onclick="toggleVisibility('password', this)"></i>
            </div>

            <button type="submit">Login</button>
            <p>Don't have an account? <a href="registration.php">Register</a></p>
        </form>
    </div>
</section>

<?php include("footer.php"); ?>

<script>
function toggleVisibility(inputId, icon) {
    const input = document.getElementById(inputId);
    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        input.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}
</script>

</body>
</html>