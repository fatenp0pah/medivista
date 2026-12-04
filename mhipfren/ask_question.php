<?php
session_start();
include 'includes/header.php';
include 'includes/navbar.php';
include 'db.php';

/* =========================
   LOGIN CHECK
========================= */
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

/* =========================
   SUBMIT QUESTION
========================= */
if(isset($_POST['submit_question'])){

    $name     = $_SESSION['username'];
    $title    = $_POST['question_title'];
    $question = $_POST['question_text'];

    $stmt = $pdo->prepare("
        INSERT INTO questions(name, question_title, question_text)
        VALUES (?,?,?)
    ");

    $stmt->execute([$name,$title,$question]);

    header("Location: qa.php");
    exit();
}
?>

<main>

<section class="ask-page">

<div class="ask-box">

<h1>Ask a Health Question</h1>

<p class="page-desc">
Welcome, <?php echo $_SESSION['username']; ?> 👋 <br>
Submit your question and receive trusted healthcare guidance.
</p>

<form method="POST">

<input
type="text"
name="question_title"
placeholder="Question Title"
required
>

<textarea
name="question_text"
placeholder="Type your question here..."
required
></textarea>

<button type="submit" name="submit_question">
Submit Question
</button>

</form>

</div>

</section>

</main>

<?php include 'includes/footer.php'; ?>