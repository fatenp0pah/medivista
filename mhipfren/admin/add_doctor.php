<?php
session_start();
include '../db.php';

if(!isset($_SESSION['admin_id'])){
header("Location: login.php");
exit();
}

if(isset($_POST['submit'])){

$doctor_name       = $_POST['name'];
$specialization = $_POST['specialization'];
$phone      = $_POST['phone'];
$email      = $_POST['email'];
$availability   = $_POST['availability'];

$stmt = $pdo->prepare("
INSERT INTO doctors
(doctor_name, specialization, phone, email, availability)
VALUES (?,?,?,?,?)
");

$stmt->execute([
$doctor_name,
$specialization,
$phone,
$email,
$availability
]);

header("Location: doctors.php");
exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Doctor</title>
<link rel="stylesheet" href="../css/style.css">
</head>

<body class="admin-panel-body">

<section class="admin-dashboard">

<div class="admin-head">
<h1>Add Doctor</h1>
<p>Create a new doctor profile.</p>
</div>

<form method="POST" class="admin-form">

<input type="text" name="doctor_name" placeholder="Doctor Name" required>

<select name="specialization" required>
<option value="">Select Specialization</option>
<option value="Cardiologist">Cardiologist</option>
<option value="Dermatologist">Dermatologist</option>
<option value="Neurologist">Neurologist</option>
<option value="Pediatrician">Pediatrician</option>
<option value="Orthopedic">Orthopedic</option>
<option value="General Physician">General Physician</option>
</select>

<input type="text" name="phone" placeholder="Phone Number">

<input type="email" name="email" placeholder="Email Address">

<input type="text" name="availability" placeholder="Availability (e.g. Mon-Fri 9am-5pm)">

<button type="submit" name="submit">
Save Doctor
</button>

<a href="doctors.php" class="cancel-btn">
Back
</a>

</form>

</section>

</body>
</html>