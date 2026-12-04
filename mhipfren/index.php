<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<section class="hero">
    <div class="hero-text">
        <h1>Welcome to MediVista</h1>
        <p>Your Trusted Infectious Disease Information Portal</p>
        <a href="discover.php" class="btn">Explore Now</a>
    </div>
</section>

<section class="services">
    <h2>Our Features</h2>

    <div class="card-container">

        <a href="articles.php" class="feature-link">
            <div class="card">
                <i class="fa-solid fa-newspaper icon"></i>
                <h3>Disease Articles</h3>
                <p>Read infectious disease news, wellness tips and medical articles.</p>
            </div>
        </a>

        <a href="warnings.php" class="feature-link">
            <div class="card">
                <i class="fa-solid fa-triangle-exclamation icon"></i>
                <h3>Warning Alerts</h3>
                <p>Stay updated with public infectious disease warnings and alerts.</p>
            </div>
        </a>

        <a href="doctors.php" class="feature-link">
            <div class="card">
                <i class="fa-solid fa-user-doctor icon"></i>
                <h3>Doctor</h3>
                <p>Find healthcare specialists nearby and consultation details.</p>
            </div>
        </a>

        <a href="qa.php" class="feature-link">
            <div class="card">
                <i class="fa-solid fa-comments icon"></i>
                <h3>Q&A</h3>
                <p>Ask questions and get trusted healthcare guidance.</p>
            </div>
        </a>

    </div>
</section>

<?php include 'includes/footer.php'; ?>