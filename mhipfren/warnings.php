<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>
<?php include 'db.php'; ?>

<?php
// Auto-update expired warnings based on date
$pdo->query("
    UPDATE health_warnings 
    SET status = 'Expired' 
    WHERE expires_at IS NOT NULL 
    AND expires_at < CURDATE() 
    AND status != 'Expired'
");

$level = $_GET['level'] ?? '';

// CR-301: only accept known severity levels in the filter
$allowedLevels = ['Critical', 'High', 'Medium', 'Low', 'Informational'];
if (!in_array($level, $allowedLevels, true)) {
    $level = '';
}

$limit = 6; // number of warnings per page
$page = isset($_GET['page']) && ctype_digit($_GET['page']) ? (int) $_GET['page'] : 1;
if ($page < 1) {
    $page = 1;
}

$offset = ($page - 1) * $limit;

if ($level != '') {
    $stmt = $pdo->prepare("
        SELECT * FROM health_warnings 
        WHERE severity = ? 
        AND status = 'Active'  -- CR-301: hide Draft and Expired 
        AND (expires_at IS NULL OR expires_at >= CURDATE())
        ORDER BY id DESC
        LIMIT ? OFFSET ?
    ");
    $stmt->bindValue(1, $level, PDO::PARAM_STR);
    $stmt->bindValue(2, $limit, PDO::PARAM_INT);
    $stmt->bindValue(3, $offset, PDO::PARAM_INT);
    $stmt->execute();

    $countStmt = $pdo->prepare("
        SELECT COUNT(*) FROM health_warnings
        WHERE severity = ?
        AND status = 'Active'  -- CR-301: hide Draft and Expired
        AND (expires_at IS NULL OR expires_at >= CURDATE())
    ");
    $countStmt->execute([$level]);
} else {
    $stmt = $pdo->prepare("
        SELECT * FROM health_warnings 
        WHERE status = 'Active'  -- CR-301: hide Draft and Expired 
        AND (expires_at IS NULL OR expires_at >= CURDATE())
        ORDER BY id DESC
        LIMIT ? OFFSET ?
    ");
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->bindValue(2, $offset, PDO::PARAM_INT);
    $stmt->execute();

    $countStmt = $pdo->query("
        SELECT COUNT(*) FROM health_warnings
        WHERE status = 'Active'  -- CR-301: hide Draft and Expired
        AND (expires_at IS NULL OR expires_at >= CURDATE())
    ");
}

$totalRecords = $countStmt->fetchColumn();
$totalPages = ceil($totalRecords / $limit);
?>

<style>
    .warnings-page {
        max-width: 1100px;
        margin: 0 auto;
        padding: 40px 32px;
    }

    .page-header {
        margin-bottom: 28px;
    }

    .page-header h1 {
        font-size: 26px;
        color: #2c3e50;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .page-header p {
        font-size: 14.5px;
        color: #7f8c8d;
    }

    .filter-bar {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 28px;
    }

    .filter-btn {
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        padding: 7px 16px;
        border-radius: 20px;
        border: 1px solid #d5dbe3;
        background: #fff;
        color: #5d6d7e;
        transition: all 0.15s;
    }

    .filter-btn:hover {
        border-color: #2c3e50;
        color: #2c3e50;
    }

    .filter-btn.active {
        background: #2c3e50;
        color: #fff;
        border-color: #2c3e50;
    }

    .filter-btn.critical:hover,
    .filter-btn.critical.active {
        background: #c0392b;
        border-color: #c0392b;
        color: #fff;
    }

    .filter-btn.high:hover,
    .filter-btn.high.active {
        background: #d35400;
        border-color: #d35400;
        color: #fff;
    }

    .filter-btn.medium:hover,
    .filter-btn.medium.active {
        background: #b7950b;
        border-color: #b7950b;
        color: #fff;
    }

    .filter-btn.low:hover,
    .filter-btn.low.active {
        background: #1e8449;
        border-color: #1e8449;
        color: #fff;
    }

    .warning-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
    }

    .warning-link {
        text-decoration: none;
        color: inherit;
        display: block;
    }

    .warning-card {
        background: #fff;
        border: 1px solid #e0e4ea;
        border-left: 4px solid #e0e4ea;
        border-radius: 8px;
        padding: 20px 22px;
        transition: box-shadow 0.15s, transform 0.15s;
        height: 100%;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .warning-card:hover {
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        transform: translateY(-2px);
    }

    .warning-card.critical {
        border-left-color: #c0392b;
    }

    .warning-card.high {
        border-left-color: #d35400;
    }

    .warning-card.medium {
        border-left-color: #b7950b;
    }

    .warning-card.low {
        border-left-color: #1e8449;
    }

    .warning-card.informational {
        border-left-color: #2471a3;
    }

    .card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .severity-badge {
        display: inline-block;
        font-size: 11.5px;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 12px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .severity-badge.critical {
        background: #fdecea;
        color: #c0392b;
    }

    .severity-badge.high {
        background: #fef3e7;
        color: #d35400;
    }

    .severity-badge.medium {
        background: #fef9e7;
        color: #b7950b;
    }

    .severity-badge.low {
        background: #eafaf1;
        color: #1e8449;
    }

    .severity-badge.informational {
        background: #eaf1fb;
        color: #2471a3;
    }

    .status-pill {
        font-size: 11.5px;
        font-weight: 600;
        padding: 3px 10px;
        border-radius: 12px;
        background: #eafaf1;
        color: #1e8449;
    }

    .status-pill.draft {
        background: #f0f3f6;
        color: #7f8c8d;
    }

    .status-pill.expired {
        background: #f0f3f6;
        color: #95a5a6;
    }

    .warning-card h2 {
        font-size: 15px;
        font-weight: 700;
        color: #2c3e50;
        line-height: 1.4;
    }

    .card-meta {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .meta-row {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        color: #7f8c8d;
    }

    .meta-row span {
        color: #555;
        font-weight: 500;
    }

    .card-desc {
        font-size: 13.5px;
        color: #666;
        line-height: 1.6;
        flex: 1;
    }

    .card-footer {
        margin-top: 4px;
        padding-top: 12px;
        border-top: 1px solid #f0f3f6;
        font-size: 12.5px;
        color: #95a5a6;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .read-more {
        font-size: 12.5px;
        font-weight: 700;
        color: #2c3e50;
    }

    .pagination {
        margin-top: 32px;
        text-align: center;
    }

    .pagination a {
        display: inline-block;
        padding: 9px 14px;
        margin: 4px;
        border-radius: 8px;
        background: #ffffff;
        color: #2c3e50;
        text-decoration: none;
        font-weight: 600;
        border: 1px solid #d5dbe3;
        transition: all 0.15s;
    }

    .pagination a:hover,
    .pagination .active-page {
        background: #2c3e50;
        color: #ffffff;
        border-color: #2c3e50;
    }

    /* CR-301: Informational filter and card colour */
    .filter-btn.informational:hover,
    .filter-btn.informational.active {
        background: #2980b9;
        color: #fff;
        border-color: #2980b9;
    }

    .empty-state {
        text-align: center;
        color: #7f8c8d;
        padding: 30px 0;
    }
</style>

<main>
    <section class="warnings-page">

        <div class="page-header">
            <h1>Warning Alerts</h1>
            <p>Latest infectious disease warnings and public health alerts.</p>
        </div>

        <div class="filter-bar">
            <a href="warnings.php"
                class="filter-btn <?php echo ($level == '') ? 'active' : ''; ?>">
                All
            </a>
            <a href="warnings.php?level=Critical&page=1"
                class="filter-btn critical <?php echo ($level == 'Critical') ? 'active' : ''; ?>">
                Critical
            </a>
            <a href="warnings.php?level=High&page=1"
                class="filter-btn high <?php echo ($level == 'High') ? 'active' : ''; ?>">
                High
            </a>
            <a href="warnings.php?level=Medium&page=1"
                class="filter-btn medium <?php echo ($level == 'Medium') ? 'active' : ''; ?>">
                Medium
            </a>
            <a href="warnings.php?level=Low&page=1"
                class="filter-btn low <?php echo ($level == 'Low') ? 'active' : ''; ?>">
                Low
            </a>
            <!-- CR-301: filter button for the Informational severity -->
            <a href="warnings.php?level=Informational&page=1"
                class="filter-btn informational <?php echo ($level == 'Informational') ? 'active' : ''; ?>">
                Informational
            </a>
        </div>

        <?php if ($totalRecords == 0) { ?>
            <!-- CR-301: clear message when no active warning matches -->
            <p class="empty-state">There are no active <?php echo $level != '' ? htmlspecialchars(strtolower($level)) . ' ' : ''; ?>warnings at the moment.</p>
        <?php } ?>

        <div class="warning-grid">

            <?php while ($row = $stmt->fetch()) { ?>

                <a href="warning_details.php?id=<?php echo $row['id']; ?>" class="warning-link">
                    <div class="warning-card <?php echo strtolower($row['severity']); ?>">

                        <div class="card-top">
                            <span class="severity-badge <?php echo strtolower($row['severity']); ?>">
                                <?php echo $row['severity']; ?>
                            </span>
                            <span class="status-pill <?php echo strtolower($row['status']); ?>">
                                <?php echo $row['status']; ?>
                            </span>
                        </div>

                        <h2><?php echo htmlspecialchars($row['title']); ?></h2>

                        <div class="card-meta">
                            <div class="meta-row">
                                &#128197; Category: <span><?php echo htmlspecialchars($row['category']); ?></span>
                            </div>
                            <div class="meta-row">
                                &#128205; Location: <span><?php echo htmlspecialchars($row['location']); ?></span>
                            </div>
                        </div>

                        <p class="card-desc">
                            <?php echo htmlspecialchars(substr($row['description'], 0, 120)); ?>...
                        </p>

                        <div class="card-footer">
                            <?php if ($row['status'] != 'Expired') { ?>
                                <span>Expires: <?php echo $row['expires_at'] ? date("d M Y", strtotime($row['expires_at'])) : '—'; ?></span>
                            <?php } else { ?>
                                <span></span>
                            <?php } ?>
                            <span class="read-more">Read more &rarr;</span>
                        </div>

                    </div>
                </a>

            <?php } ?>

        </div>

        <?php if ($totalPages > 1) { ?>
            <div class="pagination">

                <?php if ($page > 1) { ?>
                    <a href="warnings.php?page=<?php echo $page - 1; ?><?php echo $level != '' ? '&level=' . urlencode($level) : ''; ?>">
                        Previous
                    </a>
                <?php } ?>

                <?php for ($i = 1; $i <= $totalPages; $i++) { ?>
                    <a href="warnings.php?page=<?php echo $i; ?><?php echo $level != '' ? '&level=' . urlencode($level) : ''; ?>"
                        class="<?php echo ($i == $page) ? 'active-page' : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php } ?>

                <?php if ($page < $totalPages) { ?>
                    <a href="warnings.php?page=<?php echo $page + 1; ?><?php echo $level != '' ? '&level=' . urlencode($level) : ''; ?>">
                        Next
                    </a>
                <?php } ?>

            </div>
        <?php } ?>

    </section>
</main>

<?php include 'includes/footer.php'; ?>