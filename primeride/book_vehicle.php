<?php
session_start();
include("db.php");

if(!isset($_SESSION['id']))
{
    header("Location: login.php");
    exit();
}

if(!isset($_GET['id']))
{
    header("Location: vehicles.php");
    exit();
}

$user_id = $_SESSION['id'];
$car_id = $_GET['id'];

$car_query = mysqli_query($conn,
"SELECT * FROM cars WHERE id='$car_id'");

$car = mysqli_fetch_assoc($car_query);

if(!$car)
{
    die("Vehicle not found.");
}

$message = "";

if(isset($_POST['book']))
{
    $pickup_date = $_POST['pickup_date'];
    $return_date = $_POST['return_date'];

    $pickup = strtotime($pickup_date);
    $return = strtotime($return_date);

    if($return <= $pickup)
    {
        $message = "Return date must be after pickup date.";
    }
    else
    {
        $days = ceil(($return - $pickup) / (60 * 60 * 24));

        $total_amount = $days * $car['price_per_day'];

        $insert = mysqli_query($conn,
        "INSERT INTO bookings(
            user_id,
            car_id,
            pickup_date,
            return_date,
            total_amount
        )
        VALUES(
            '$user_id',
            '$car_id',
            '$pickup_date',
            '$return_date',
            '$total_amount'
        )");

        if($insert)
        {
            $message = "Booking submitted successfully. Awaiting approval.";
        }
        else
        {
            $message = "Booking failed.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Book Vehicle | PrimeRide</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Segoe UI,sans-serif;
}

body{
    background:#f4f6f9;
}

.container{
    width:90%;
    max-width:900px;
    margin:40px auto;
}

.card{
    background:white;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 5px 15px rgba(0,0,0,.1);
}

.card img{
    width:100%;
    height:350px;
    object-fit:cover;
}

.content{
    padding:25px;
}

h1{
    color:#0f172a;
    margin-bottom:10px;
}

.price{
    color:#2563eb;
    font-size:22px;
    font-weight:bold;
    margin-bottom:20px;
}

.form-group{
    margin-bottom:15px;
}

label{
    display:block;
    margin-bottom:5px;
    font-weight:600;
}

input{
    width:100%;
    padding:12px;
    border:1px solid #ccc;
    border-radius:6px;
}

button{
    background:#2563eb;
    color:white;
    border:none;
    padding:12px 20px;
    border-radius:6px;
    cursor:pointer;
}

button:hover{
    background:#1d4ed8;
}

.message{
    background:#dbeafe;
    color:#1e40af;
    padding:10px;
    border-radius:6px;
    margin-bottom:15px;
}

.details{
    margin-bottom:20px;
}

.details p{
    margin-bottom:8px;
}

</style>
</head>
<body>

<div class="container">

<div class="card">

<img src="uploads/<?php echo $car['image']; ?>">

<div class="content">

<h1><?php echo $car['car_name']; ?></h1>

<p class="price">
TZS <?php echo number_format($car['price_per_day']); ?>/Day
</p>

<div class="details">

<p><strong>Brand:</strong>
<?php echo $car['brand']; ?></p>

<p><strong>Model:</strong>
<?php echo $car['model']; ?></p>

<p><strong>Year:</strong>
<?php echo $car['year_year']; ?></p>

<p><strong>Status:</strong>
<?php echo ucfirst($car['status']); ?></p>

</div>

<?php
if($message != "")
{
    echo "<div class='message'>$message</div>";
}
?>

<form method="POST">

<div class="form-group">
<label>Pickup Date</label>
<input
type="date"
name="pickup_date"
required>
</div>

<div class="form-group">
<label>Return Date</label>
<input
type="date"
name="return_date"
required>
</div>

<button type="submit" name="book">
Submit Booking
</button>

</form>

</div>

</div>

</div>

</body>
</html>