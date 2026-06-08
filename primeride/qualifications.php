<?php
session_start();
include("db.php");

/* MUST BE LOGGED IN */
if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['id'];

/* SAVE DATA */
if(isset($_POST['submit'])){

    $nida = $_POST['nida_number'];
    $license = $_POST['driving_license_number'];
    $expiry = $_POST['license_expiry_date'];

    mysqli_query($conn,"
        UPDATE users SET 
        nida_number='$nida',
        driving_license_number='$license',
        license_expiry_date='$expiry',
        verification_status='pending'
        WHERE id='$user_id'
    ");

    header("Location: customer_dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Qualification Details</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    font-family:Segoe UI;
    background:#f1f5f9;
}

.box{
    max-width:600px;
    margin:50px auto;
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}
</style>
</head>

<body>

<div class="box">

<h3 class="text-center mb-4">Complete Your Verification</h3>

<form method="POST">

<div class="mb-3">
<label>NIDA Number</label>
<input type="text" name="nida_number" class="form-control" required>
</div>

<div class="mb-3">
<label>Driving License Number</label>
<input type="text" name="driving_license_number" class="form-control" required>
</div>

<div class="mb-3">
<label>License Expiry Date</label>
<input type="date" name="license_expiry_date" class="form-control" required>
</div>

<button type="submit" name="submit" class="btn btn-primary w-100">
Submit Details
</button>

</form>

</div>

</body>
</html>