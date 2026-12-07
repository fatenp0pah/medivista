<?php
session_start();
include '../db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// CR-303: check the id and tell the admin what happened
$id = $_GET['id'] ?? '';
$msg = 'notfound';

if (ctype_digit((string) $id)) {
    $stmt = $pdo->prepare("DELETE FROM health_warnings WHERE id=?");
    $stmt->execute([$id]);

    // rowCount() = 1 when a warning was really deleted
    if ($stmt->rowCount() > 0) {
        $msg = 'deleted';
    }
}

header("Location: warnings.php?msg=" . $msg);
exit();
