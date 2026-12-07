<?php
session_start();
include '../db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require 'warning_validation.php';   // CR-302

// CR-302: the id must be a number
$id = $_GET['id'] ?? '';
if (!ctype_digit((string) $id)) {
    header("Location: warnings.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM health_warnings WHERE id=?");
$stmt->execute([$id]);
$row = $stmt->fetch();

if (!$row) {
    header("Location: warnings.php");
    exit();
}

$errors = [];

if (isset($_POST['update'])) {
    // CR-302: validate on the server before saving
    [$errors, $data] = validate_warning($_POST);

    if (empty($errors)) {
        $update = $pdo->prepare("
            UPDATE health_warnings
            SET title=?,
                category=?,
                severity=?,
                location=?,
                description=?,
                what_to_do=?,
                status=?,
                expires_at=?
            WHERE id=?
        ");

        $update->execute([
            $data['title'],
            $data['category'],
            $data['severity'],
            $data['location'],
            $data['description'],
            $data['what_to_do'],
            $data['status'],
            $data['expires_at'],   // NULL when left empty
            $id
        ]);

        header("Location: warnings.php?msg=updated");   // CR-303 success message
        exit();
    }

    // Keep what the admin typed so they only fix the wrong field
    $row = array_merge($row, $data);
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Warning</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            color: #333;
        }

        .admin-topbar {
            background: #2c3e50;
            color: white;
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 52px;
        }

        .admin-brand {
            font-size: 16px;
            font-weight: bold;
        }

        .admin-menu {
            display: flex;
            gap: 4px;
        }

        .admin-menu a {
            color: #cdd6e0;
            text-decoration: none;
            font-size: 13.5px;
            padding: 6px 12px;
            border-radius: 4px;
            transition: background 0.15s;
        }

        .admin-menu a:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
        }

        .admin-menu a.active {
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
        }

        .admin-dashboard {
            padding: 28px 32px;
            max-width: 860px;
            margin: 0 auto;
        }

        .admin-head {
            margin-bottom: 20px;
        }

        .admin-head h1 {
            font-size: 22px;
            color: #2c3e50;
            margin-bottom: 4px;
        }

        .admin-head p {
            font-size: 14px;
            color: #7f8c8d;
        }

        .form-card {
            background: #fff;
            border: 1px solid #e0e4ea;
            border-radius: 8px;
            padding: 28px 32px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px 24px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-group label {
            font-size: 12.5px;
            font-weight: 700;
            color: #5d6d7e;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            font-family: Arial, sans-serif;
            font-size: 13.5px;
            color: #333;
            background: #fff;
            border: 1px solid #d5dbe3;
            border-radius: 5px;
            padding: 9px 12px;
            outline: none;
            transition: border-color 0.15s;
            width: 100%;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #2c3e50;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 110px;
        }

        .form-group select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23888' stroke-width='2'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            padding-right: 32px;
        }

        .sev-hint {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            margin-top: 2px;
        }

        .sev-dot {
            font-size: 11.5px;
            padding: 2px 8px;
            border-radius: 10px;
            font-weight: 600;
        }

        .sev-dot.critical {
            background: #fdecea;
            color: #c0392b;
        }

        .sev-dot.high {
            background: #fef3e7;
            color: #d35400;
        }

        .sev-dot.medium {
            background: #fef9e7;
            color: #b7950b;
        }

        .sev-dot.low {
            background: #eafaf1;
            color: #1e8449;
        }

        .sev-dot.info {
            background: #eaf1fb;
            color: #2471a3;
        }

        .section-divider {
            grid-column: 1 / -1;
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 8px 0 4px;
        }

        .section-divider span {
            font-size: 12px;
            font-weight: 700;
            color: #5d6d7e;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            white-space: nowrap;
        }

        .section-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #f0f3f6;
        }

        .field-hint {
            font-size: 12px;
            color: #95a5a6;
            margin-top: -2px;
        }

        .form-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid #f0f3f6;
        }

        .update-btn {
            background: #2c3e50;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-family: Arial, sans-serif;
            font-size: 13.5px;
            font-weight: 700;
            padding: 10px 24px;
            cursor: pointer;
            transition: background 0.15s;
        }

        .update-btn:hover {
            background: #3d5166;
        }

        .cancel-btn {
            background: #fff;
            color: #5d6d7e;
            border: 1px solid #d5dbe3;
            border-radius: 5px;
            font-size: 13.5px;
            font-weight: 600;
            padding: 10px 20px;
            text-decoration: none;
            transition: background 0.15s;
            display: inline-block;
        }

        .cancel-btn:hover {
            background: #f4f6f8;
        }

        .warning-id-badge {
            display: inline-block;
            background: #f0f3f6;
            color: #7f8c8d;
            font-size: 12px;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 4px;
            margin-left: 10px;
            vertical-align: middle;
            letter-spacing: 0.03em;
        }

        /* CR-302: validation error box */
        .form-errors {
            background: #fdecea;
            border: 1px solid #e74c3c;
            color: #c0392b;
            border-radius: 8px;
            padding: 14px 18px;
            margin-bottom: 20px;
        }

        .form-errors ul {
            margin: 8px 0 0 18px;
        }
    </style>
