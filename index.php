<?php 
// STEP 1: Add Navigation Bar Here
include("nav.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bus Reservation System - Home</title>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #7facef;
        }

            

        /* Hero Section */
        .hero {
            height: 100vh;
            background: linear-gradient(rgba(14, 13, 13, 0.81), rgba(0,0,0,0.6)),
                        url('image/bus.jpg');
            background-size: cover;
            background-position: center;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
            padding: 20px;
        }

        .hero-content h1 {
            font-size: 50px;
            margin-bottom: 20px;
        }

        .hero-content p {
            font-size: 20px;
            margin-bottom: 30px;
        }

        .btn {
            padding: 12px 30px;
            background-color: #ff7a18;
            color: white;
            text-decoration: none;
            font-weight: bold;
            border-radius: 5px;
            transition: 0.3s;
        }

        .btn:hover {
            background-color: #ff7a18;
        }

        /* Features Section */
        .features {
            padding: 60px 20px;
            text-align: center;
            background: white;
        }

        .features h2 {
            margin-bottom: 40px;
            font-size: 32px;
        }

        .feature-container {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
        }

        .feature-box {
            background: #f5f5f6;
            padding: 30px;
            width: 280px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .feature-box:hover {
            transform: translateY(-10px);
        }

        .feature-box h3 {
            margin-bottom: 15px;
            color: #0517d9;
        }

        .feature-box p {
            font-size: 14px;
            color: #555;
        }

        /* Call To Action */
        .cta {
            padding: 50px;
            text-align: center;
            background: #1a237e;
            color: white;
        }

        .cta a {
            margin-top: 20px;
            display: inline-block;
        }
    </style>
</head>

<body>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <h1>Welcome to Bus Reservation System</h1>
        <p>Book your bus tickets online quickly and easily.</p>
        <a href="login-menu.php" class="btn">Book Now</a>
    </div>
</section>

<!-- Features Section -->
<section class="features">
    <h2>Our Features</h2>

    <div class="feature-container">
        <div class="feature-box">
            <h3>Easy Booking</h3>
            <p>Book bus tickets anytime from anywhere with just a few clicks.</p>
        </div>

        <div class="feature-box">
            <h3>Secure Payment</h3>
            <p>Safe and secure online payment system for all bookings.</p>
        </div>

        <div class="feature-box">
            <h3>Instant Confirmation</h3>
            <p>Get instant ticket confirmation after successful booking.</p>
        </div>
    </div>
</section>

<!-- Call To Action -->
<section class="cta">
    <h2>Ready to Travel?</h2>
    <p>Login now and reserve your seat.</p>
    <a href="login-menu.php" class="btn">Login Now</a>
</section>

<?php
// STEP 2: Add Footer Here
include("footer.php");
?>

</body>
</html>