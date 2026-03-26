<!-- Font Awesome (Add this in your main file <head> if not added) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
/* ===== Footer Main ===== */
.footer {
    background: linear-gradient(to right, #0f0c29, #302b63, #24243e);
    color: #ffffff;
    padding: 60px 0 20px 0;
    font-family: 'Segoe UI', sans-serif;
}

/* ===== Footer Layout ===== */
.footer-content {
    width: 85%;
    margin: auto;
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
}

/* ===== Footer Sections ===== */
.footer-section {
    width: 30%;
    min-width: 250px;
}

.footer-section h3 {
    color: #ff7a18;
    margin-bottom: 20px;
    font-size: 22px;
    font-weight: bold;
    letter-spacing: 1px;
}

.footer-section p {
    color: #dcdcdc;
    line-height: 1.6;
}

/* ===== Links ===== */
.footer-section ul {
    list-style: none;
    padding: 0;
}

.footer-section ul li {
    margin-bottom: 12px;
}

.footer-section ul li a {
    text-decoration: none;
    color: #ffffff;
    transition: 0.3s;
}

.footer-section ul li a:hover {
    color: #ff7a18;
}

/* ===== Contact Icons ===== */
.footer-section ul li i {
    color: #ff7a18;
    margin-right: 10px;
}

/* ===== Bottom Footer ===== */
.footer-bottom {
    text-align: center;
    margin-top: 40px;
    padding-top: 15px;
    border-top: 1px solid rgba(255,255,255,0.2);
    font-size: 14px;
    color: #dcdcdc;
}
</style>

<footer class="footer">
    <div class="footer-content">

        <!-- About -->
        <div class="footer-section">
            <h3>BUS RESERVATION SYSTEM</h3>
            <p>Turning long queues into quick bookings.</p>
        </div>

        <!-- Quick Links -->
        <div class="footer-section">
            <h3>QUICK LINKS</h3>
            <ul>
                <li><a href="home.php">Home</a></li>
                <li><a href="AboutUs.php">About Us</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="terms.php">Terms & Conditions</a></li>
            </ul>
        </div>

        <!-- Contact Info -->
        <div class="footer-section">
            <h3>CONTACT INFO</h3>
            <ul>
                <li><i class="fas fa-map-marker-alt"></i> Kathmandu, Nepal</li>
                <li><i class="fas fa-phone"></i> +977 9819748365</li>
                <li><i class="fas fa-phone"></i> +977 9810022916</li>
                <li><i class="fas fa-envelope"></i> busreserve@gmail.com</li>
            </ul>
        </div>

    </div>

    <div class="footer-bottom">
        © 2026 Bus Reservation System | Designed by Richa Jaiswal and Bhawana Kumari
    </div>
</footer>