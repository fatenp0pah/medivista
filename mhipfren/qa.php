
<?php
session_start();
include '../db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

/* =========================
   SEARCH AND STATUS FILTER
========================= */

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$status = isset($_GET['status']) ? $_GET['status'] : 'All';

$sql = "SELECT * FROM questions WHERE 1=1";
$params = [];

// Keyword search
if ($search !== '') {
    $sql .= " AND (
        question_title LIKE ?
        OR question_text LIKE ?
        OR name LIKE ?
    )";

    $keyword = "%$search%";

    $params[] = $keyword;
    $params[] = $keyword;
    $params[] = $keyword;
}

// Status filter
if ($status === 'Answered' || $status === 'Pending') {
    $sql .= " AND status = ?";
    $params[] = $status;
}

// Sort questions
$sql .= " ORDER BY question_id DESC";

// Execute query
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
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

<!-- SEARCH AND FILTER -->
<div class="qa-admin-controls">

<form method="GET" action="qa.php" class="qa-search-form">

<input
    type="text"
    name="search"
    placeholder="Search questions..."
    value="<?php echo htmlspecialchars($search); ?>"
>

<select name="status">
    <option value="All" <?php echo ($status === 'All') ? 'selected' : ''; ?>>
        All Status
    </option>

    <option value="Answered" <?php echo ($status === 'Answered') ? 'selected' : ''; ?>>
        Answered
    </option>

    <option value="Pending" <?php echo ($status === 'Pending') ? 'selected' : ''; ?>>
        Pending
    </option>
</select>

<button type="submit" class="btn-edit">
    Search / Filter
</button>

<a href="qa.php" class="btn-delete">
    Reset
</a>

</form>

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

<?php while ($row = $stmt->fetch()) { ?>

<tr>

<td><?php echo $row['question_id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td>
<?php echo substr($row['question_title'], 0, 70); ?>
<br><br>
<p><?php echo substr($row['question_text'], 0, 70); ?>...</p>
</td>

<td>
<span class="status <?php echo strtolower($row['status']); ?>">
    <?php echo $row['status']; ?>
</span>
</td>

<td><?php echo $row['created_at']; ?></td>

<td>

<?php if ($row['status'] == 'Answered') { ?>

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
