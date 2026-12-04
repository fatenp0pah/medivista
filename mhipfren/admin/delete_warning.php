<?php
session_start();
include '../db.php';

if(!isset($_SESSION['admin_id'])){
header("Location: login.php");
exit();
}

if(isset($_GET['id'])){

$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM health_warnings WHERE id=?");
$stmt->execute([$id]);

}

header("Location: warnings.php");
exit();
?>