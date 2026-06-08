<?php
session_start();
include("db.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About Us | PrimeRide</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

:root{
    --primary:#0F172A;
    --accent:#F59E0B;
    --light:#F8FAFC;
}

body{
    font-family:'Segoe UI',sans-serif;
    background:var(--light);
}

/* NAVBAR */
.navbar{
    background:#fff;
    box-shadow:0 2px 15px rgba(0,0,0,0.08);
}

.navbar-brand{
    font-size:30px;
    font-weight:700;
}

.navbar-brand span{
    color:var(--accent);
}

.nav-link{
    font-weight:600;
    color:var(--primary) !important;
}

/* HERO */
.hero{
    padding:100px 0;
    background:linear-gradient(rgba(15,23,42,.85), rgba(15,23,42,.85)),
    url('images/hero-car.jpg');
    background-size:cover;
    background-position:center;
    color:white;
    text-align:center;
}

.hero h1{
    font-size:50px;
    font-weight:700;
}

/* CONTENT */
.section{
    padding:80px 0;
}

.box{
    max-width:900px;
    margin:auto;
    background:white;
    padding:40px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
    text-align:center;
}

.box h2{
    color:var(--primary);
    font-weight:700;
    margin-bottom:20px;
}

.box p{
    font-size:17px;
    color:#334155;
    line-height:1.8;
}

/* FOOTER */
footer{
    background:var(--primary);
    color:white;
    padding:60px 0 20px;
    margin-top:60px;
}

.footer-title{
    color:var(--accent);
    font-weight:700;
    margin-bottom:10px;
}

.footer-links a{
    display:block;
    color:#cbd5e1;
    text-decoration:none;
    margin-bottom:6px;
}

.footer-links a:hover{
    color:white;
}

.bottom-footer{
    border-top:1px solid #334155;
    margin-top:25px;
    padding-top:15px;
    text-align:center;
    color:#94a3b8;
}

</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
<div class="container">

<a class="navbar-brand" href="index.php">
Prime<span>Ride</span>
</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
<li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
<li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>

<?php if(!isset($_SESSION['id'])){ ?>
<li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
<li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
<?php } else { ?>
<li class="nav-item"><a class="nav-link" href="customer_dashboard.php">Dashboard</a></li>
<li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
<?php } ?>

</ul>

</div>

</div>
</nav>

<!-- HERO -->
<section class="hero">
<div class="container">
<h1>About PrimeRide</h1>
</div>
</section>

<!-- CONTENT -->
<section class="section">
<div class="container">

<div class="box">

<h2>Who We Are</h2>

<p>
PrimeRide is a professional car rental company based in Dar es Salaam, Tanzania.
We specialize in providing safe, reliable, and affordable transportation services
for individuals, tourists, and business clients across the country.
</p>

<p>
Our mission is to make transportation easy, comfortable, and accessible by offering
well-maintained vehicles and excellent customer service at all times.
</p>

<p>
Whether you need a car for business trips, airport transfers, family travel, or
tourism adventures, PrimeRide is here to serve you.
</p>

</div>

</div>
</section>

<!-- FOOTER -->
<footer>

<div class="container">

<div class="row">

<div class="col-md-4">
<div class="footer-title">PrimeRide</div>
<p style="color:#cbd5e1;">
Reliable car rental services across Tanzania.
</p>
</div>

<div class="col-md-4">
<div class="footer-title">Quick Links</div>
<div class="footer-links">
<a href="index.php">Home</a>
<a href="about.php">About</a>
<a href="login.php">Login</a>
<a href="register.php">Register</a>
</div>
</div>

<div class="col-md-4">
<div class="footer-title">Contact</div>
<p style="color:#cbd5e1;">
📍 Dar es Salaam, Tanzania<br>
📞 +255 675 005 518<br>
✉ info@primeride.co.tz
</p>
</div>

</div>

<div class="bottom-footer">
© <?php echo date('Y'); ?> PrimeRide Car Rental System. All Rights Reserved.
</div>

</div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>