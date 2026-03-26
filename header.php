<!-- Font Awesome Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: Arial, Helvetica, sans-serif;
}

.navbar{
    background: linear-gradient(to right, #0a1f5c, #1e3c8a);
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 40px;
}

.logo-section{
    display:flex;
    align-items:center;
    color:white;
}

.logo-section i{
    font-size:26px;
    color:#ffcc00;
    margin-right:10px;
}

.logo-section h2{
    font-size:22px;
    font-weight:600;
}

.menu a{
    color:white;
    text-decoration:none;
    margin-left:25px;
    font-size:16px;
    transition:0.3s;
}

.menu a i{
    margin-right:6px;
}

.menu a:hover{
    color:#ffcc00;
}
</style>
</head>

<body>

<header class="navbar">
    <div class="logo-section">
        <i class="fas fa-bus-alt"></i>
        <h2>Bus Reservation System (BRS)</h2>
    </div>

    <nav class="menu">
        <a href="#"><i class="fas fa-home"></i> Home</a>
        <a href="#"><i class="fas fa-info-circle"></i> About Us</a>
        <a href="#"><i class="fas fa-sign-in-alt"></i> Login</a>
        <a href="#"><i class="fas fa-phone"></i> Contact Us</a>
        <a href="#"><i class="fas fa-concierge-bell"></i> Service</a>
    </nav>
</header>