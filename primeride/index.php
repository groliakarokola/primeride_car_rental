<?php
session_start();
include("db.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PrimeRide | Car Rental Services</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

:root{
    --primary:#0F172A;
    --accent:#F59E0B;
    --light:#F8FAFC;
}

/* BODY */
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
    padding:120px 0;
    text-align:center;
    color:white;
    background:linear-gradient(rgba(15,23,42,.85), rgba(15,23,42,.85)),
    url('images/hero-car.jpg');
    background-size:cover;
    background-position:center;
}

.hero h1{
    font-size:55px;
    font-weight:700;
}

.hero p{
    font-size:18px;
    max-width:750px;
    margin:auto;
    margin-top:15px;
}

.btn-prime{
    background:var(--accent);
    color:white;
    padding:12px 25px;
    border-radius:8px;
    text-decoration:none;
    font-weight:600;
    display:inline-block;
    margin-top:20px;
}

/* SECTIONS */
.section{
    padding:80px 0;
}

.section-title{
    text-align:center;
    font-weight:700;
    margin-bottom:40px;
}

/* ABOUT */
.about-box{
    max-width:900px;
    margin:auto;
    text-align:center;
}

/* CONTACT */
.contact-box{
    max-width:600px;
    margin:auto;
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
    text-align:center;
}

/* FOOTER */
footer{
    background:var(--primary);
    color:white;
    padding:60px 0 20px;
    margin-top:50px;
}

.footer-title{
    font-size:20px;
    font-weight:700;
    margin-bottom:15px;
    color:var(--accent);
}

.footer-links a{
    display:block;
    color:#cbd5e1;
    text-decoration:none;
    margin-bottom:8px;
}

.footer-links a:hover{
    color:white;
}

.bottom-footer{
    border-top:1px solid #334155;
    margin-top:30px;
    padding-top:15px;
    text-align:center;
    color:#94a3b8;
}

/* RESPONSIVE */
@media(max-width:768px){
    .hero h1{font-size:38px;}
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
<li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>

<?php if(!isset($_SESSION['id'])){ ?>

<li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
<li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>

<?php } else { ?>

<li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>

<?php } ?>

</ul>

</div>

</div>
</nav>

<!-- HERO -->
<section class="hero">
<div class="container">

<h1>Reliable Car Rental Services in Tanzania</h1>

<p>
PrimeRide offers safe, comfortable and affordable car rental services for
business, travel and tourism across Tanzania.
</p>

<a href="register.php" class="btn-prime">Get Started</a>

</div>
</section>

<!-- ABOUT PREVIEW -->
<section class="section">
<div class="container about-box">

<h2 class="section-title">About PrimeRide</h2>

<p>
We are a trusted car rental company based in Dar es Salaam providing modern vehicles,
professional service and affordable pricing for all customers.
</p>

</div>
</section>

<!-- CONTACT -->
<section id="contact" class="section">
<div class="container">

<h2 class="section-title">Contact Us</h2>

<div class="contact-box">

<p>📍 Dar es Salaam, Tanzania</p>
<p>📞 +255 675 005 518</p>
<p>✉ info@primeride.co.tz</p>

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
Safe and reliable car rental services across Tanzania.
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
📍 Dar es Salaam<br>
📞 +255 675 005 518<br>
✉ info@primeride.co.tz
</p>
</div>

</div>

<div class="bottom-footer">
© <?php echo date('Y'); ?> PrimeRide. All Rights Reserved.
</div>

</div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>