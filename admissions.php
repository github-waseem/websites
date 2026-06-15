<?php $page='admissions'; ?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container mt-5">

<h1>Admissions Open</h1>

<form class="mt-4">

<div class="row">

<div class="col-md-6 mb-3">
<label>Student Name</label>
<input type="text" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Father Name</label>
<input type="text" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Class</label>
<input type="text" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Phone Number</label>
<input type="text" class="form-control">
</div>

</div>

<button class="btn btn-primary">
Submit Admission Form
</button>

</form>

</div>

<?php include 'includes/footer.php'; ?>