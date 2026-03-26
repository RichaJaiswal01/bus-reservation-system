<?php 
session_start();
include("connection.php"); 

$error = "";

if (isset($_POST['login'])) {
    $username = trim($_POST['Admin_username']);
    $password = trim($_POST['Admin_password']);

    $passwordPattern = "/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[\W_])/";

    if (strlen($password) < 8 || strlen($password) > 20) {
        $error = "Password must be between 8 and 20 characters.";
    } elseif (!preg_match($passwordPattern, $password)) {
        $error = "Password must contain at least 1 uppercase, 1 lowercase, 1 special character and 1 number.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT * FROM admin WHERE username=?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            // Plain text password comparison
            if ($password === $row['password']) {
                $_SESSION['username'] = $username;
                header("Location: adminDash.php");
                exit();
            } else {
                $error = "Incorrect username or password!";
            }
        } else {
            $error = "Incorrect username or password!";
        }

        mysqli_stmt_close($stmt);
    }
}

include("nav.php"); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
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
<section class="login-section">
    <div class="login-container">
        <h2>Admin Login</h2>

        <?php if (!empty($error)) { echo "<p class='error-msg'><i class='fas fa-exclamation-circle'></i> " . htmlspecialchars($error) . "</p>"; } ?>

        <form method="POST" autocomplete="off">
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input 
                    type="text" 
                    name="Admin_username" 
                    placeholder="Enter Admin Username"
                    value="<?php echo isset($_POST['Admin_username']) ? htmlspecialchars($_POST['Admin_username']) : ''; ?>"
                    required>
            </div>

            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input 
                    type="password" 
                    name="Admin_password" 
                    id="adminPassword" 
                    placeholder="Enter Password" 
                    required>
                <i class="fas fa-eye toggle-password" onclick="toggleVisibility('adminPassword', this)"></i>
            </div>

            <button type="submit" name="login">
                <i class="fas fa-sign-in-alt"></i> Login
            </button>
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