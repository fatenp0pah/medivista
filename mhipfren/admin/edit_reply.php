<?php
session_start();
include '../db.php';

if(!isset($_SESSION['admin_id'])){
header("Location: login.php");
exit();
}

$id = $_GET['id'];

$stmt = $pdo->prepare("
SELECT q.question_title, q.question_text, a.answer_text
FROM questions q
JOIN answers a ON q.question_id = a.question_id
WHERE q.question_id=?
");
$stmt->execute([$id]);
$row = $stmt->fetch();

if(!$row){
header("Location: qa.php");
exit();
}

if(isset($_POST['update'])){

$answer = $_POST['answer'];

$update = $pdo->prepare("
UPDATE answers
SET answer_text=?
WHERE question_id=?
");

$update->execute([$answer,$id]);

header("Location: qa.php");
exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Reply</title>
<link rel="stylesheet" href="../css/style.css">
</head>

<body class="admin-panel-body">

<section class="admin-dashboard">

<h1 class="admin-title">Edit Reply</h1>
<p class="admin-subtitle">Update existing answer.</p>

<div class="admin-form-card">

<div class="question-box">
<h3><?php echo $row['question_title']; ?></h3>
<p><?php echo $row['question_text']; ?></p>
</div>

<form method="POST">

<textarea name="answer" rows="8" required><?php echo $row['answer_text']; ?></textarea>

<button type="submit" name="update" class="save-btn">
Update Reply
</button>

<a href="qa.php" class="back-btn">
Back
</a>

</form>

</div>

</section>

</body>
</html>