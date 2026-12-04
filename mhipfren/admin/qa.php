<?php
session_start();
include '../db.php';

if(!isset($_SESSION['admin_id'])){
header("Location: login.php");
exit();
}

/* GET ALL QUESTIONS */
$stmt = $pdo->query("
SELECT * FROM questions
ORDER BY question_id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Q&A</title>
<link rel="stylesheet" href="../css/style.css">
</head>

<body class="admin-panel-body">

<!-- TOPBAR -->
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
<h1>Manage Q&A</h1>
<p>Respond, manage and monitor user questions.</p>
</div>

<div class="admin-table-wrap">

<table class="admin-table">

<tr>
<th>ID</th>
<th>User</th>
<th>Question</th>
<th>Status</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php while($row = $stmt->fetch()){ ?>

<tr>

<td><?php echo $row['question_id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td>
<?php echo substr($row['question_title'],0,70); ?>
<br></br>
<p><?php echo substr($row['question_text'],0,70); ?>...</p>
</td>

<td>
<span class="status <?php echo strtolower($row['status']); ?>">
<?php echo $row['status']; ?>
</span>
</td>

<td><?php echo $row['created_at']; ?></td>

<td>

<?php if($row['status'] == 'Answered'){ ?>

<a href="edit_reply.php?id=<?php echo $row['question_id']; ?>" class="btn-edit">Edit</a>

<?php } else { ?>

<a href="reply.php?id=<?php echo $row['question_id']; ?>" class="btn-edit">Reply</a>

<?php } ?>

<a href="delete_qa.php?id=<?php echo $row['question_id']; ?>" 
class="btn-delete"
onclick="return confirm('Delete this question?')">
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