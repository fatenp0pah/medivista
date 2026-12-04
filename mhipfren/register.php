<?php
session_start();
include 'includes/header.php';
include 'includes/navbar.php';
include 'db.php';

if(isset($_POST['register'])){

$full_name = $_POST['full_name'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$stmt = $pdo->prepare("
INSERT INTO users(full_name,email,password)
VALUES (?,?,?)
");

$stmt->execute([$full_name,$email,$password]);

header("Location: login.php");
exit();
}
?>

<main>
<section class="ask-page">

<div class="ask-box">

<h1>Create Account</h1>

<form method="POST">

<input type="text" name="full_name" placeholder="Full Name" required>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit" name="register">
Register
</button>

</form>

</div>

</section>
</main>

<?php include 'includes/footer.php'; ?>