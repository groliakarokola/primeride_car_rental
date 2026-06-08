<?php
session_start();
include("db.php");

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'admin')
{
    header("Location: login.php");
    exit();
}

/* VERIFY USER */
if(isset($_GET['verify']))
{
    $id = $_GET['verify'];
    mysqli_query($conn,"UPDATE users SET verification_status='verified' WHERE id='$id'");
    header("Location: admin_users.php");
    exit();
}

/* REJECT USER */
if(isset($_GET['reject']))
{
    $id = $_GET['reject'];
    mysqli_query($conn,"UPDATE users SET verification_status='rejected' WHERE id='$id'");
    header("Location: admin_users.php");
    exit();
}

/* FETCH USERS */
$users = mysqli_query($conn,"SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>User Verification | Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    font-family:Segoe UI;
    background:#f1f5f9;
}

.container-box{
    max-width:1000px;
    margin:40px auto;
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.status{
    padding:5px 10px;
    border-radius:6px;
    font-size:13px;
    font-weight:bold;
}

.pending{background:#fef3c7;color:#92400e;}
.verified{background:#d1fae5;color:#065f46;}
.rejected{background:#fee2e2;color:#991b1b;}

.btn-verify{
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

</style>
</head>

<body>

<div class="container-box">

<h3 class="text-center mb-4">Customer Verification Panel</h3>

<table class="table table-striped">

<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>ID No</th>
<th>License</th>
<th>Expiry</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($users)) { ?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['fullname']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['id_number']; ?></td>
<td><?php echo $row['license_number']; ?></td>
<td><?php echo $row['license_expiry']; ?></td>

<td>
<span class="status <?php echo $row['verification_status']; ?>">
<?php echo $row['verification_status']; ?>
</span>
</td>

<td>

<?php if($row['verification_status'] == 'pending') { ?>

<a href="?verify=<?php echo $row['id']; ?>" class="btn-verify">Verify</a>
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