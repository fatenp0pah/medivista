
<?php
session_start();
include 'db.php';

$error = '';

if (isset($_POST['register'])) {

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Check whether passwords match
    if ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    }

    // Check password complexity
    elseif (
        strlen($password) < 8 ||
        !preg_match('/[A-Z]/', $password) ||
        !preg_match('/[a-z]/', $password) ||
        !preg_match('/[0-9]/', $password) ||
        !preg_match('/[^A-Za-z0-9]/', $password)
    ) {
        $error = "Password must contain at least 8 characters, including uppercase, lowercase, number and special character.";
    }

    else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("
            INSERT INTO users (full_name, email, password)
            VALUES (?, ?, ?)
        ");

        $stmt->execute([
            $full_name,
            $email,
            $hashed_password
        ]);

        header("Location: login.php");
        exit();
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<main>
<section class="ask-page">

<div class="ask-box">

<h1>Create Account</h1>

<?php if (!empty($error)): ?>
    <p style="color: red;">
        <?php echo htmlspecialchars($error); ?>
    </p>
<?php endif; ?>

<form method="POST">

    <input type="text" name="full_name"
        placeholder="Full Name" required>

    <input type="email" name="email"
        placeholder="Email" required>

    <input type="password" name="password"
        placeholder="Password" required>

    <input type="password" name="confirm_password"
        placeholder="Confirm Password" required>

    <p style="font-size: 13px;">
        Password must contain at least 8 characters,
        one uppercase letter, one lowercase letter,
        one number and one special character.
    </p>

    <button type="submit" name="register">
        Register
    </button>

</form>

</div>
</section>
</main>

<?php include 'includes/footer.php'; ?>
