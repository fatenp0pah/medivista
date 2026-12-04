<?php
session_start();
include '../db.php';

if(!isset($_SESSION['admin_id'])){
header("Location: login.php");
exit();
}

$users     = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$articles  = $pdo->query("SELECT COUNT(*) FROM articles")->fetchColumn();
$warnings  = $pdo->query("SELECT COUNT(*) FROM health_warnings")->fetchColumn();
$questions = $pdo->query("SELECT COUNT(*) FROM questions")->fetchColumn();
$doctors   = $pdo->query("SELECT COUNT(*) FROM doctors")->fetchColumn();
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="../css/style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="admin-panel-body">

<!-- NAVBAR -->
<nav class="admin-topbar">

<div class="admin-brand">
MediVista Admin
</div>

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
<h1>Dashboard</h1>
<p>Welcome back, <?php echo $_SESSION['admin_name']; ?></p>
</div>

<!-- STATS -->
<div class="admin-stats-grid">

<div class="admin-stat-card">
<h2><?php echo $users; ?></h2>
<p>Total Users</p>
</div>

<div class="admin-stat-card">
<h2><?php echo $articles; ?></h2>
<p>Articles</p>
</div>

<div class="admin-stat-card">
<h2><?php echo $warnings; ?></h2>
<p>Warnings</p>
</div>

<div class="admin-stat-card">
<h2><?php echo $questions; ?></h2>
<p>Questions</p>
</div>

<div class="admin-stat-card">
<h2><?php echo $doctors; ?></h2>
<p>Doctors</p>
</div>

</div>

<!-- QUICK ACCESS -->
<h2 class="admin-mini-title">Quick Access</h2>

<div class="admin-quick-grid">

<a href="articles.php" class="quick-admin-card">Manage Articles</a>

<a href="warnings.php" class="quick-admin-card">Manage Warnings</a>

<a href="doctors.php" class="quick-admin-card">Manage  Doctors</a>

<a href="qa.php" class="quick-admin-card">Manage Q&A</a>

<a href="users.php" class="quick-admin-card">Manage Users</a>

</div>

<!-- CHART -->
<div class="admin-chart-grid">

<div class="admin-chart-card">
<h3>System Overview</h3>
<canvas id="pieChart"></canvas>
</div>

<div class="admin-chart-card">
<h3>Q&A Activity</h3>
<canvas id="barChart"></canvas>
</div>

</div>

</section>


<script>
new Chart(document.getElementById('pieChart'), {
type: 'doughnut',
data: {
labels: ['Users','Articles','Warnings','Questions','Doctors'],
datasets: [{
data: [<?php echo $users; ?>,<?php echo $articles; ?>,<?php echo $warnings; ?>,<?php echo $questions; ?>,<?php echo $doctors; ?>]
}]
},
options:{
responsive:true,
maintainAspectRatio:false
}
});

new Chart(document.getElementById('barChart'), {
type: 'bar',
data: {
labels: ['Users','Questions','Warnings'],
datasets: [{
data: [<?php echo $users; ?>,<?php echo $questions; ?>,<?php echo $warnings; ?>]
}]
},
options:{
responsive:true,
maintainAspectRatio:false,
plugins:{legend:{display:false}}
}
});
</script>

</body>
</html>