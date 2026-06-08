<?php
session_start();
include("db.php");

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'admin')
{
    header("Location: login.php");
    exit();
}

/* APPROVE BOOKING */
if(isset($_GET['approve']))
{
    $id = $_GET['approve'];

    mysqli_query($conn,
    "UPDATE bookings SET booking_status='Approved' WHERE id='$id'");

    header("Location: admin_bookings.php");
    exit();
}

/* REJECT BOOKING */
if(isset($_GET['reject']))
{
    $id = $_GET['reject'];

    mysqli_query($conn,
    "UPDATE bookings SET booking_status='Cancelled' WHERE id='$id'");

    header("Location: admin_bookings.php");
    exit();
}

/* FETCH BOOKINGS */
$bookings = mysqli_query($conn,
"SELECT bookings.*,
users.fullname,
vehicles.car_name
FROM bookings
LEFT JOIN users ON bookings.user_id = users.id
LEFT JOIN vehicles ON bookings.vehicle_id = vehicles.id
ORDER BY bookings.id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Bookings | PrimeRide</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    font-family:Segoe UI;
    background:#f1f5f9;
}

/* HEADER */
.header{
    background:#0F172A;
    color:white;
    padding:25px;
    text-align:center;
}

/* TABLE */
.table-box{
    background:white;
    padding:20px;
    margin:20px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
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

.btn-approve{
    background:#16a34a;
    color:white;
    padding:5px 10px;
    border-radius:6px;
    text-decoration:none;
}

.btn-reject{
    background:#dc2626;
    color:white;
    padding:5px 10px;
    border-radius:6px;
    text-decoration:none;
}

.btn-approve:hover,
.btn-reject:hover{
    opacity:0.8;
    color:white;
}

</style>

</head>

<body>

<div class="header">
<h2>All Bookings Management</h2>
<p>Approve or Reject Customer Bookings</p>
</div>

<div class="table-box">

<table class="table table-striped">

<thead>
<tr>
<th>ID</th>
<th>Customer</th>
<th>Vehicle</th>
<th>Pickup</th>
<th>Return</th>
<th>Amount</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php if(mysqli_num_rows($bookings) > 0) { ?>

<?php while($row = mysqli_fetch_assoc($bookings)) { ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['fullname'] ?? 'Unknown'; ?></td>

<td><?php echo $row['car_name'] ?? 'Deleted Vehicle'; ?></td>

<td><?php echo $row['pickup_date']; ?></td>

<td><?php echo $row['return_date']; ?></td>

<td>TZS <?php echo number_format($row['total_amount']); ?></td>

<td>
<span class="status <?php echo $row['booking_status']; ?>">
<?php echo $row['booking_status']; ?>
</span>
</td>

<td>

<?php if($row['booking_status'] == 'Pending') { ?>

<a href="?approve=<?php echo $row['id']; ?>"
class="btn-approve">
Approve
</a>

<a href="?reject=<?php echo $row['id']; ?>"
class="btn-reject">
Reject
</a>

<?php } else { ?>

<span class="text-muted">No Action</span>

<?php } ?>

</td>

</tr>

<?php } ?>

<?php } else { ?>

<tr>
<td colspan="8" class="text-center">
No bookings found
</td>
</tr>

<?php } ?>

</tbody>

</table>

</div>

</body>
</html>