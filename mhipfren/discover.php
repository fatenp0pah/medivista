<?php
include 'includes/header.php';
include 'includes/navbar.php';
include 'db.php';

/* COUNTS */
$articles = $pdo->query("SELECT COUNT(*) FROM articles")->fetchColumn();
$warnings = $pdo->query("SELECT COUNT(*) FROM health_warnings WHERE status='Active'")->fetchColumn();
$doctors  = $pdo->query("SELECT COUNT(*) FROM doctors")->fetchColumn();
$questions= $pdo->query("SELECT COUNT(*) FROM questions")->fetchColumn();
?>

<main>

<section class="discover-page">

<div class="discover-head">
    <h1>Discover MediVista</h1>
    <p>Your Healthcare Information Dashboard</p>
</div>

<!-- Stats -->
<div class="stats-grid">

<div class="stat-card">
<h3><?php echo $articles; ?></h3>
<p>Articles</p>
</div>

<div class="stat-card">
<h3><?php echo $warnings; ?></h3>
<p>Active Warnings</p>
</div>

<div class="stat-card">
<h3><?php echo $doctors; ?></h3>
<p>Doctors</p>
</div>

<div class="stat-card">
<h3><?php echo $questions; ?></h3>
<p>Q&A Posts</p>
</div>

</div>

<div class="chart-grid">

<div class="chart-box">
    <h2>System Overview</h2>
    <canvas id="pieChart"></canvas>
</div>

<div class="chart-box">
    <h2>Q&A Status</h2>
    <canvas id="barChart"></canvas>
</div>

</div>

<!-- Latest Articles -->
<h2 class="section-title">Latest Articles</h2>

<div class="mini-grid">

<?php
$stmt = $pdo->query("SELECT * FROM articles ORDER BY article_id DESC LIMIT 3");
while($row = $stmt->fetch()){
?>
<div class="mini-card">
<h3><?php echo $row['title']; ?></h3>
<p><?php echo substr($row['content'],0,90); ?>...</p>
<a href="articles.php">Read More</a>
</div>
<?php } ?>

</div>

</section>
</main>

<!-- CHART JS CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- GRAPH SCRIPT -->
<script>
window.onload = function () {

const pie = document.getElementById('pieChart');
const bar = document.getElementById('barChart');

new Chart(pie,{
type:'pie',
data:{
labels:['Articles','Warnings','Doctors','Q&A'],
datasets:[{
data:[<?php echo $articles; ?>, <?php echo $warnings; ?>, <?php echo $doctors; ?>, <?php echo $questions; ?>],
backgroundColor:['#0d6efd','#dc3545','#198754','#ffc107']
}]
},
options:{
responsive:true,
maintainAspectRatio:false
}
});

new Chart(bar,{
type:'bar',
data:{
labels:['Questions','Answered','Pending'],
datasets:[{
data:[6,3,3],
backgroundColor:['#0d6efd','#198754','#ffc107']
}]
},
options:{
responsive:true,
maintainAspectRatio:false,
plugins:{legend:{display:false}}
}
});

}
</script>

<?php include 'includes/footer.php'; ?>