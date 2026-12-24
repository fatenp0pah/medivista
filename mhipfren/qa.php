<?php
session_start();
include 'db.php';
include 'includes/header.php';
include 'includes/navbar.php';
?>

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

<!-- Success Notification -->
<?php if (isset($_SESSION['success_message'])) { ?>

<div class="success-message">
    <?php
    echo htmlspecialchars($_SESSION['success_message']);
    unset($_SESSION['success_message']);
    ?>
</div>

<?php } ?>

<div class="qa-list">

<?php
// Pagination settings
$limit = 5;

// Get current page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

if ($page < 1) {
    $page = 1;
}

// Count total questions
$countStmt = $pdo->query("SELECT COUNT(*) FROM questions");
$totalQuestions = $countStmt->fetchColumn();

// Calculate total pages
$totalPages = ceil($totalQuestions / $limit);

// Prevent invalid page number
if ($totalPages > 0 && $page > $totalPages) {
    $page = $totalPages;
}

// Calculate offset
$offset = ($page - 1) * $limit;

// Retrieve questions
$stmt = $pdo->prepare("
    SELECT * FROM questions
    ORDER BY question_id DESC
    LIMIT :limit OFFSET :offset
");

$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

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

<!-- Pagination Buttons -->
<?php if ($totalPages > 1) { ?>

<div class="pagination">

    <?php if ($page > 1) { ?>
        <a href="qa.php?page=<?php echo $page - 1; ?>">
            Previous
        </a>
    <?php } ?>

    <?php for ($i = 1; $i <= $totalPages; $i++) { ?>

        <a href="qa.php?page=<?php echo $i; ?>"
           class="<?php echo ($i == $page) ? 'active' : ''; ?>">
            <?php echo $i; ?>
        </a>

    <?php } ?>

    <?php if ($page < $totalPages) { ?>
        <a href="qa.php?page=<?php echo $page + 1; ?>">
            Next
        </a>
    <?php } ?>

</div>

<?php } ?>

</section>

</main>

<?php include 'includes/footer.php'; ?>
