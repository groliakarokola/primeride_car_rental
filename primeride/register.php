<?php
session_start();
include("db.php");

$message = "";

if(isset($_POST['register']))
{
    $fullname = mysqli_real_escape_string($conn,$_POST['fullname']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $phone = mysqli_real_escape_string($conn,$_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    $check = mysqli_query($conn,
    "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0)
    {
        $message = "<div class='alert alert-danger'>
        Email already exists.
        </div>";
    }
    elseif($password != $confirm_password)
    {
        $message = "<div class='alert alert-danger'>
        Passwords do not match.
        </div>";
    }
    else
    {
        $hashed_password =
        password_hash($password,PASSWORD_DEFAULT);

        $insert = mysqli_query($conn,
        "INSERT INTO users(
        fullname,
        email,
        phone,
        password,
        role
        )
        VALUES(
        '$fullname',
        '$email',
        '$phone',
        '$hashed_password',
        'customer'
        )");

        if($insert)
        {
            $message = "<div class='alert alert-success'>
            Registration successful.
            <a href='login.php'>Login Here</a>
            </div>";
        }
        else
        {
            $message = "<div class='alert alert-danger'>
            Registration failed.
            </div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>PrimeRide | Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

:root{
    --primary:#0F172A;
    --secondary:#1E293B;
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
    font-size:30px;
    font-weight:700;
}

.navbar-brand span{
    color:var(--accent);
}

/* REGISTER */

.register-section{
    min-height:90vh;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:50px 0;
}

.register-card{
    background:#fff;
    width:100%;
    max-width:650px;
    padding:40px;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.register-card h2{
    text-align:center;
    margin-bottom:30px;
    color:var(--primary);
    font-weight:700;
}

.form-control{
    height:50px;
}

.btn-prime{
    background:var(--accent);
    color:white;
    border:none;
    width:100%;
    height:50px;
    border-radius:8px;
    font-weight:600;
}

.btn-prime:hover{
    background:#d97706;
}

.login-link{
    text-align:center;
    margin-top:20px;
}

footer{
    background:var(--primary);
    color:white;
    text-align:center;
    padding:20px;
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

</div>

</nav>

<!-- REGISTER -->

<section class="register-section">

<div class="container">

<div class="row justify-content-center">

<div class="col-md-8">

<div class="register-card">

<h2>Create Account</h2>

<?php echo $message; ?>

<form method="POST">

<div class="mb-3">
<label>Full Name</label>
<input type="text"
name="fullname"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Email Address</label>
<input type="email"
name="email"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Phone Number</label>
<input type="text"
name="phone"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password"
name="password"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Confirm Password</label>
<input type="password"
name="confirm_password"
class="form-control"
required>
</div>

<button
type="submit"
name="register"
class="btn-prime">
Create Account
</button>

</form>

<div class="login-link">

Already have an account?

<a href="login.php">
Login Here
</a>

</div>

</div>

</div>

</div>

</div>

</section>

<footer>

© <?php echo date('Y'); ?>
PrimeRide Car Rental System

</footer>

</body>
</html>