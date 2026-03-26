<?php
session_start();
require('fpdf.php'); // Include FPDF Library
include("connection.php");

// Check if session data exists
if (!isset($_SESSION['ticket_info']) || !isset($_SESSION['user_details'])) {
    die("No booking session found. Please go back and book again.");
}

$ticket = $_SESSION['ticket_info'];
$userDetails = $_SESSION['user_details'];

// Start transaction
$conn->begin_transaction();

try {
    // Update seat status to 'booked' and payment status to 'paid'
    $selectedSeats = $ticket['selected_seats'];
    $bus_id = $ticket['bus_id'];

    foreach ($selectedSeats as $seat) {
        $stmt = $conn->prepare("
            UPDATE bookings 
            SET 
                status = 'booked', 
                payment_status = 'paid',
                boarding_point = ?,
                full_name = ?,
                mobile_number = ?,
                email = ?
            WHERE bus_id = ? AND seat_number = ?
        ");
        
        $stmt->bind_param(
            "ssssii", 
            $userDetails['boarding_point'], 
            $userDetails['full_name'], 
            $userDetails['mobile_number'], 
            $userDetails['email'], 
            $bus_id, 
            $seat
        );
        
        $stmt->execute();
        $stmt->close();
    
    }

    // Commit transaction
    $conn->commit();
} catch (Exception $e) {
    // Rollback transaction on error
    $conn->rollback();
    die("Error updating seat status: " . $e->getMessage());
}

// Ensure "tickets" folder exists
$directory = "tickets";
if (!is_dir($directory)) {
    mkdir($directory, 0777, true);
}

// Function to generate PDF
function generatePDF($ticket, $fullName, $email, $mobileNumber, $boardingPoint) {
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 16);

    // Title
    $pdf->Cell(190, 10, 'Bus Ticket - Booking Confirmation', 1, 1, 'C');
    $pdf->Ln(10);

    // Ticket Information
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(100, 10, 'Passenger Name: ' . $fullName, 0, 1);
    $pdf->Cell(100, 10, 'Email: ' . $email, 0, 1);
    $pdf->Cell(100, 10, 'Mobile: ' . $mobileNumber, 0, 1);
    // $pdf->Cell(100, 10, 'Bus Number: ' . $ticket['bus_number'], 0, 1);
    $pdf->Cell(100, 10, 'Route: ' . $ticket['route'], 0, 1);
    $pdf->Cell(100, 10, 'Trip Date: ' . $ticket['trip_date'], 0, 1);
    $pdf->Cell(100, 10, 'Boarding Point: ' . $boardingPoint, 0, 1);
    $pdf->Cell(100, 10, 'Passengers: ' . $ticket['passengers'], 0, 1);
    $pdf->Cell(100, 10, 'Seat Numbers: ' . $ticket['seat_no'], 0, 1);
    $pdf->Cell(100, 10, 'Ticket Price: NPR ' . $ticket['price'], 0, 1);

    // Notes
    $pdf->Ln(10);
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(0, 10, 'Notes:', 0, 1);
    $pdf->SetFont('Arial', '', 10);
    $pdf->MultiCell(0, 10, '* Seats booked under this ticket are not transferable.');
    $pdf->MultiCell(0, 10, '* This ticket is valid only for the seat number and bus service specified herein.');
    $pdf->MultiCell(0, 10, '* This ticket should be carried during the journey by the passenger whose name is mentioned above.');
    $pdf->MultiCell(0, 10, '* Please keep the ticket safely till the end of the journey.');
    $pdf->MultiCell(0, 10, '* Please show the ticket at the time of checking.');
    $pdf->MultiCell(0, 10, '* Corporation reserves the rights to change/cancel the class of service.');

    // Thank you message
    $pdf->Ln(10);
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->Cell(0, 10, 'Thank you for choosing our service!', 0, 1, 'C');

    // Save PDF file
    $filePath = "tickets/ticket_" . time() . ".pdf";
    $pdf->Output($filePath, 'F'); // Save to server

    return $filePath;
}

// Generate Ticket PDF
$pdfFile = generatePDF($ticket, $userDetails['full_name'], $userDetails['email'], $userDetails['mobile_number'], $userDetails['boarding_point']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #0a1f3d;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 0;
           
        }

        .container {
            background: rgba(255, 255, 255, 0.1);
            padding: 25px;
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

        .success {
            color: #4CAF50;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .btn {
            padding: 12px 25px;
            background: linear-gradient(135deg, #89cff0, #1e90ff);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
            margin: 10px 0;
        }

        .btn:hover {
            background: linear-gradient(135deg, #1e90ff, #89cff0);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(30, 144, 255, 0.4);
        }

        .btn i {
            margin-right: 10px;
        }

        a {
            color: #89cff0;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        a:hover {
            color: #1e90ff;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2><i class="fas fa-check-circle"></i> Payment Successful!</h2>
        <p class="success">Your ticket has been booked successfully.</p>
        <a class="btn" href="<?= $pdfFile; ?>" download><i class="fas fa-download"></i> Download Ticket (PDF)</a>
        <br>
        <a href="userHome.php"><i class="fas fa-home"></i> Go to Home</a>
    </div>
</body>
</html>