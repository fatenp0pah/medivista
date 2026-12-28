<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>
<?php include 'db.php'; ?>

<?php
$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM articles WHERE article_id = ?");
$stmt->execute([$id]);

$row = $stmt->fetch();
?>

<main>

<section class="details-page">

    <h1><?php echo $row['title']; ?></h1>

    <span class="category">
        <?php echo $row['category']; ?>
    </span>

    <p class="meta">
        By <?php echo $row['author']; ?> |
        <?php echo $row['publish_date']; ?>
    </p>

    <div class="article-content">
        <?php echo nl2br($row['content']); ?>
    </div>

    <a href="articles.php" class="back-btn">← Back to Articles</a>

</section>

</main>

<?php include 'includes/footer.php'; ?>
