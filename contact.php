<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link rel="stylesheet" href="css/contact.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <?php 
    include("nav.php"); 
    include("connection.php"); 

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $phone = mysqli_real_escape_string($conn, $_POST['phone']);
        $message = mysqli_real_escape_string($conn, $_POST['message']);

        $query = "INSERT INTO contact (name, email, phone, message) 
                  VALUES ('$name', '$email', '$phone', '$message')";

        if (mysqli_query($conn, $query)) {
            echo ("<script>
                window.alert('Your message has been sent successfully!');
                window.location.href='contact.php';
            </script>");
        } else {
            echo ("<script>
                window.alert('Failed to send your message. Please try again later.');
                window.location.href='contact.php';
            </script>");
        }
    }
    ?>

    <section class="contact-section">
        <div class="contact-container">
        <div class="contact-info">
    <h2>Get In Touch</h2>
    <p>"We're here to help! ...<br>Got a question, feedback, or facing an issue with your booking? We’d love to hear from you! Your thoughts and suggestions help us serve you better and make your travel experience more enjoyable. Feel free to reach out, and our team will get back to you as soon as possible!"</p>
    
    <h3><i class="fas fa-map-marker-alt"></i> ADDRESS</h3>
    <p>kalimati 14, Kathmandu</p>
    
    <h3><i class="fas fa-phone"></i> PHONE</h3>
    <p>9819748365</p>
    <p>9810022916</p>
    
    <h3><i class="fas fa-envelope"></i> EMAIL</h3>
    <p>busreserve@gmail.com</p>

    
</div>
          
            <div class="contact-form">
                <h2>Contact Us</h2>
                <form action="#" method="post">
                    <input type="text" placeholder="Name" name="name" required>
                    <input type="email" placeholder="Email" name="email" required>
                    <input type="tel" placeholder="Phone" name="phone" required>
                    <textarea placeholder="Your Message" name="message" rows="5" required></textarea>
                    <button type="submit">Send</button>
                </form>
            </div>
        </div>
    </section>

    <?php include("footer.php"); ?>
</body>
</html>
