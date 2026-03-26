<?php
session_start();
include("userNav.php");

// Check if the session has booking details
if (!isset($_SESSION['ticket_info'])) {
    die("No booking session found. Please go back and book again.");
}

// Retrieve stored session data
$ticket = $_SESSION['ticket_info'];

// Retrieve submitted form data
if (!isset($_POST['full_name']) || !isset($_POST['email']) || !isset($_POST['mobile_number']) || !isset($_POST['boarding_point'])) {
    die("Missing booking details!");
}

$fullName = htmlspecialchars($_POST['full_name']);
$email = htmlspecialchars($_POST['email']);
$mobileNumber = htmlspecialchars($_POST['mobile_number']);
$boardingPoint = htmlspecialchars($_POST['boarding_point']);

// Store user details in session
$_SESSION['user_details'] = [
    'full_name' => $fullName,
    'email' => $email,
    'mobile_number' => $mobileNumber,
    'boarding_point' => $boardingPoint
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* General Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Ensure full-page centering */
        body {
            background: #0a1f3d;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 0;
            padding-top: 80px;
            color: white;
        }

        /* Centering the booking container */
        .container {
            background: rgba(255, 255, 255, 0.1);
            padding: 30px;
            border-radius: 20px;
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            width: 90%;
            max-width: 500px;
            text-align: center;
        }

        h2 {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #89cff0;
        }

        .section {
            background: rgba(255, 255, 255, 0.05);
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 20px;
            text-align: left;
        }

        .section .title {
            font-size: 18px;
            font-weight: bold;
            color: #89cff0;
            margin-bottom: 15px;
        }

        .row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 14px;
            color: #ddd;
        }

        .row span:first-child {
            font-weight: bold;
            color: #89cff0;
        }

        .confirm-btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #89cff0, #1e90ff);
            border: none;
            color: white;
            font-size: 16px;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 20px;
            transition: all 0.3s ease;
        }

        .confirm-btn:hover {
            background: linear-gradient(135deg, #1e90ff, #89cff0);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(30, 144, 255, 0.4);
        }

        .confirm-btn i {
            margin-right: 10px;
        }

        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }

            h2 {
                font-size: 20px;
            }

            .section .title {
                font-size: 16px;
            }

            .row {
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2><i class="fas fa-check-circle"></i> Booking Confirmation</h2>

        <!-- Trip Details Section -->
        <div class="section">
            <div class="title"><i class="fas fa-bus"></i> Trip Details</div>
            <div class="row"><span>Route:</span> <span><?= $ticket['route']; ?></span></div>
            <div class="row"><span>Trip Date:</span> <span><?= $ticket['trip_date']; ?></span></div>
            <div class="row"><span>Ticket Price:</span> <span>NPR <?= $ticket['price']; ?></span></div>
            <div class="row"><span>Boarding Point:</span> <span><?= $boardingPoint; ?></span></div>
        </div>

        <!-- Contact Details Section -->
        <div class="section">
            <div class="title"><i class="fas fa-user"></i> Contact Details</div>
            <div class="row"><span>Full Name:</span> <span><?= $fullName; ?></span></div>
            <div class="row"><span>Email:</span> <span><?= $email; ?></span></div>
            <div class="row"><span>Mobile Number:</span> <span><?= $mobileNumber; ?></span></div>
        </div>

        <form id="paymentForm" action="payment.php" method="POST">

        <!-- Form to submit to payment.php -->
        <form action="payment.php" method="POST">
            <input type="hidden" name="full_name" value="<?= htmlspecialchars($fullName); ?>">
            <input type="hidden" name="email" value="<?= htmlspecialchars($email); ?>">
            <input type="hidden" name="mobile_number" value="<?= htmlspecialchars($mobileNumber); ?>">
            <input type="hidden" name="boarding_point" value="<?= htmlspecialchars($boardingPoint); ?>">
            <!-- <button type="submit" class="confirm-btn"><i class="fas fa-wallet"></i> Proceed to Esewa ePay</button> -->
             <button type="button" class="confirm-btn" onclick="showModal()"><i class="fas fa-wallet"></i> Proceed to Esewa ePay</button>
            <!-- <button type="submit" class="confirm-btn" onclick="return confirmPayment()"><i class="fas fa-wallet"></i> Proceed to Esewa ePay</button> -->
        </form>
    </div>
    <script>
    function confirmPayment() {
        return confirm("Are you sure you want to proceed to Esewa ePay payment?\n\nPlease verify your booking details before confirming.");
    }
</script>

<!-- Custom Modal -->
<div id="confirmModal" style="
    display:none; position:fixed; top:0; left:0; width:100%; height:100%;
    background:rgba(0,0,0,0.6); z-index:9999; justify-content:center; align-items:center;">
    
    <div style="
        background:#0d2a4e; border-radius:15px; padding:30px; width:90%; max-width:380px;
        text-align:center; box-shadow:0 8px 32px rgba(0,0,0,0.5); border:1px solid rgba(137,207,240,0.2);">
        
        <i class="fas fa-wallet" style="font-size:40px; color:#89cff0; margin-bottom:15px;"></i>
        <h3 style="color:#89cff0; margin-bottom:10px;">Confirm Payment</h3>
        <p style="color:#ddd; font-size:14px; margin-bottom:25px;">
            Are you sure you want to proceed to <strong style="color:#89cff0;">Esewa ePay</strong>?<br>
            Please verify your booking details before confirming.
        </p>

        <div style="display:flex; gap:10px; justify-content:center;">
            <!-- Cancel Button -->
            <button onclick="closeModal()" style="
                flex:1; padding:12px; border-radius:8px; border:1px solid #89cff0;
                background:transparent; color:#89cff0; font-size:15px; font-weight:600;
                cursor:pointer; transition:all 0.3s;">
                <i class="fas fa-times"></i> Cancel
            </button>

            <!-- Proceed Button -->
            <button onclick="document.getElementById('paymentForm').submit()" style="
                flex:1; padding:12px; border-radius:8px; border:none;
                background:linear-gradient(135deg,#89cff0,#1e90ff); color:white;
                font-size:15px; font-weight:600; cursor:pointer; transition:all 0.3s;">
                <i class="fas fa-check"></i> Proceed
            </button>
        </div>
    </div>
</div>

<script>
    function showModal() {
        const modal = document.getElementById('confirmModal');
        modal.style.display = 'flex';
    }

    function closeModal() {
        const modal = document.getElementById('confirmModal');
        modal.style.display = 'none';
    }
</script>
</body>
</html>