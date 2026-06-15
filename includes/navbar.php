
<div class="top-header">

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center">

<div class="logo-section d-flex align-items-center">

<img src="assets/images/logo.png" class="school-logo">

<div class="ms-3">

<h2 class="school-name">
URDU GIRLS HIGH SCHOOL
</h2>

<p class="tagline">
Excellence In Education
</p>

</div>

</div>


<div class="header-contact">

<span>
<i class="bi bi-telephone-fill"></i>
8750612062
</span>

<span>
<i class="bi bi-envelope-fill"></i>
urdugirls1975@gmail.com
</span>

</div>

<div class="date-time">
    <div class="clock-date" id="clockDate">
        📅 14 Jun 2026
    </div>

    <div class="clock-divider"></div>

    <div class="clock-time" id="clockTime">
        🕒 02:41:35 AM
    </div>
</div>

</div>

</div>

</div>

<nav class="icon-navbar">

<div class="icon-menu">

    <a href="index.php" class="menu-item">
        <div class="menu-icon home-icon">
            <i class="bi bi-house-fill"></i>
        </div>
        <span>Home</span>
    </a>

    <div class="menu-item dropdown">
        <div class="menu-icon about-icon">
            <i class="bi bi-person-fill"></i>
        </div>
        <span class="menu-title">
			About Us
			<i class="bi bi-caret-down-fill menu-arrow"></i>
		</span>

        <ul class="dropdown-menu">
			<li><a class="dropdown-item" href="about.php"><i class="bi bi-building"></i> About School</a></li>
			<li><a class="dropdown-item" href="principal-message.php"><i class="bi bi-person-workspace"></i> Principal Message</a></li>
			<li><a class="dropdown-item" href="vision-mission.php"><i class="bi bi-bullseye"></i> Vision & Mission</a></li>
			<li><a class="dropdown-item" href="infrastructure.php"><i class="bi bi-bank"></i> Infrastructure</a></li>
		</ul>
    </div>

   <div class="menu-item dropdown">
    <div class="menu-icon academics-icon">
        <i class="bi bi-book-fill"></i>
    </div>

<span class="menu-title">
    Academics
    <i class="bi bi-caret-down-fill menu-arrow"></i>
</span>

<ul class="dropdown-menu">
    <li><a class="dropdown-item" href="notice-board.php"><i class="bi bi-chat-square-text"></i> Notice Board</a></li>

	<li><a class="dropdown-item" href="holiday-list.php"><i class="bi bi-airplane"></i> Holiday List</a></li>

	<li><a class="dropdown-item" href="academic-calendar.php"><i class="bi bi-calendar-event"></i> Academic Calendar</a></li>

	<li><a class="dropdown-item" href="school-timings.php"><i class="bi bi-clock-history"></i> School Timings</a></li>

	<li><a class="dropdown-item" href="school-uniform.php"><i class="bi bi-person-badge"></i> School Uniform</a></li>

	<li><a class="dropdown-item" href="downloads.php"><i class="bi bi-download"></i> Downloads</a></li>

	<li><a class="dropdown-item" href="study-material.php"><i class="bi bi-journal-bookmark"></i> Study Material</a></li>
</ul>

</div>


    <div class="menu-item dropdown">
        <div class="menu-icon admission-icon">
            <i class="bi bi-pencil-square"></i>
        </div>
        <span class="menu-title">
    Admissions
    <i class="bi bi-caret-down-fill menu-arrow"></i>
</span>

        <ul class="dropdown-menu">
			<li><a class="dropdown-item" href="admission-process.php"><i class="bi bi-diagram-3"></i> Admission Process</a></li>
			<li><a class="dropdown-item" href="admission-form.php"><i class="bi bi-file-earmark-text"></i> Admission Form</a></li>
			<li><a class="dropdown-item" href="fee-structure.php"><i class="bi bi-cash-stack"></i> Fee Structure</a></li>
		</ul>
    </div>

    <div class="menu-item dropdown">
        <div class="menu-icon faculty-icon">
            <i class="bi bi-mortarboard-fill"></i>
        </div>
        <span class="menu-title">
    Faculty
    <i class="bi bi-caret-down-fill menu-arrow"></i>
</span>

        <ul class="dropdown-menu">
			<li><a class="dropdown-item" href="faculty.php"><i class="bi bi-mortarboard"></i> Teaching Staff</a></li>
			<li><a class="dropdown-item" href="administration.php"><i class="bi bi-building-gear"></i> Administration</a></li>
		</ul>
    </div>

    <div class="menu-item dropdown">
        <div class="menu-icon gallery-icon">
            <i class="bi bi-image-fill"></i>
        </div>
        <span class="menu-title">
    Gallery
    <i class="bi bi-caret-down-fill menu-arrow"></i>
</span>

        <ul class="dropdown-menu">

			<li><a class="dropdown-item" href="photo-gallery.php"><i class="bi bi-image"></i> Photo Gallery</a></li>

			<li><a class="dropdown-item" href="video-gallery.php"><i class="bi bi-camera-video"></i> Video Gallery</a></li>

			<li><a class="dropdown-item" href="events-gallery.php"><i class="bi bi-calendar-event"></i> Events Gallery</a></li>

		</ul>
    </div>

    <div class="menu-item dropdown">
        <div class="menu-icon notice-icon">
            <i class="bi bi-megaphone-fill"></i>
        </div>
        <span class="menu-title">
    Notices
    <i class="bi bi-caret-down-fill menu-arrow"></i>
</span>

        <ul class="dropdown-menu">

			<li><a class="dropdown-item" href="notices.php"><i class="bi bi-megaphone"></i> Latest Notices</a></li>

			<li><a class="dropdown-item" href="circulars.php"><i class="bi bi-file-earmark"></i> Circulars</a></li>

		</ul>
    </div>

    <a href="contact.php" class="menu-item">
        <div class="menu-icon contact-icon">
            <i class="bi bi-envelope-fill"></i>
        </div>
        <span>Contact</span>
    </a>

    <?php 
    if(!session_id()) session_start();
    if(isset($_SESSION['user_id'])): ?>
        <div class="menu-item dropdown">
            <div class="menu-icon user-icon">
                <i class="bi bi-person-circle"></i>
            </div>
            <span class="menu-title">
                <?= substr($_SESSION['user_name'], 0, 12) ?>
                <i class="bi bi-caret-down-fill menu-arrow"></i>
            </span>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                <li><a class="dropdown-item" href="profile.php"><i class="bi bi-person-fill"></i> My Profile</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
            </ul>
        </div>
    <?php else: ?>
        <a href="login.php" class="menu-item login-menu-item">
            <div class="menu-icon login-icon">
                <i class="bi bi-box-arrow-in-right"></i>
            </div>
            <span>Login</span>
        </a>
    <?php endif; ?>

</div>

</nav>