</head>

<body>

    <nav class="admin-topbar">
        <div class="admin-brand">MediVista Admin</div>
        <div class="admin-menu">
            <a href="dashboard.php">Dashboard</a>
            <a href="articles.php">Articles</a>
            <a href="warnings.php" class="active">Warnings</a>
            <a href="doctors.php">Doctors</a>
            <a href="qa.php">Q&A</a>
            <a href="users.php">Users</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>

    <section class="admin-dashboard">

        <div class="admin-head">
            <h1>
                Edit Warning
                <span class="warning-id-badge">#<?php echo $row['id']; ?></span>
            </h1>
            <p>Update public health warning details.</p>
        </div>

        <div class="form-card">
            <?php show_warning_errors($errors); // CR-302 
            ?>
            <form method="POST">

                <div class="form-grid">

                    <!-- Basic Info -->
                    <div class="section-divider"><span>Basic Info</span></div>

                    <div class="form-group full">
                        <label>Warning Title</label>
                        <input type="text"
                            name="title"
                            value="<?php echo htmlspecialchars($row['title']); ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Category</label>
                        <select name="category" required>
                            <option value="Disease" <?php if ($row['category'] == "Disease")          echo "selected"; ?>>Disease</option>
                            <option value="Weather" <?php if ($row['category'] == "Weather")          echo "selected"; ?>>Weather</option>
                            <option value="Food Safety" <?php if ($row['category'] == "Food Safety")      echo "selected"; ?>>Food Safety</option>
                            <option value="Public Safety" <?php if ($row['category'] == "Public Safety")    echo "selected"; ?>>Public Safety</option>
                            <option value="Health Advisory" <?php if ($row['category'] == "Health Advisory")  echo "selected"; ?>>Health Advisory</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Severity</label>
                        <select name="severity" required>
                            <option value="Critical" <?php if ($row['severity'] == "Critical")      echo "selected"; ?>>Critical</option>
                            <option value="High" <?php if ($row['severity'] == "High")          echo "selected"; ?>>High</option>
                            <option value="Medium" <?php if ($row['severity'] == "Medium")        echo "selected"; ?>>Medium</option>
                            <option value="Low" <?php if ($row['severity'] == "Low")           echo "selected"; ?>>Low</option>
                            <option value="Informational" <?php if ($row['severity'] == "Informational") echo "selected"; ?>>Informational</option>
                        </select>
                        <div class="sev-hint">
                            <span class="sev-dot critical">Critical</span>
                            <span class="sev-dot high">High</span>
                            <span class="sev-dot medium">Medium</span>
                            <span class="sev-dot low">Low</span>
                            <span class="sev-dot info">Info</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Location</label>
                        <input type="text"
                            name="location"
                            value="<?php echo htmlspecialchars($row['location']); ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" required>
                            <option value="Active" <?php if ($row['status'] == "Active")   echo "selected"; ?>>Active</option>
                            <option value="Draft" <?php if ($row['status'] == "Draft")    echo "selected"; ?>>Draft</option>
                            <option value="Expired" <?php if ($row['status'] == "Expired")  echo "selected"; ?>>Expired</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Expiry Date</label>
                        <input type="date"
                            name="expires_at"
                            value="<?php echo htmlspecialchars($row['expires_at'] ?? ''); ?>">
                    </div>

                    <!-- Content -->
                    <div class="section-divider"><span>Content</span></div>

                    <div class="form-group full">
                        <label>Description</label>
                        <p class="field-hint">Explain what the warning is about and the current situation.</p>
                        <textarea name="description" required><?php echo htmlspecialchars($row['description']); ?></textarea>
                    </div>

                    <div class="form-group full">
                        <label>What You Should Do</label>
                        <p class="field-hint">List the recommended steps the public should take. Each action on a new line.</p>
                        <textarea name="what_to_do" rows="6"><?php echo htmlspecialchars($row['what_to_do'] ?? ''); ?></textarea>
                    </div>

                </div>

                <div class="form-actions">
                    <button type="submit" name="update" class="update-btn">Update Warning</button>
                    <a href="warnings.php" class="cancel-btn">Back</a>
                </div>

            </form>
        </div>

    </section>

</body>

</html>