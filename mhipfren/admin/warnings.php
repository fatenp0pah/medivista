<?php
session_start();
include '../db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Auto-update expired warnings based on date
$pdo->query("
    UPDATE health_warnings 
    SET status = 'Expired' 
    WHERE expires_at IS NOT NULL 
    AND expires_at < CURDATE() 
    AND status != 'Expired'
");

$stmt = $pdo->query("SELECT * FROM health_warnings ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>

<head>
    <title>Manage Warnings</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="admin-panel-body">

    <!-- TOPBAR -->
    <nav class="admin-topbar">

        <div class="admin-brand">MediVista Admin</div>

        <div class="admin-menu">
            <a href="dashboard.php">Dashboard</a>
            <a href="articles.php">Articles</a>
            <a href="warnings.php">Warnings</a>
            <a href="doctors.php">Doctors</a>
            <a href="qa.php">Q&A</a>
            <a href="users.php">Users</a>
            <a href="logout.php">Logout</a>
        </div>

    </nav>

    <section class="admin-dashboard">

        <div class="admin-head">
            <h1>Manage Warnings</h1>
            <p>Create and manage public health warning alerts.</p>
        </div>

        <a href="add_warning.php" class="admin-add-btn">
            + Add Warning
        </a>

        <div class="admin-table-wrap">

            <table class="admin-table">

                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Severity</th>
                    <th>Status</th>
                    <th>Expires</th>
                    <th>Action</th>
                </tr>

                <?php while ($row = $stmt->fetch()) { ?>

                    <tr>

                        <td><?php echo $row['id']; ?></td>

                        <td><?php echo htmlspecialchars($row['title']); ?></td>

                        <td>
                            <span class="sev-badge <?php echo strtolower(htmlspecialchars($row['severity'])); ?>">
                                <?php echo htmlspecialchars($row['severity']); ?>
                            </span>
                        </td>

                        <td><?php echo htmlspecialchars($row['status']); ?></td>

                        <td><?php echo htmlspecialchars($row['expires_at']); ?></td>

                        <td>
                            <a href="edit_warning.php?id=<?php echo htmlspecialchars($row['id']); ?>"
                                class="edit-btn">
                                Edit
                            </a>

                            <a href="delete_warning.php?id=<?php echo htmlspecialchars($row['id']); ?>"
                                class="delete-btn"
                                onclick="return confirm('Delete this warning?')">
                                Delete
                            </a>

                        </td>

                    </tr>

                <?php } ?>

            </table>

        </div>

    </section>

</body>

</html>