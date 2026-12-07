<?php
include 'includes/header.php';
include 'includes/navbar.php';
include 'db.php';

// Auto-update expired warnings based on date
$pdo->query("
    UPDATE health_warnings 
    SET status = 'Expired' 
    WHERE expires_at IS NOT NULL 
    AND expires_at < CURDATE() 
    AND status != 'Expired'
");

if (!isset($_GET['id']) || empty($_GET['id']) || !ctype_digit($_GET['id'])) {
    header("Location: warnings.php");
    exit();
}

$id = $_GET['id'];

/* GET WARNING DETAILS */
$stmt = $pdo->prepare("
    SELECT * FROM health_warnings 
    WHERE id = ?
    AND status != 'Expired'
    AND (expires_at IS NULL OR expires_at >= CURDATE())
");
$stmt->execute([$id]);
$row = $stmt->fetch();

/* IF NO DATA */
if (!$row) {
    header("Location: warnings.php");
    exit();
}
?>

<main>

    <section class="details-page">

        <div class="warning-modal-box">

            <!-- Top -->
            <div class="modal-head">
                <h1>Warning Details</h1>
                <a href="warnings.php" class="close-btn">×</a>
            </div>

            <!-- Title -->
            <h2 class="warning-title"><?php echo htmlspecialchars($row['title']); ?></h2>

            <!-- Location -->
            <div class="location-box">
                📍 <?php echo htmlspecialchars($row['location']); ?>
            </div>

            <!-- Tags -->
            <div class="tag-row">

                <span class="tag severity <?php echo strtolower(htmlspecialchars($row['severity'])); ?>">
                    <?php echo htmlspecialchars($row['severity']); ?>
                </span>

                <span class="tag active">
                    <?php echo htmlspecialchars($row['status']); ?>
                </span>

                <span class="tag category">
                    <?php echo htmlspecialchars($row['category']); ?>
                </span>

            </div>

            <!-- Full Announcement -->
            <h3 class="mini-title">FULL ANNOUNCEMENT</h3>

            <div class="announce-box">
                <?php echo nl2br(htmlspecialchars($row['description'])); ?>
            </div>

            <!-- Info Grid -->
            <div class="info-grid">

                <div class="info-card">
                    <label>WARNING ID</label>
                    <p>#<?php echo str_pad($row['id'], 3, '0', STR_PAD_LEFT); ?></p>
                </div>

                <div class="info-card">
                    <label>CATEGORY</label>
                    <p><?php echo htmlspecialchars($row['category']); ?></p>
                </div>

                <div class="info-card">
                    <label>DATE POSTED</label>
                    <p><?php echo date("d M Y", strtotime($row['created_at'])); ?></p>
                </div>

                <div class="info-card">
                    <label>EXPIRES</label>
                    <p>
                        <?php
                        if ($row['expires_at'] != NULL) {
                            echo date("d M Y", strtotime($row['expires_at']));
                        } else {
                            echo "-";
                        }
                        ?>
                    </p>
                </div>

            </div>

            <!-- Advice -->
            <div class="advice-box">
                <h3>What you should do</h3>

                <ul>
                    <li>Follow all official instructions from Ministry of Health Malaysia.</li>
                    <li>Stay alert and monitor latest updates.</li>
                    <li>Avoid affected areas if unnecessary.</li>
                    <li>Seek medical help if symptoms appear.</li>
                </ul>
            </div>

        </div>

    </section>

</main>

<?php include 'includes/footer.php'; ?>