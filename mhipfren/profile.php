<?php
session_start();
include 'includes/header.php';
include 'includes/navbar.php';
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* =========================
   SAVE UPDATE
========================= */
if(isset($_POST['save_profile'])){

$phone = $_POST['phone'];
$gender = $_POST['gender'];
$date_of_birth = $_POST['date_of_birth'];
$address = $_POST['address'];

$stmt = $pdo->prepare("
UPDATE users
SET phone=?, gender=?, date_of_birth=?, address=?
WHERE user_id=?
");

$stmt->execute([
$phone,
$gender,
$date_of_birth,
$address,
$user_id
]);

header("Location: profile.php");
exit();
}

/* GET USER */
$stmt = $pdo->prepare("SELECT * FROM users WHERE user_id=?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

/* EDIT MODE */
$edit = isset($_GET['edit']);
?>

<main>

<section class="profile-page">

<div class="profile-card">

<h1>My Profile</h1>

<form method="POST" class="profile-form">

<!-- FULL NAME -->
<div class="profile-row">
<span>Full Name</span>
<p><?php echo $user['full_name']; ?></p>
</div>

<!-- EMAIL -->
<div class="profile-row">
<span>Email</span>
<p><?php echo $user['email']; ?></p>
</div>

<!-- PHONE -->
<div class="profile-row">
<span>Phone</span>

<?php if($edit){ ?>
<input type="text" name="phone"
value="<?php echo $user['phone']; ?>">
<?php } else { ?>
<p><?php echo $user['phone'] ?: '-'; ?></p>
<?php } ?>

</div>

<!-- GENDER -->
<div class="profile-row">
<span>Gender</span>

<?php if($edit){ ?>

<select name="gender">
<option value="">Select Gender</option>

<option value="Male"
<?php if($user['gender']=="Male") echo "selected"; ?>>
Male
</option>

<option value="Female"
<?php if($user['gender']=="Female") echo "selected"; ?>>
Female
</option>
</select>

<?php } else { ?>

<p><?php echo $user['gender'] ?: '-'; ?></p>

<?php } ?>

</div>

<!-- DOB -->
<div class="profile-row">
<span>Date of Birth</span>

<?php if($edit){ ?>

<input type="date"
name="date_of_birth"
value="<?php echo $user['date_of_birth']; ?>">

<?php } else { ?>

<p><?php echo $user['date_of_birth'] ?: '-'; ?></p>

<?php } ?>

</div>

<!-- ADDRESS -->
<div class="profile-row">
<span>Address</span>

<?php if($edit){ ?>

<textarea name="address"><?php echo $user['address']; ?></textarea>

<?php } else { ?>

<p><?php echo $user['address'] ?: '-'; ?></p>

<?php } ?>

</div>

<!-- BUTTON -->

<?php if($edit){ ?>

<button type="submit" name="save_profile" class="save-btn">
Update Profile
</button>

<?php } else { ?>

<a href="profile.php?edit=1" class="save-btn">
Edit Profile
</a>

<?php } ?>

<a href="logout.php" class="logout-btn">
Logout
</a>

</form>

</div>

</section>

</main>

<?php include 'includes/footer.php'; ?>
