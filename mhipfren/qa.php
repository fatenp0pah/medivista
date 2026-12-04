<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>
<?php include 'db.php'; ?>

<main>

<section class="qa-page">

<div class="qa-top">

<div>
<h1>Healthcare Q&A</h1>
<p class="page-desc">
Explore health questions and trusted healthcare answers.
</p>
</div>

<div class="qa-buttons">

<a href="my_questions.php" class="my-btn">
My Questions
</a>

<a href="ask_question.php" class="ask-btn">
+ Ask a Question
</a>

</div>

</div>

<div class="qa-list">

<?php
$stmt = $pdo->query("SELECT * FROM questions ORDER BY question_id DESC");

while($row = $stmt->fetch()){

$question_id = $row['question_id'];
?>

<div class="qa-card">

<h3><?php echo $row['question_title']; ?></h3>

<p class="asked-by">
Asked by <?php echo $row['name']; ?>
</p>

<div class="question-box">
<?php echo nl2br($row['question_text']); ?>
</div>

<?php
$ans = $pdo->prepare("SELECT * FROM answers WHERE question_id=? LIMIT 1");
$ans->execute([$question_id]);

if($answer = $ans->fetch()){
?>

<div class="answer-box">

<p class="answer-by">
Answered by <?php echo $answer['answered_by']; ?>
</p>

<p>
<?php echo nl2br($answer['answer_text']); ?>
</p>

</div>

<?php } else { ?>

<div class="pending-box">
Awaiting doctor response.
</div>

<?php } ?>

</div>

<?php } ?>

</div>

</section>

</main>

<?php include 'includes/footer.php'; ?>