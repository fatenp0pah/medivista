<?php
session_start();
include '../db.php';

if(!isset($_SESSION['admin_id'])){
header("Location: login.php");
exit();
}

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM questions WHERE question_id=?");
$stmt->execute([$id]);
$row = $stmt->fetch();

if(!$row){
header("Location: qa.php");
exit();
}

if(isset($_POST['submit'])){

$answer = $_POST['answer'];

$insert = $pdo->prepare("INSERT INTO answers(question_id, answer_text, answered_by) VALUES(?,?,?)");
$insert->execute([$id,$answer,$_SESSION['admin_name']]);

$update = $pdo->prepare("UPDATE questions SET status='Answered' WHERE question_id=?");
$update->execute([$id]);

header("Location: qa.php");
exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Reply Question</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body class="admin-panel-body">

<section class="admin-dashboard">

<h1 class="admin-title">Reply Question</h1>
<p class="admin-subtitle">Provide answer for user question.</p>

<div class="admin-form-card">

<div class="question-box">
<h3><?php echo $row['question_title']; ?></h3>
<p><?php echo $row['question_text']; ?></p>
</div>

<form method="POST">

<textarea name="answer" rows="8" placeholder="Write your answer here..." required></textarea>

<button type="submit" name="submit" class="save-btn">Submit Reply</button>

<a href="qa.php" class="back-btn">Back</a>

</form>

</div>

</section>

</body>
</html>