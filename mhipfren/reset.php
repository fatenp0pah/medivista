<?php
include 'includes/header.php';
include 'includes/navbar.php';
include 'db.php';

$msg = "";
$error = "";

$email = $_GET['email'] ?? '';

if(isset($_POST['update'])){

    $email = $_POST['email'];
    $newpass = trim($_POST['password']);

    $stmt = $pdo->prepare("UPDATE users SET password=? WHERE email=?");
    $stmt->execute([$newpass,$email]);

    $msg = "Password updated successfully.";
}
?>

<main>

<section class="ask-page">

<div class="ask-box">

<h1>Reset Password</h1>

<p class="page-desc">
Create your new password.
</p>

<?php if($msg != ''){ ?>
<p class="success-msg"><?php echo $msg; ?></p>
<?php } ?>

<?php if($error != ''){ ?>
<p class="error-msg"><?php echo $error; ?></p>
<?php } ?>

<form method="POST">

<input type="hidden" name="email" value="<?php echo $email; ?>">

<input type="password" name="password" placeholder="New Password" required>

<button type="submit" name="update">
Update Password
</button>

</form>

<p class="admin-link">
<a href="login.php">← Back to Login</a>
</p>

</div>

</section>

</main>

<?php include 'includes/footer.php'; ?>