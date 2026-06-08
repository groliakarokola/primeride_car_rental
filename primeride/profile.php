<?php
session_start();
include("db.php");

if(!isset($_SESSION['id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['id'];

$query = mysqli_query($conn,"
SELECT *
FROM users
WHERE id='$user_id'
");

if(!$query)
{
    die("Database Error: " . mysqli_error($conn));
}

$user = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>

<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile | PrimeRide</title>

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

.profile-section{
    padding:50px 0;
}

.profile-card{
    background:white;
    border-radius:15px;
    padding:30px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.profile-photo{
    width:160px;
    height:160px;
    object-fit:cover;
    border-radius:50%;
    border:4px solid var(--accent);
}

.profile-title{
    color:var(--primary);
    font-weight:700;
}

.info-label{
    font-weight:bold;
    color:var(--primary);
}

.footer{
    background:var(--primary);
    color:white;
    text-align:center;
    padding:20px;
    margin-top:50px;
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

<section class="profile-section">

<div class="container">

<div class="row justify-content-center">

<div class="col-md-8">

<div class="profile-card">

<div class="text-center">

<?php if(!empty($user['profile_photo'])){ ?>

<img src="uploads/<?php echo $user['profile_photo']; ?>" class="profile-photo">

<?php }else{ ?>

<img src="https://via.placeholder.com/160" class="profile-photo">

<?php } ?>

<h2 class="profile-title mt-3">
<?php echo $user['fullname']; ?>
</h2>

</div>

<hr>

<div class="row">

<div class="col-md-6">

<p>
<span class="info-label">Full Name:</span><br>
<?php echo $user['fullname']; ?>
</p>

<p>
<span class="info-label">Email:</span><br>
<?php echo $user['email']; ?>
</p>

<p>
<span class="info-label">Phone:</span><br>
<?php echo $user['phone']; ?>
</p>

<p>
<span class="info-label">Role:</span><br>
<?php echo ucfirst($user['role']); ?>
</p>

</div>

<div class="col-md-6">

<p>
<span class="info-label">NIDA Number:</span><br>
<?php echo $user['nida_number']; ?>
</p>

<p>
<span class="info-label">Driving License:</span><br>
<?php echo $user['driving_license_number']; ?>
</p>

<p>
<span class="info-label">License Expiry Date:</span><br>
<?php echo $user['license_expiry_date']; ?>
</p>

<p>
<span class="info-label">Verification Status:</span><br>

<?php
if($user['verification_status']=="approved")
{
    echo "<span class='badge bg-success'>Approved</span>";
}
elseif($user['verification_status']=="rejected")
{
    echo "<span class='badge bg-danger'>Rejected</span>";
}
else
{
    echo "<span class='badge bg-warning text-dark'>Pending</span>";
}
?>

</p>

</div>

</div>

<hr>

<p>
<span class="info-label">Account Created:</span>
<?php echo $user['created_at']; ?>
</p>

<div class="text-center">

<a href="customer_dashboard.php" class="btn btn-warning">
Back to Dashboard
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
