<?php
session_start();
include '../db.php';

if(!isset($_SESSION['admin_id'])){
header("Location: login.php");
exit();
}

$stmt = $pdo->query("
SELECT *
FROM users
ORDER BY user_id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Users</title>
<link rel="stylesheet" href="../css/style.css">
</head>

<body class="admin-panel-body">

<nav class="admin-topbar">

<div class="admin-brand">MediVista Admin</div>

<div class="admin-menu">
<a href="dashboard.php">Dashboard</a>
<a href="articles.php">Articles</a>
<a href="warnings.php">Warnings</a>
<a href="doctors.php">Doctors</a>
<a href="qa.php">Q&A</a>
<a href="users.php">Users</a>
<a href="logout.php">Logout</a>
</div>

</nav>

<section class="admin-dashboard">

<h1 class="admin-title">Manage Users</h1>
<p class="admin-subtitle">
View, manage and remove registered users.
</p>

<div class="admin-table-box">

<table class="admin-table">

<tr>
<th>ID</th>
<th>Full Name</th>
<th>Email</th>
<th>Phone</th>
<th>Gender</th>
<th>D.O.B</th>
<th>Address</th>
<th>Date Joined</th>
<th>Action</th>
</tr>

<?php while($row = $stmt->fetch()){ ?>
    
<tr>
<td><?php echo $row['user_id']; ?></td>
<td><?php echo $row['full_name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><?php echo $row['gender']; ?></td>
<td><?php echo date("d M Y", strtotime($row['date_of_birth'])); ?></td>
<td><?php echo $row['address']; ?></td>
<td><?php echo date("d M Y", strtotime($row['created_at'])); ?></td>

<td>
<a href="delete_user.php?id=<?php echo $row['user_id']; ?>"
class="btn-delete"
onclick="return confirm('Delete this user?')">
Delete
</a>
</td>

</tr>

<?php } ?>

</table>

</div>

</section>

</body>
</html>