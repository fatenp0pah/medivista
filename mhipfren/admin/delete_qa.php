<?php
session_start();
include '../db.php';

if(!isset($_SESSION['admin_id'])){
header("Location: login.php");
exit();
}

if(isset($_GET['id'])){

$id = $_GET['id'];

/* delete answer first */
$stmt1 = $pdo->prepare("
DELETE FROM answers
WHERE question_id=?
");
$stmt1->execute([$id]);

/* delete question */
$stmt2 = $pdo->prepare("
DELETE FROM questions
WHERE question_id=?
");
$stmt2->execute([$id]);

}

header("Location: qa.php");
exit();
?>