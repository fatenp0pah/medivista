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
    <link rel="stylesheet" href="../css/warning-admin.css"><!-- CR-304: shared style -->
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
            <?php show_warning_errors($errors); // CR-302 ?>
            <?php
            // CR-304: the form is shared with add_warning.php
            $form_mode   = 'edit';
            $form_values = $row;
            include 'warning_form.php';
            ?>
        </div>

    </section>

</body>

</html>
