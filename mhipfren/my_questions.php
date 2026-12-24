
<?php
session_start();
include 'db.php';

/* LOGIN CHECK */
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

/* GET USER QUESTIONS */
$stmt = $pdo->prepare("
    SELECT * FROM questions
    WHERE name = ?
    ORDER BY question_id DESC
");

$stmt->execute([$username]);
$questions = $stmt->fetchAll();

include 'includes/header.php';
include 'includes/navbar.php';
?>

<main>

<section class="qa-page">

<div class="qa-top">

<div>
<h1>My Questions</h1>
<p>All healthcare questions submitted by you.</p>
</div>

<div class="qa-buttons">

<a href="qa.php" class="my-btn">
    ← Back to Q&A
</a>

<a href="ask_question.php" class="ask-btn">
    + Ask a Question
</a>

</div>

</div>

<?php if (count($questions) > 0) { ?>

<?php foreach ($questions as $row) { ?>

<div class="question-card">

<h2><?php echo $row['question_title']; ?></h2>

<p class="asked-by">
    Submitted by <?php echo $row['name']; ?>
</p>

<div class="question-box">
    <?php echo $row['question_text']; ?>
</div>

<?php
$ans = $pdo->prepare("
    SELECT * FROM answers
    WHERE question_id = ?
    ORDER BY answer_id DESC
    LIMIT 1
");

$ans->execute([$row['question_id']]);
$answer = $ans->fetch();
?>

<?php if ($answer) { ?>

<!-- Answered Status -->
<p class="question-status answered">
    Status: Answered
</p>

<div class="answer-box">

<h3>Doctor Response</h3>

<p><?php echo $answer['answer_text']; ?></p>

<span>
    Answered by <?php echo $answer['answered_by']; ?>
</span>

</div>

<?php } else { ?>

<!-- Pending Status -->
<p class="question-status pending">
    Status: Pending
</p>

<div class="pending-box">
    Awaiting doctor response.
</div>

<?php } ?>

</div>

<?php } ?>

<?php } else { ?>

<div class="no-question">

<h2>No Questions Yet</h2>

<p>You have not submitted any healthcare questions.</p>

<a href="ask_question.php" class="ask-btn">
    + Ask Your First Question
</a>

</div>

<?php } ?>

</section>

</main>

<?php include 'includes/footer.php'; ?>
