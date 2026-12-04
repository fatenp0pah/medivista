<?php
session_start();
include '../db.php';

if(!isset($_SESSION['admin_id'])){
header("Location: login.php");
exit();
}

$stmt = $pdo->query("SELECT * FROM doctors ORDER BY doctor_id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Doctors</title>
<link rel="stylesheet" href="../css/style.css">
</head>

<body class="admin-panel-body">

<!-- TOPBAR -->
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

<div class="admin-head">
<h1>Manage Doctors</h1>
<p>Add, edit and manage doctor profiles.</p>
</div>

<a href="add_doctor.php" class="admin-add-btn">
+ Add Doctor
</a>

<div class="admin-table-wrap">

<table class="admin-table">

<tr>
<th>ID</th>
<th>Name</th>
<th>Specialization</th>
<th>Phone</th>
<th>Email</th>
<th>Availability</th>
<th>Action</th>
</tr>

<?php while($row = $stmt->fetch()){ ?>

<tr>

<td><?php echo $row['doctor_id']; ?></td>

<td><?php echo $row['doctor_name']; ?></td>

<td><?php echo $row['specialization']; ?></td>

<td><?php echo $row['phone']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['availability']; ?></td>

<td>

<a href="edit_doctor.php?id=<?php echo $row['doctor_id']; ?>"
class="edit-btn">
Edit
</a>

<a href="delete_doctor.php?id=<?php echo $row['doctor_id']; ?>"
class="delete-btn"
onclick="return confirm('Delete this doctor?')">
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