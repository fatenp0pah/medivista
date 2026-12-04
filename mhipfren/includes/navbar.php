<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar">

    <!-- Logo -->
    <div class="logo">
        <a href="index.php">
            <img src="images/logo.png" alt="MediVista Logo">
        </a>
    </div>

    <!-- Center Menu -->
    <ul class="nav-links">

        <li><a href="index.php">Home</a></li>

        <li><a href="articles.php">Articles</a></li>

        <li><a href="warnings.php">Warnings</a></li>

        <li><a href="doctors.php">Doctor</a></li>

        <li><a href="qa.php">Q&A</a></li>

    </ul>

    <!-- Right Side Login/Register -->
    <div class="auth-links">

        <?php if(isset($_SESSION['username'])){ ?>

        <div class="user-dropdown">

        <button class="dropbtn">
        Hi, <?php echo $_SESSION['username']; ?> ▼
        </button>

        <div class="dropdown-content">
        <a href="profile.php">Profile</a>
        <a href="logout.php">Logout</a>
        </div>

        </div>

        <?php } else { ?>

        <a href="login.php">Login</a>
        <span>/</span>
        <a href="register.php">Register</a>

        <?php } ?>

    </div>

</nav>