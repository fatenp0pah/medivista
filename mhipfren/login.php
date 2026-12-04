<?php
session_start();
include 'includes/header.php';
include 'includes/navbar.php';
include 'db.php';

$error = "";

if(isset($_POST['login'])){

$email = $_POST['email'];
$password = $_POST['password'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
$stmt->execute([$email]);

$user = $stmt->fetch();

if($user && password_verify($password,$user['password'])){

$_SESSION['username'] = $user['full_name'];
$_SESSION['user_id'] = $user['user_id'];

header("Location: index.php");
exit();

}else{
$error = "Invalid Email or Password";
}

}
?>

<main>
<section class="ask-page">

<div class="ask-box">

<h1>Login</h1>

<?php if($error){ ?>
<p style="color:red;"><?php echo $error; ?></p>
<?php } ?>

<form method="POST">

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit" name="login">Login</button>

<div class="login-links">

<a href="forgot.php">Forgot Password?</a>

<span>|</span>

<a href="register.php">Register Here</a>

</div>

<p class="admin-link">
<a href="admin/login.php">Login as Admin</a>
</p>

</form>

</div>

</section>
</main>

<?php include 'includes/footer.php'; ?>