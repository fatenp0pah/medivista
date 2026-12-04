<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>
<?php include 'db.php'; ?>

<main>

<section class="articles-page">

    <h1>Disease Articles</h1>
    <p>Latest infectious disease news and healthcare information.</p>

    <div class="article-grid">

        <?php
        $stmt = $pdo->query("SELECT * FROM articles ORDER BY article_id DESC");

        while($row = $stmt->fetch()){
        ?>

        <div class="article-card">

            <h2><?php echo $row['title']; ?></h2>

            <span class="category">
                <?php echo $row['category']; ?>
            </span>

            <p>
                <?php echo substr($row['content'],0,150); ?>...
            </p>

            <a href="article_details.php?id=<?php echo $row['article_id']; ?>" class="read-btn">
                Read More
            </a>

        </div>

        <?php } ?>

    </div>

</section>

</main>

<?php include 'includes/footer.php'; ?>