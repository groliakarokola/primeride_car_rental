<?php
session_start();
include("db.php");

$vehicles = mysqli_query($conn,
"SELECT * FROM vehicles ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>PrimeRide | Vehicles</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

:root{
    --primary:#0F172A;
    --secondary:#1E293B;
    --accent:#F59E0B;
    --light:#F8FAFC;
    --text:#334155;
}

body{
    font-family:'Segoe UI',sans-serif;
    background:var(--light);
    color:var(--text);
}

/* NAVBAR */

.navbar{
    background:white;
    box-shadow:0 2px 15px rgba(0,0,0,.08);
}

.navbar-brand{
    font-size:32px;
    font-weight:700;
}

.navbar-brand span{
    color:var(--accent);
}

.nav-link{
    font-weight:600;
}

/* PAGE HEADER */

.page-header{
    background:linear-gradient(rgba(15,23,42,.9),
    rgba(15,23,42,.9));
    color:white;
    padding:70px 0;
    text-align:center;
}

.page-header h1{
    font-size:50px;
    font-weight:700;
}

/* VEHICLES */

.vehicle-section{
    padding:80px 0;
}

.vehicle-card{
    background:white;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
    transition:.3s;
    height:100%;
}

.vehicle-card:hover{
    transform:translateY(-5px);
}

.vehicle-card img{
    width:100%;
    height:230px;
    object-fit:cover;
}

.vehicle-body{
    padding:20px;
}

.vehicle-body h4{
    color:var(--primary);
    font-weight:700;
}

.vehicle-info{
    margin-bottom:5px;
}

.price{
    font-size:22px;
    font-weight:bold;
    color:#2563EB;
}

.btn-book{
    background:var(--accent);
    color:white;
    width:100%;
    border:none;
    padding:12px;
    border-radius:8px;
    text-decoration:none;
    display:inline-block;
    text-align:center;
    font-weight:600;
}

.btn-book:hover{
    background:#d97706;
    color:white;
}

/* FOOTER */

footer{
    background:var(--primary);
    color:white;
    text-align:center;
    padding:25px;
    margin-top:50px;
}

@media(max-width:768px){

.page-header h1{
    font-size:35px;
}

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

<button class="navbar-toggler"
data-bs-toggle="collapse"
data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link" href="index.php">
Home
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="customer_dashboard.php">
Dashboard
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="my_bookings.php">
My Bookings
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="logout.php">
Logout
</a>
</li>

</ul>

</div>

</div>

</nav>

<!-- HEADER -->

<section class="page-header">

<div class="container">

<h1>Available Vehicles</h1>

<p>
Choose from our wide range of vehicles
for your next journey.
</p>

</div>

</section>

<!-- VEHICLES -->

<section class="vehicle-section">

<div class="container">

<div class="row">

<?php

if(mysqli_num_rows($vehicles) > 0)
{
    while($vehicle = mysqli_fetch_assoc($vehicles))
    {
?>

<div class="col-lg-4 col-md-6 mb-4">

<div class="vehicle-card">

<img src="uploads/<?php echo $vehicle['image']; ?>"
alt="<?php echo $vehicle['car_name']; ?>">

<div class="vehicle-body">

<h4>
<?php echo $vehicle['car_name']; ?>
</h4>

<p class="vehicle-info">
<strong>Brand:</strong>
<?php echo $vehicle['brand']; ?>
</p>

<p class="vehicle-info">
<strong>Model:</strong>
<?php echo $vehicle['model']; ?>
</p>

<p class="vehicle-info">
<strong>Year:</strong>
<?php echo $vehicle['year']; ?>
</p>

<p class="vehicle-info">
<strong>Seats:</strong>
<?php echo $vehicle['seats']; ?>
</p>

<p class="vehicle-info">
<strong>Transmission:</strong>
<?php echo $vehicle['transmission']; ?>
</p>

<p class="vehicle-info">
<strong>Fuel:</strong>
<?php echo $vehicle['fuel_type']; ?>
</p>

<p class="price">
TZS <?php echo number_format($vehicle['price_per_day']); ?>/Day
</p>

<p>
<?php echo substr($vehicle['description'],0,80); ?>...
</p>

<a href="book_vehicle.php?id=<?php echo $vehicle['id']; ?>"
class="btn-book">
Book Now
</a>

</div>

</div>

</div>

<?php
    }
}
else
{
?>

<div class="col-12">

<div class="alert alert-warning text-center">

No vehicles available at the moment.

</div>

</div>

<?php
}
?>

</div>

</div>

</section>

<!-- FOOTER -->

<footer>

© <?php echo date('Y'); ?>
PrimeRide Car Rental System.
All Rights Reserved.

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>