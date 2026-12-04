<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>
<?php include 'db.php'; ?>

<main>

<section class="doctors-page">

    <h1>Our Doctors</h1>
    <p class="page-desc">Meet trusted healthcare specialists and consultation experts.</p>

    <div class="doctor-grid">

        <?php
        $stmt = $pdo->query("SELECT * FROM doctors ORDER BY doctor_id DESC");

        while($row = $stmt->fetch()){
        ?>

        <div class="doctor-card">

            <div class="doctor-icon">
                <i class="fa-solid fa-user-doctor"></i>
            </div>

            <h2><?php echo $row['doctor_name']; ?></h2>

            <span class="specialization">
                <?php echo $row['specialization']; ?>
            </span>

            <p><strong>Phone:</strong> <?php echo $row['phone']; ?></p>

            <p><strong>Email:</strong> <?php echo $row['email']; ?></p>

            <p><strong>Availability:</strong> <?php echo $row['availability']; ?></p>

        </div>

        <?php } ?>

    </div>

</section>

</main>

<?php include 'includes/footer.php'; ?>