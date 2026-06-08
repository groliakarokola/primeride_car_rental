<?php
session_start();
include("db.php");

/* CHECK ADMIN LOGIN */
if(!isset($_SESSION['id']) || $_SESSION['role'] != 'admin')
{
    header("Location: login.php");
    exit();
}

/* APPROVE USER */
if(isset($_GET['approve']))
{
    $id = $_GET['approve'];

    mysqli_query($conn,
    "UPDATE users SET verification_status='approved' WHERE id='$id'");

    header("Location: users.php");
    exit();
}

/* REJECT USER */
if(isset($_GET['reject']))
{
    $id = $_GET['reject'];

    mysqli_query($conn,
    "UPDATE users SET verification_status='rejected' WHERE id='$id'");

    header("Location: users.php");
    exit();
}

/* FETCH USERS */
$result = mysqli_query($conn,"
SELECT 
id,
fullname,
email,
phone,
nida_number,
driving_license_number,
license_expiry_date,
verification_status,
created_at
FROM users
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Users Management | PrimeRide</title>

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
    padding:20px;
    text-align:center;
}

.container-box{
    max-width:1200px;
    margin:30px auto;
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
}

/* STATUS */
.status{
    padding:5px 10px;
    border-radius:6px;
    font-size:13px;
    font-weight:600;
}

.pending{background:#fef3c7;color:#92400e;}
.approved{background:#d1fae5;color:#065f46;}
.rejected{background:#fee2e2;color:#991b1b;}

/* BUTTONS */
.btn-approve{
    background:#16a34a;
    color:white;
    padding:5px 10px;
    border-radius:6px;
    text-decoration:none;
    font-size:13px;
}

.btn-reject{
    background:#dc2626;
    color:white;
    padding:5px 10px;
    border-radius:6px;
    text-decoration:none;
    font-size:13px;
}

.btn-approve:hover,
.btn-reject:hover{
    opacity:0.85;
    color:white;
}

</style>
</head>

<body>

<div class="header">
<h2>Users Management Panel</h2>
<p>Approve or Reject Customers</p>
</div>

<div class="container-box">

<table class="table table-bordered table-striped">

<thead class="table-dark">
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>NIDA</th>
<th>License No</th>
<th>Expiry Date</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['fullname']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><?php echo $row['nida_number']; ?></td>
<td><?php echo $row['driving_license_number']; ?></td>
<td><?php echo $row['license_expiry_date']; ?></td>

<td>
<span class="status <?php echo $row['verification_status']; ?>">
<?php echo $row['verification_status']; ?>
</span>
</td>

<td>

<?php if($row['verification_status'] == 'pending') { ?>

<a href="?approve=<?php echo $row['id']; ?>" class="btn-approve">Approve</a>
<a href="?reject=<?php echo $row['id']; ?>" class="btn-reject">Reject</a>

<?php } else { ?>

<span class="text-muted">No Action</span>

<?php } ?>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</body>
</html>