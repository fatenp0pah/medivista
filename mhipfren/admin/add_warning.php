<?php
session_start();
include '../db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require 'warning_validation.php';   // CR-302

$errors = [];
$old    = [];   // keeps what the admin typed if the form has errors

if (isset($_POST['submit'])) {
    // CR-302: validate on the server before saving
    [$errors, $data] = validate_warning($_POST);
    $old = $data;

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            INSERT INTO health_warnings
            (title, category, severity, location, description, what_to_do, status, expires_at)
            VALUES (?,?,?,?,?,?,?,?)
        ");

        $stmt->execute([
            $data['title'],
            $data['category'],
            $data['severity'],
            $data['location'],
            $data['description'],
            $data['what_to_do'],
            $data['status'],
            $data['expires_at']   // NULL when left empty
        ]);

        header("Location: warnings.php?msg=added");   // CR-303 success message
        exit();
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Add Warning</title>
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
            <h1>Add Warning</h1>
            <p>Create a new public health warning alert.</p>
        </div>

        <div class="form-card">
            <?php show_warning_errors($errors); // CR-302 ?>
            <?php
            // CR-304: the form is shared with edit_warning.php
            $form_mode   = 'add';
            $form_values = $old;
            include 'warning_form.php';
            ?>
        </div>

    </section>

</body>

</html>
