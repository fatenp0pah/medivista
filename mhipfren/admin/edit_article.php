<?php
session_start();
include '../db.php';

if(!isset($_SESSION['admin_id'])){
header("Location: login.php");
exit();
}

$id = $_GET['id'];

/* GET CURRENT DATA */
$stmt = $pdo->prepare("SELECT * FROM articles WHERE article_id=?");
$stmt->execute([$id]);
$row = $stmt->fetch();

/* UPDATE */
if(isset($_POST['update'])){

$title = $_POST['title'];
$category = $_POST['category'];
$content = $_POST['content'];

$update = $pdo->prepare("
UPDATE articles
SET title=?, category=?, content=?
WHERE article_id=?
");

$update->execute([$title,$category,$content,$id]);

header("Location: articles.php");
exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Article</title>
<link rel="stylesheet" href="../css/style.css">
</head>

<body class="admin-panel-body">

<section class="admin-dashboard">

<div class="admin-head">
<h1>Edit Article</h1>
<p>Update article information.</p>
</div>

<form method="POST" class="admin-form">

<input type="text"
name="title"
value="<?php echo $row['title']; ?>"
required>

<select name="category" required>

<option value="Health Tips"
<?php if($row['category']=="Health Tips") echo "selected"; ?>>
Health Tips
</option>

<option value="Virus Update"
<?php if($row['category']=="Virus Update") echo "selected"; ?>>
Virus Update
</option>

<option value="Infectious Disease"
<?php if($row['category']=="Infectious Disease") echo "selected"; ?>>
Infectious Disease
</option>

<option value="General Health"
<?php if($row['category']=="General Health") echo "selected"; ?>>
General Health
</option>

</select>

<textarea name="content" rows="10" required><?php echo $row['content']; ?></textarea>

<button type="submit" name="update">
Update Article
</button>

<a href="articles.php" class="cancel-btn">
Back
</a>

</form>

</section>

</body>
</html>