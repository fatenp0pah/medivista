<?php
session_start();
include '../db.php';

if(!isset($_SESSION['admin_id'])){
header("Location: login.php");
exit();
}

if(isset($_GET['id'])){

$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM doctors WHERE doctor_id=?");
$stmt->execute([$id]);

}

header("Location: doctors.php");
exit();
?>