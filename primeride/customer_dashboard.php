<?php
session_start();
include("db.php");

if(!isset($_SESSION['id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['id'];
$fullname = $_SESSION['fullname'];

/* TOTAL BOOKINGS */

$total_bookings_query = mysqli_query(
$conn,
"SELECT COUNT(*) AS total
FROM bookings
WHERE user_id='$user_id'"
);

$total_bookings =
mysqli_fetch_assoc($total_bookings_query)['total'];

/* PENDING BOOKINGS */

$pending_query = mysqli_query(
$conn,
"SELECT COUNT(*) AS total
FROM bookings
WHERE user_id='$user_id'
AND booking_status='Pending'"
);

$pending =
mysqli_fetch_assoc($pending_query)['total'];

/* APPROVED BOOKINGS */

$approved_query = mysqli_query(
$conn,
"SELECT COUNT(*) AS total
FROM bookings
WHERE user_id='$user_id'
AND booking_status='Approved'"
);

$approved =
mysqli_fetch_assoc($approved_query)['total'];

/* COMPLETED BOOKINGS */

$completed_query = mysqli_query(
$conn,
"SELECT COUNT(*) AS total
FROM bookings
WHERE user_id='$user_id'
AND booking_status='Completed'"
);

$completed =
mysqli_fetch_assoc($completed_query)['total'];

/* RECENT BOOKINGS */

$recent_bookings = mysqli_query(
$conn,
"SELECT bookings.*,
vehicles.car_name
FROM bookings
INNER JOIN vehicles
ON bookings.vehicle_id = vehicles.id
WHERE bookings.user_id='$user_id'
ORDER BY bookings.id DESC
LIMIT 5"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>
Customer Dashboard | PrimeRide
</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

:root{
    --primary:#0F172A;
    --secondary:#1E293B;
    --accent:#F59E0B;
    --light:#F8FAFC;
}

body{
    background:#f1f5f9;
    font-family:'Segoe UI',sans-serif;
}

/* NAVBAR */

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

/* HEADER */

.dashboard-header{
    background:var(--primary);
    color:white;
    padding:50px 0;
}

.dashboard-header h2{
    font-weight:700;
}

/* CARDS */

.stat-card{
    background:white;
    border-radius:15px;
    padding:25px;
    text-align:center;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.stat-card h3{
    color:var(--accent);
    font-size:35px;
    font-weight:700;
}

.stat-card p{
    margin:0;
    font-weight:600;
}

/* QUICK LINKS */

.quick-link{
    display:block;
    background:white;
    padding:20px;
    border-radius:12px;
    text-decoration:none;
    color:var(--primary);
    text-align:center;
    font-weight:600;
    box-shadow:0 5px 15px rgba(0,0,0,.08);
    transition:.3s;
}

.quick-link:hover{
    background:var(--accent);
    color:white;
}

/* TABLE */

.table-section{
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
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

<nav class="navbar navbar-expand-lg">

<div class="container">

<a class="navbar-brand" href="#">
Prime<span>Ride</span>
</a>

<div class="ms-auto">

<a href="logout.php"
class="btn btn-danger">
Logout
</a>

</div>

</div>

</nav>

<!-- HEADER -->

<section class="dashboard-header">

<div class="container">

<h2>
Welcome,
<?php echo $fullname; ?>
</h2>

<p>
Manage your bookings and rentals.
</p>

</div>

</section>

<!-- STATS -->

<div class="container my-5">

<div class="row g-4">

<div class="col-md-3">

<div class="stat-card">

<h3>
<?php echo $total_bookings; ?>
</h3>

<p>Total Bookings</p>

</div>

</div>

<div class="col-md-3">

<div class="stat-card">

<h3>
<?php echo $pending; ?>
</h3>

<p>Pending</p>

</div>

</div>

<div class="col-md-3">

<div class="stat-card">

<h3>
<?php echo $approved; ?>
</h3>

<p>Approved</p>

</div>

</div>

<div class="col-md-3">

<div class="stat-card">

<h3>
<?php echo $completed; ?>
</h3>

<p>Completed</p>

</div>

</div>

</div>

</div>

<!-- QUICK LINKS -->

<div class="container mb-5">

<div class="row g-4">

<div class="col-md-3">

<a href="vehicles.php"
class="quick-link">

🚗 Browse Vehicles

</a>

</div>

<div class="col-md-3">

<a href="my_bookings.php"
class="quick-link">

📋 My Bookings

</a>

</div>

<div class="col-md-3">

<a href="profile.php"
class="quick-link">

👤 Profile

</a>

</div>

<div class="col-md-3">

<a href="logout.php"
class="quick-link">

🚪 Logout

</a>

</div>

</div>

</div>

<!-- RECENT BOOKINGS -->

<div class="container mb-5">

<div class="table-section">

<h4 class="mb-4">
Recent Bookings
</h4>

<div class="table-responsive">

<table class="table table-bordered">

<thead>

<tr>

<th>ID</th>
<th>Vehicle</th>
<th>Pickup</th>
<th>Return</th>
<th>Amount</th>
<th>Status</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($recent_bookings) > 0)
{
    while($row =
    mysqli_fetch_assoc(
    $recent_bookings))
    {
?>

<tr>

<td>
<?php echo $row['id']; ?>
</td>

<td>
<?php echo $row['car_name']; ?>
</td>

<td>
<?php echo $row['pickup_date']; ?>
</td>

<td>
<?php echo $row['return_date']; ?>
</td>

<td>
TZS
<?php echo number_format(
$row['total_amount']
); ?>
</td>

<td>
<?php echo $row['booking_status']; ?>
</td>

</tr>

<?php
    }
}
else
{
?>

<tr>

<td colspan="6"
class="text-center">

No bookings found.

</td>

</tr>

<?php
}
?>

</tbody>

</table>

</div>

</div>

</div>

<footer>

© <?php echo date('Y'); ?>
PrimeRide Car Rental System

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>