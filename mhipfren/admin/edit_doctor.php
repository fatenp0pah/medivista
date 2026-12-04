<?php
session_start();
include '../db.php';

if(!isset($_SESSION['admin_id'])){
header("Location: login.php");
exit();
}

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM doctors WHERE doctor_id=?");
$stmt->execute([$id]);
$row = $stmt->fetch();

if(!$row){
header("Location: doctors.php");
exit();
}

if(isset($_POST['update'])){

$doctor_name    = $_POST['doctor_name'];
$specialization = $_POST['specialization'];
$phone          = $_POST['phone'];
$email          = $_POST['email'];
$availability   = $_POST['availability'];

$update = $pdo->prepare("
UPDATE doctors
SET doctor_name=?,
specialization=?,
phone=?,
email=?,
availability=?
WHERE doctor_id=?
");

$update->execute([
$doctor_name,
$specialization,
$phone,
$email,
$availability,
$doctor_id
]);

header("Location: doctors.php");
exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Doctor</title>
<link rel="stylesheet" href="../css/style.css">
</head>

<body class="admin-panel-body">

<section class="admin-dashboard">

<div class="admin-head">
<h1>Edit Doctor</h1>
<p>Update doctor profile information.</p>
</div>

<form method="POST" class="admin-form">

<input type="text" name="name"
value="<?php echo $row['doctor_name']; ?>" required>

<input type="text" name="specialization"
value="<?php echo $row['specialization']; ?>" required>

<input type="text" name="phone"
value="<?php echo $row['phone']; ?>">

<input type="email" name="email"
value="<?php echo $row['email']; ?>">

<input type="text" name="availability"
value="<?php echo $row['availability']; ?>">

<button type="submit" name="update">
Update Doctor
</button>

<a href="doctors.php" class="cancel-btn">
Back
</a>

</form>

</section>

</body>
</html>