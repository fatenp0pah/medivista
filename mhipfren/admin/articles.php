<?php
session_start();
include '../db.php';

if(!isset($_SESSION['admin_id'])){
header("Location: login.php");
exit();
}

$stmt = $pdo->query("SELECT * FROM articles ORDER BY article_id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Articles</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body class="admin-panel-body">

<!-- NAV -->
<nav class="admin-topbar">

<div class="admin-brand">MediVista Admin</div>

<div class="admin-menu">
<a href="dashboard.php">Dashboard</a>
<a href="articles.php">Articles</a>
<a href="warnings.php">Warnings</a>
<a href="doctors.php">Doctors</a>
<a href="qa.php">Q&A</a>
<a href="users.php">Users</a>
<a href="logout.php">Logout</a>
</div>

</nav>

<section class="admin-dashboard">

<div class="admin-head">
<h1>Manage Articles</h1>
<p>Create, edit and remove health articles.</p>
</div>

<a href="add_article.php" class="admin-add-btn">
+ Add New Article
</a>

<div class="admin-table-wrap">

<table class="admin-table">

<tr>
<th>ID</th>
<th>Title</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php while($row = $stmt->fetch()){ ?>

<tr>
<td><?php echo $row['article_id']; ?></td>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['created_at'] ?? '-'; ?></td>

<td>

<a href="edit_article.php?id=<?php echo $row['article_id']; ?>" class="edit-btn">
Edit
</a>

<a href="delete_article.php?id=<?php echo $row['article_id']; ?>"
class="delete-btn"
onclick="return confirm('Delete this article?')">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</section>

</body>
</html>