<?php
session_start();
include("db.php");

$message = "";

if(isset($_POST['login']))
{
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query($conn,
    "SELECT * FROM users WHERE email='$email'");

    if(!$query)
    {
        die("SQL Error: " . mysqli_error($conn));
    }

    if(mysqli_num_rows($query) > 0)
    {
        $user = mysqli_fetch_assoc($query);

        if(password_verify($password, $user['password']))
        {
            $_SESSION['id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['role'] = $user['role'];

            if($user['role'] == 'admin')
            {
                header("Location: admin_dashboard.php");
                exit();
            }
            else
            {
                header("Location: customer_dashboard.php");
                exit();
            }
        }
        else
        {
            $message = "<div class='alert alert-danger'>Wrong password</div>";
        }
    }
    else
    {
        $message = "<div class='alert alert-danger'>Account not found</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login | PrimeRide</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f1f5f9;
    font-family:Segoe UI;
}

.login-box{
    max-width:450px;
    margin:80px auto;
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,.1);
}

.brand{
    font-size:30px;
    font-weight:700;
    text-align:center;
    margin-bottom:20px;
}

.brand span{
    color:#F59E0B;
}

.btn-prime{
    background:#F59E0B;
    color:white;
    width:100%;
    padding:10px;
    border:none;
    border-radius:8px;
    font-weight:600;
}

.btn-prime:hover{
    background:#d97706;
}

</style>

</head>

<body>

<div class="login-box">

<div class="brand">
Prime<span>Ride</span>
</div>

<?php echo $message; ?>

<form method="POST">

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<button type="submit" name="login" class="btn-prime">
Login
</button>

</form>

</div>

</body>
</html>