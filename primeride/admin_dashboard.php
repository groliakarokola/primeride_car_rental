<?php
session_start();
include("db.php");

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'admin')
{
    header("Location: login.php");
    exit();
}

/* STATS */
$total_users = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM users"))['total'];

$total_vehicles = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM vehicles"))['total'];

$total_bookings = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM bookings"))['total'];

$total_pending = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM bookings WHERE booking_status='Pending'"))['total'];

$total_revenue = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(total_amount) AS total FROM bookings WHERE booking_status='Approved'"))['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard | PrimeRide</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    margin:0;
    font-family:Segoe UI;
    background:#f1f5f9;
}

/* TOGGLE BUTTON */
.toggle-btn{
    position:fixed;
    top:15px;
    left:15px;
    background:#0F172A;
    color:white;
    border:none;
    padding:10px 15px;
    border-radius:8px;
    cursor:pointer;
    z-index:1000;
}

/* SIDEBAR */
.sidebar{
    position:fixed;
    top:0;
    left:0;
    width:240px;
    height:100%;
    background:#0F172A;
    padding-top:20px;
    transition:0.3s;
}

.sidebar.hide{
    transform:translateX(-240px);
}

.sidebar h2{
    color:white;
    text-align:center;
    margin-bottom:25px;
}

.sidebar a{
    display:block;
    color:white;
    padding:12px 20px;
    text-decoration:none;
    font-weight:500;
}

.sidebar a:hover{
    background:#F59E0B;
    color:black;
}

/* MAIN */
.main{
    margin-left:240px;
    padding:25px;
    transition:0.3s;
}

.main.full{
    margin-left:20px;
}

/* HEADER */
.header{
    background:#0F172A;
    color:white;
    padding:20px;
    border-radius:12px;
    margin-bottom:20px;
}

/* CARDS */
.card-box{
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
    text-align:center;
}

.card-box h3{
    color:#F59E0B;
    font-size:32px;
}

</style>

</head>

<body>

<!-- TOGGLE BUTTON -->
<button class="toggle-btn" onclick="toggleSidebar()">
☰ Menu
</button>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">

<h2>PrimeRide Admin</h2>

<a href="admin_dashboard.php">Dashboard</a>
<a href="manage_vehicles.php">Manage Vehicles</a>
<a href="admin_bookings.php">Bookings</a>
<a href="users.php">Users</a>
<a href="logout.php">Logout</a>

</div>

<!-- MAIN -->
<div class="main" id="main">

<div class="header">
<h3>Welcome Admin</h3>
<p>System Overview</p>
</div>

<div class="row g-3">

<div class="col-md-3">
<div class="card-box">
<h3><?php echo $total_users; ?></h3>
<p>Users</p>
</div>
</div>

<div class="col-md-3">
<div class="card-box">
<h3><?php echo $total_vehicles; ?></h3>
<p>Vehicles</p>
</div>
</div>

<div class="col-md-3">
<div class="card-box">
<h3><?php echo $total_bookings; ?></h3>
<p>Bookings</p>
</div>
</div>

<div class="col-md-3">
<div class="card-box">
<h3><?php echo $total_pending; ?></h3>
<p>Pending</p>
</div>
</div>

</div>

<div class="row mt-4">

<div class="col-md-6 mx-auto">
<div class="card-box">

<h3>
TZS <?php echo number_format($total_revenue ?? 0); ?>
</h3>

<p>Total Revenue</p>

</div>
</div>

</div>

</div>

<!-- SCRIPT -->
<script>

function toggleSidebar()
{
    document.getElementById("sidebar").classList.toggle("hide");
    document.getElementById("main").classList.toggle("full");
}

</script>

</body>
</html>