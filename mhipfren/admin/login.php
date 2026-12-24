<?php
ob_start();
session_start();
include '../db.php';

$error = '';

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $pdo->prepare("SELECT * FROM admin WHERE username=? AND password=?");
    $stmt->execute([$username, $password]);

    if($stmt->rowCount() > 0){

        $row = $stmt->fetch();

        $_SESSION['admin_id']   = $row['admin_id'];
        $_SESSION['admin_name'] = $row['username'];

        header("Location: dashboard.php");
        exit();

    }else{
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body class="admin-dark-body">

<div class="admin-login-wrap">

    <!-- LEFT -->
    <div class="admin-left">

        <h1>MediVista Healthcare Information Portal</h1>

        <p>
        Securely manage healthcare articles, warning alerts,
        doctors, users and Q&A system.
        </p>

        <a href="../login.php" class="back-user-btn">
        ← Back to User Login
        </a>

    </div>

    <!-- RIGHT -->
    <div class="admin-right">

        <div class="admin-glass-card">

            <h2>Admin Login</h2>

            <?php if($error != ''){ ?>
                <p class="admin-error"><?php echo $error; ?></p>
            <?php } ?>

            <form method="POST" action="">

                <input type="text" name="username" placeholder="Username" required>

                <input type="password" name="password" placeholder="Password" required>

                <button type="submit">Login</button>

            </form>

        </div>

    </div>

</div>

</body>
</html>
