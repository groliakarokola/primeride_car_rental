<?php
session_start();
include("db.php");

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'admin')
{
    header("Location: login.php");
    exit();
}

/* VALIDATE ID */
if(!isset($_GET['id']))
{
    header("Location: manage_vehicles.php");
    exit();
}

$id = $_GET['id'];

/* FETCH VEHICLE */
$result = mysqli_query($conn, "SELECT * FROM vehicles WHERE id='$id'");

if(!$result || mysqli_num_rows($result) == 0)
{
    header("Location: manage_vehicles.php");
    exit();
}

$vehicle = mysqli_fetch_assoc($result);

/* UPDATE VEHICLE */
if(isset($_POST['update_vehicle']))
{
    $car_name = $_POST['car_name'];
    $brand = $_POST['brand'];
    $model = $_POST['model'];
    $year = $_POST['year'];
    $price = $_POST['price_per_day'];
    $description = $_POST['description'];

    if(!empty($_FILES['image']['name']))
    {
        $image = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];

        move_uploaded_file($tmp, "uploads/".$image);

        $query = "UPDATE vehicles SET 
            car_name='$car_name',
            brand='$brand',
            model='$model',
            year='$year',
            price_per_day='$price',
            description='$description',
            image='$image'
            WHERE id='$id'";
    }
    else
    {
        $query = "UPDATE vehicles SET 
            car_name='$car_name',
            brand='$brand',
            model='$model',
            year='$year',
            price_per_day='$price',
            description='$description'
            WHERE id='$id'";
    }

    $update = mysqli_query($conn, $query);

    if($update)
    {
        header("Location: manage_vehicles.php");
        exit();
    }
    else
    {
        $error = "Update failed: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Vehicle | PrimeRide</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f1f5f9;
    font-family:Segoe UI;
}

.container-box{
    max-width:700px;
    margin:50px auto;
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.title{
    text-align:center;
    margin-bottom:20px;
    font-weight:700;
}

.current-img{
    width:100%;
    height:200px;
    object-fit:cover;
    border-radius:10px;
    margin-bottom:15px;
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

<div class="container-box">

<h3 class="title">Edit Vehicle</h3>

<?php if(isset($error)) { ?>
<div class="alert alert-danger"><?php echo $error; ?></div>
<?php } ?>

<img class="current-img" src="uploads/<?php echo $vehicle['image']; ?>">

<form method="POST" enctype="multipart/form-data">

<input type="text" name="car_name" class="form-control mb-2"
value="<?php echo $vehicle['car_name']; ?>" required>

<input type="text" name="brand" class="form-control mb-2"
value="<?php echo $vehicle['brand']; ?>" required>

<input type="text" name="model" class="form-control mb-2"
value="<?php echo $vehicle['model']; ?>" required>

<input type="number" name="year" class="form-control mb-2"
value="<?php echo $vehicle['year']; ?>" required>

<input type="number" name="price_per_day" class="form-control mb-2"
value="<?php echo $vehicle['price_per_day']; ?>" required>

<textarea name="description" class="form-control mb-2"><?php echo $vehicle['description']; ?></textarea>

<label>Change Image (optional)</label>
<input type="file" name="image" class="form-control mb-3">

<button type="submit" name="update_vehicle" class="btn-prime">
Update Vehicle
</button>

</form>

</div>

</body>
</html>