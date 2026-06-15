<?php $page='home'; ?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<section>

<div id="homeSlider" class="carousel slide" data-bs-ride="carousel">

    <div class="carousel-indicators">
        <button type="button" data-bs-target="#homeSlider" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#homeSlider" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#homeSlider" data-bs-slide-to="2"></button>
    </div>

    <div class="carousel-inner">

        <div class="carousel-item active">
            <img src="assets/images/slider1.jpg"
                 class="d-block w-100"
                 style="height:500px;object-fit:cover;">

            <div class="carousel-caption">
                <h2>Empowering Girls, Building Leaders</h2>
                <p>Quality Education for Bright Future</p>
            </div>
        </div>

        <div class="carousel-item">
            <img src="assets/images/slider2.jpg"
                 class="d-block w-100"
                 style="height:500px;object-fit:cover;">

            <div class="carousel-caption">
                <h2>Admissions Open</h2>
                <p>Enroll Today</p>
            </div>
        </div>

        <div class="carousel-item">
            <img src="assets/images/slider3.jpg"
                 class="d-block w-100"
                 style="height:500px;object-fit:cover;">

            <div class="carousel-caption">
                <h2>Safe & Secure Campus</h2>
                <p>Modern Learning Environment</p>
            </div>
        </div>

    </div>

    <button class="carousel-control-prev"
            type="button"
            data-bs-target="#homeSlider"
            data-bs-slide="prev">

        <span class="carousel-control-prev-icon"></span>

    </button>

    <button class="carousel-control-next"
            type="button"
            data-bs-target="#homeSlider"
            data-bs-slide="next">

        <span class="carousel-control-next-icon"></span>

    </button>

</div>

</section>

<section class="container mt-5">

<div class="row g-4">

<div class="col-md-3">

<div class="feature-box">

<div class="feature-icon">
🎓
</div>

<h3>Quality Education</h3>

<p>
Providing high quality education with modern teaching methods.
</p>

</div>

</div>

<div class="col-md-3">

<div class="feature-box">

<div class="feature-icon">
👩‍🏫
</div>

<h3>Experienced Faculty</h3>

<p>
Highly qualified and dedicated teachers for bright future.
</p>

</div>

</div>

<div class="col-md-3">

<div class="feature-box">

<div class="feature-icon">
🏆
</div>

<h3>Holistic Development</h3>

<p>
Focus on academic, sports and personality development.
</p>

</div>

</div>

<div class="col-md-3">

<div class="feature-box">

<div class="feature-icon">
🛡️
</div>

<h3>Safe Campus</h3>

<p>
Safe and secure environment for all students.
</p>

</div>

</div>

</div>

</section>

<section class="container mt-5">

<div class="row">

<div class="col-md-6">

<h2 class="mb-4">About Our School</h2>

<p>
Urdu Girls High School is committed to providing excellent education
and developing confidence and skills among students.
</p>

<p>
We believe in nurturing future leaders through innovation,
discipline and academic excellence.
</p>

<a href="about.php" class="btn btn-success">
Read More
</a>

</div>

<div class="col-md-6">

<h2 class="mb-4">Latest Notices</h2>

<?php

include 'includes/db.php';

$query = "SELECT * FROM notices ORDER BY id DESC LIMIT 4";

$result = mysqli_query($conn, $query);

while($row = mysqli_fetch_assoc($result)){

?>

<div class="notice-card">

<h4>
<?php echo $row['title']; ?>
</h4>

<p>
<?php echo $row['description']; ?>
</p>

</div>

<?php } ?>

</div>

</div>

</section>

<?php include 'includes/footer.php'; ?>