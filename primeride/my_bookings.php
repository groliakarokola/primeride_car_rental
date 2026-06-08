<?php
session_start();
include("db.php");

if(!isset($_SESSION['id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['id'];

$bookings = mysqli_query($conn,
"SELECT bookings.*,
vehicles.car_name,
vehicles.image,
vehicles.price_per_day
FROM bookings
LEFT JOIN vehicles
ON bookings.vehicle_id = vehicles.id
WHERE bookings.user_id='$user_id'
ORDER BY bookings.id DESC");

if(!$bookings)
{
    die("SQL ERROR: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Bookings | PrimeRide</title>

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

/* NAVBAR */

.navbar{
    background:#fff;
    box-shadow:0 2px 10px rgba(0,0,0,.08);
}

.navbar-brand{
    font-size:28px;
    font-weight:700;
}

.navbar-brand span{
    color:var(--accent);
}

/* HEADER */

.header{
    background:var(--primary);
    color:white;
    padding:60px 0;
    text-align:center;
}

.header h2{
    font-weight:700;
}

/* CARD */

.booking-card{
    background:white;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
    transition:.3s;
}

.booking-card:hover{
    transform:translateY(-5px);
}

.booking-card img{
    width:100%;
    height:200px;
    object-fit:cover;
}

.booking-body{
    padding:20px;
}

.status{
    padding:5px 10px;
    border-radius:6px;
    font-size:13px;
    font-weight:600;
}

.Pending{background:#fef3c7;color:#92400e;}
.Approved{background:#d1fae5;color:#065f46;}
.Cancelled{background:#fee2e2;color:#991b1b;}
.Completed{background:#dbeafe;color:#1e40af;}

.price{
    font-weight:700;
    color:#2563EB;
}

/* FOOTER */

footer{
    background:var(--primary);
    color:white;
    text-align:center;
    padding:20px;
    margin-top:50px;
}

</style>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">
<div class="container">

<a class="navbar-brand" href="index.php">
Prime<span>Ride</span>
</a>

<a href="customer_dashboard.php"
class="btn btn-dark btn-sm">
Dashboard
</a>

</div>
</nav>

<!-- HEADER -->
<div class="header">
<h2>My Bookings</h2>
<p>View all your rental history</p>
</div>

<!-- CONTENT -->
<div class="container my-5">

<div class="row">

<?php if(mysqli_num_rows($bookings) > 0) { ?>

<?php while($row = mysqli_fetch_assoc($bookings)) { ?>

<div class="col-md-4 mb-4">

<div class="booking-card">

<?php if(!empty($row['image'])) { ?>
<img src="uploads/<?php echo $row['image']; ?>">
<?php } else { ?>
<img src="images/default.jpg">
<?php } ?>

<div class="booking-body">

<h5>
<?php echo $row['car_name'] ?? 'Vehicle Removed'; ?>
</h5>

<p>
<strong>Pickup:</strong>
<?php echo $row['pickup_date']; ?>
</p>

<p>
<strong>Return:</strong>
<?php echo $row['return_date']; ?>
</p>

<p>
<strong>Days:</strong>
<?php echo $row['total_days']; ?>
</p>

<p class="price">
TZS <?php echo number_format($row['total_amount']); ?>
</p>

<span class="status <?php echo $row['booking_status']; ?>">
<?php echo $row['booking_status']; ?>
</span>

</div>

</div>

</div>

<?php } ?>

<?php } else { ?>

<div class="col-12 text-center">

<div class="alert alert-warning">
No bookings found.
</div>

</div>

<?php } ?>

</div>

</div>

<!-- FOOTER -->
<footer>
© <?php echo date('Y'); ?> PrimeRide Car Rental System
</footer>

</body>
</html>