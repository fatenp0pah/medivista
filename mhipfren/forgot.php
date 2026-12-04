<?php
include 'includes/header.php';
include 'includes/navbar.php';
include 'db.php';

$msg = "";
$error = "";

if(isset($_POST['reset'])){

    $email = trim($_POST['email']);

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$email]);

    if($stmt->rowCount() > 0){

        $msg = "Password reset request received. Please contact administrator or continue to reset page.";

    }else{
        $error = "Email not found.";
    }
}
?>

<main>

<section class="ask-page">

<div class="ask-box">

<h1>Forgot Password</h1>

<p class="page-desc">
Enter your registered email address.
</p>

<?php if($msg != ''){ ?>
<p class="success-msg"><?php echo $msg; ?></p>
<?php } ?>

<?php if($error != ''){ ?>
<p class="error-msg"><?php echo $error; ?></p>
<?php } ?>

<form method="POST">

<input type="email" name="email" placeholder="Enter Email" required>

<button type="submit" name="reset">
Submit
</button>

</form>

<p class="admin-link">
<a href="login.php">← Back to Login</a>
</p>

</div>

</section>

</main>

<?php include 'includes/footer.php'; ?>