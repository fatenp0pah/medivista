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

// CR-303: search and filter options from the URL
$search   = trim($_GET['search'] ?? '');
$fStatus  = $_GET['status'] ?? '';
$fSev     = $_GET['severity'] ?? '';

$statuses   = ['Active', 'Draft', 'Expired'];
$severities = ['Critical', 'High', 'Medium', 'Low', 'Informational'];

// Build the query only from safe, known values
$where  = [];
$params = [];

if ($search !== '') {
    $where[]  = "(title LIKE ? OR location LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if (in_array($fStatus, $statuses, true)) {
    $where[]  = "status = ?";
    $params[] = $fStatus;
}
if (in_array($fSev, $severities, true)) {
    $where[]  = "severity = ?";
    $params[] = $fSev;
}

$sql = "SELECT * FROM health_warnings";
if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$warnings = $stmt->fetchAll();

// CR-303: count by status for the summary line
$counts = $pdo->query("SELECT status, COUNT(*) AS total FROM health_warnings GROUP BY status")
    ->fetchAll(PDO::FETCH_KEY_PAIR);

// CR-303: feedback after add / update / delete
$messages = [
    'added'     => ['success', 'Warning added successfully.'],
    'updated'   => ['success', 'Warning updated successfully.'],
    'deleted'   => ['success', 'Warning deleted successfully.'],
    'notfound'  => ['error',   'Warning not found. It may have been deleted already.'],
];
$msg = $messages[$_GET['msg'] ?? ''] ?? null;
?>

<!DOCTYPE html>
<html>

<head>
    <title>Manage Warnings</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        /* CR-303: search bar, summary and messages */
        .warn-tools {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            margin: 18px 0;
        }

        .warn-tools input,
        .warn-tools select {
            padding: 9px 12px;
            border: 1px solid #ccd6dd;
            border-radius: 6px;
            font-size: 14px;
        }

        .warn-tools input[type=text] {
            min-width: 260px;
        }

        .warn-tools button {
            padding: 9px 18px;
            border: none;
            border-radius: 6px;
            background: #2c3e50;
            color: #fff;
            cursor: pointer;
        }

        .warn-tools .reset-link {
            color: #7f8c8d;
            font-size: 14px;
        }

        .warn-summary {
            display: flex;
            gap: 10px;
            margin-bottom: 6px;
            font-size: 14px;
        }

        .warn-summary span {
            background: #f4f6f8;
            border-radius: 20px;
            padding: 5px 12px;
        }

        .flash {
            padding: 12px 16px;
            border-radius: 8px;
            margin: 14px 0;
        }

        .flash.success {
            background: #eafaf1;
            border: 1px solid #27ae60;
            color: #1e8449;
        }

        .flash.error {
            background: #fdecea;
            border: 1px solid #e74c3c;
            color: #c0392b;
        }

        .no-result {
            text-align: center;
            color: #7f8c8d;
            padding: 20px;
        }
    </style>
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

        <?php if ($msg) { ?>
            <!-- CR-303: success / error message -->
            <div class="flash <?php echo $msg[0]; ?>"><?php echo $msg[1]; ?></div>
        <?php } ?>

        <!-- CR-303: search and filter -->
        <form method="GET" class="warn-tools">
            <input type="text" name="search" placeholder="Search title or location"
                value="<?php echo htmlspecialchars($search); ?>">

            <select name="status">
                <option value="">All statuses</option>
                <?php foreach ($statuses as $s) { ?>
                    <option value="<?php echo $s; ?>" <?php echo $fStatus === $s ? 'selected' : ''; ?>><?php echo $s; ?></option>
                <?php } ?>
            </select>

            <select name="severity">
                <option value="">All severities</option>
                <?php foreach ($severities as $s) { ?>
                    <option value="<?php echo $s; ?>" <?php echo $fSev === $s ? 'selected' : ''; ?>><?php echo $s; ?></option>
                <?php } ?>
            </select>

            <button type="submit">Search</button>
            <a href="warnings.php" class="reset-link">Reset</a>
        </form>

        <div class="warn-summary">
            <span>Active: <?php echo $counts['Active'] ?? 0; ?></span>
            <span>Draft: <?php echo $counts['Draft'] ?? 0; ?></span>
            <span>Expired: <?php echo $counts['Expired'] ?? 0; ?></span>
            <span>Showing: <?php echo count($warnings); ?></span>
        </div>

        <div class="admin-table-wrap">

            <table class="admin-table">

                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Location</th>
                    <th>Severity</th>
                    <th>Status</th>
                    <th>Expires</th>
                    <th>Action</th>
                </tr>

                <?php if (empty($warnings)) { ?>
                    <tr>
                        <td colspan="7" class="no-result">No warnings match your search.</td>
                    </tr>
                <?php } ?>

                <?php foreach ($warnings as $row) { ?>

                    <tr>

                        <td><?php echo $row['id']; ?></td>

                        <td><?php echo htmlspecialchars($row['title']); ?></td>

                        <td><?php echo htmlspecialchars($row['location']); ?></td>

                        <td>
                            <span class="sev-badge <?php echo strtolower(htmlspecialchars($row['severity'])); ?>">
                                <?php echo htmlspecialchars($row['severity']); ?>
                            </span>
                        </td>

                        <td><?php echo htmlspecialchars($row['status']); ?></td>

                        <td><?php echo $row['expires_at'] ? date('d M Y', strtotime($row['expires_at'])) : '-'; ?></td>

                        <td>
                            <a href="edit_warning.php?id=<?php echo htmlspecialchars($row['id']); ?>"
                                class="edit-btn">
                                Edit
                            </a>

                            <a href="delete_warning.php?id=<?php echo htmlspecialchars($row['id']); ?>"
                                class="delete-btn"
                                onclick="return confirm('Delete this warning? This cannot be undone.')">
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