<?php
session_start();
?>

<!DOCTYPE html>

<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us | PrimeRide</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

:root{
    --primary:#0F172A;
    --accent:#F59E0B;
    --light:#F8FAFC;
}

body{
    background:var(--light);
    font-family:'Segoe UI',sans-serif;
}

.navbar{
    background:white;
    box-shadow:0 2px 10px rgba(0,0,0,.08);
}

.navbar-brand{
    font-size:30px;
    font-weight:700;
}

.navbar-brand span{
    color:var(--accent);
}

.contact-section{
    padding:60px 0;
}

.contact-card{
    background:white;
    padding:40px;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.contact-title{
    color:var(--primary);
    font-weight:700;
    margin-bottom:25px;
}

.contact-item{
    font-size:18px;
    margin-bottom:15px;
}

.footer{
    background:var(--primary);
    color:white;
    text-align:center;
    padding:20px;
    margin-top:50px;
}

.btn-home{
    background:var(--accent);
    color:white;
    border:none;
    padding:10px 25px;
    border-radius:8px;
    text-decoration:none;
}

.btn-home:hover{
    background:#d97706;
    color:white;
}

</style>

</head>
<body>

<nav class="navbar navbar-expand-lg">
<div class="container">

<a class="navbar-brand" href="index.php">
Prime<span>Ride</span>
</a>

</div>
</nav>

<section class="contact-section">

<div class="container">

<div class="row justify-content-center">

<div class="col-md-8">

<div class="contact-card">

<h2 class="contact-title text-center">
Contact PrimeRide
</h2>

<hr>

<p class="contact-item">
📍 <strong>Address:</strong>
Dar es Salaam, Tanzania
</p>

<p class="contact-item">
📞 <strong>Phone:</strong>
+255 675 005 518
</p>

<p class="contact-item">
✉ <strong>Email:</strong>
info@primeride.co.tz
</p>

<p class="contact-item">
🕒 <strong>Working Hours:</strong>
Monday - Sunday (24 Hours)
</p>

<p class="mt-4">
PrimeRide provides safe, affordable and reliable car rental
services across Tanzania. Contact us for reservations,
support and general enquiries.
</p>

<div class="text-center mt-4">

<a href="index.php" class="btn-home">
Back Home
</a>

</div>

</div>

</div>

</div>

</div>

</section>

<footer class="footer">

<p>
© <?php echo date('Y'); ?>
PrimeRide Car Rental System. All Rights Reserved.
</p>

</footer>

</body>
</html>
