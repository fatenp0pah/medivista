
<?php
session_start();
include 'includes/header.php';
include 'includes/navbar.php';
include 'db.php';

$error = "";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);

    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['username'] = $user['full_name'];
        $_SESSION['user_id'] = $user['user_id'];

        header("Location: index.php");
        exit();

    } else {
        $error = "Login failed. Please check your email and password and try again.";
    }
}
?>

<main>
<section class="ask-page">

<div class="ask-box">

<h1>Login</h1>

<?php if (!empty($error)) { ?>
    <p style="color:red;">
        <?php echo htmlspecialchars($error); ?>
    </p>
<?php } ?>

<form method="POST">

    <input type="email" name="email"
        placeholder="Email" required>

    <div style="position: relative;">
        <input
            type="password"
            name="password"
            id="password"
            placeholder="Password"
            required
            style="width: 100%;"
        >

        <button
            type="button"
            onclick="togglePassword()"
            id="toggleButton"
            style="position:absolute; right:10px; top:50%;
            transform:translateY(-50%); background:none;
            border:none; cursor:pointer; color:#333;"
        >
            Show
        </button>
    </div>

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

<script>
function togglePassword() {
    const password = document.getElementById("password");
    const button = document.getElementById("toggleButton");

    if (password.type === "password") {
        password.type = "text";
        button.textContent = "Hide";
    } else {
        password.type = "password";
        button.textContent = "Show";
    }
}
</script>

<?php include 'includes/footer.php'; ?>
