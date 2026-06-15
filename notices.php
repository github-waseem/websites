<?php $page='notices'; ?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>
<?php include 'includes/db.php'; ?>

<div class="container mt-5">

<h1 class="mb-4">Latest Notices</h1>

<?php

$query = "SELECT * FROM notices ORDER BY id DESC";
$result = mysqli_query($conn, $query);

while($row = mysqli_fetch_assoc($result)){
?>

<div class="card shadow mb-3">
<div class="card-body">
<h4><?php echo $row['title']; ?></h4>
<p><?php echo $row['description']; ?></p>
</div>
</div>

<?php } ?>

</div>

<?php include 'includes/footer.php'; ?>