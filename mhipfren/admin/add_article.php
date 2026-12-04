<?php
session_start();
include '../db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['submit'])) {

    $title = $_POST['title'];
    $category = $_POST['category'];
    $content = $_POST['content'];

    $stmt = $pdo->prepare("INSERT INTO articles(title,category,content) VALUES(?,?,?)");
    $stmt->execute([$title, $category, $content]);

    header("Location: articles.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Add Article</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="admin-panel-body">

    <section class="admin-dashboard">

        <div class="admin-head">
            <h1>Add New Article</h1>
            <p>Create new health article for users.</p>
        </div>

        <div class="article-create-layout">

            <div class="article-left">

                <form method="POST" class="admin-form">

                    <select name="category" required>
                        <option value="">Select Category</option>
                        <option value="Disease">Disease</option>
                        <option value="Health Tips">Health Tips</option>
                        <option value="Nutrition">Nutrition</option>
                        <option value="Mental Health">Mental Health</option>
                        <option value="Emergency">Emergency</option>
                    </select>

                    <input type="text" name="title" placeholder="Article Title" required>

                    <textarea name="content" rows="10" placeholder="Article Content" required></textarea>

                    <button type="submit" name="submit">Save Article</button>

                    <a href="articles.php" class="cancel-btn">Back</a>

                </form>

            </div>

        </div>

    </section>
</body>

</html>