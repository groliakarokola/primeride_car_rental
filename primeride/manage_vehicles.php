<?php
session_start();
include("db.php");

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'admin')
{
    header("Location: login.php");
    exit();
}

/* DELETE VEHICLE */
if(isset($_GET['delete']))
{
    $id = $_GET['delete'];

    mysqli_query($conn,
    "DELETE FROM vehicles WHERE id='$id'");

    header("Location: manage_vehicles.php");
    exit();
}

/* ADD VEHICLE */
if(isset($_POST['add_vehicle']))
{
    $car_name = $_POST['car_name'];
    $brand = $_POST['brand'];
    $model = $_POST['model'];
    $year = $_POST['year'];
    $price = $_POST['price_per_day'];
    $description = $_POST['description'];

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp, "uploads/".$image);

    mysqli_query($conn,
    "INSERT INTO vehicles(
        car_name,
        brand,
        model,
        year,
        price_per_day,
        image,
        description
    )
    VALUES(
        '$car_name',
        '$brand',
        '$model',
        '$year',
        '$price',
        '$image',
        '$description'
    )");

    header("Location: manage_vehicles.php");
    exit();
}

/* GET ALL VEHICLES */
$vehicles = mysqli_query($conn,
"SELECT * FROM vehicles ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>

<title>Manage Vehicles | Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f1f5f9;
    font-family:Segoe UI;
}

.navbar{
    background:#0F172A;
    color:white;
}

.navbar-brand{
    color:white;
    font-weight:700;
}

.card-box{
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,.1);
}

.vehicle-img{
    width:100%;
    height:120px;
    object-fit:cover;
    border-radius:10px;
}

.btn-prime{
    background:#F59E0B;
    color:white;
}

.btn-danger{
    border-radius:8px;
}

</style>

</head>

<body>

<!-- NAV -->
<nav class="navbar px-3">
<h4>Admin - Manage Vehicles</h4>
<a href="admin_dashboard.php" class="btn btn-light btn-sm">Dashboard</a>
</nav>

<div class="container my-4">

<!-- ADD FORM -->
<div class="card-box mb-4">

<h4>Add New Vehicle</h4>

<form method="POST" enctype="multipart/form-data">

<div class="row">

<div class="col-md-4 mb-2">
<input type="text" name="car_name" class="form-control" placeholder="Car Name" required>
</div>

<div class="col-md-4 mb-2">
<input type="text" name="brand" class="form-control" placeholder="Brand" required>
</div>

<div class="col-md-4 mb-2">
<input type="text" name="model" class="form-control" placeholder="Model" required>
</div>

<div class="col-md-4 mb-2">
<input type="number" name="year" class="form-control" placeholder="Year" required>
</div>

<div class="col-md-4 mb-2">
<input type="number" name="price_per_day" class="form-control" placeholder="Price per Day" required>
</div>

<div class="col-md-4 mb-2">
<input type="file" name="image" class="form-control" required>
</div>

<div class="col-md-12 mb-2">
<textarea name="description" class="form-control" placeholder="Description"></textarea>
</div>

</div>

<button type="submit" name="add_vehicle" class="btn btn-prime">
Add Vehicle
</button>

</form>

</div>

<!-- VEHICLE LIST -->
<div class="row">

<?php while($row = mysqli_fetch_assoc($vehicles)) { ?>

<div class="col-md-4 mb-4">

<div class="card-box">

<img class="vehicle-img"
src="uploads/<?php echo $row['image']; ?>">

<h5 class="mt-2">
<?php echo $row['car_name']; ?>
</h5>

<p><?php echo $row['brand']; ?> - <?php echo $row['model']; ?></p>

<p><b>TZS <?php echo number_format($row['price_per_day']); ?></b></p>

<a href="manage_vehicles.php?delete=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this vehicle?')">
Delete
</a>

</div>

</div>

<?php } ?>

</div>

</div>

</body>
</html>