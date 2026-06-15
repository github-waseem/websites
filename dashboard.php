<?php
session_start();

// Check if user is logged in
if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

include 'includes/db.php';

// Fetch user data
$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - School Website</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/dashboard-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-left">
                <div class="school-logo">
                    <i class="fas fa-school"></i>
                </div>
                <div class="school-info">
                    <h3 class="school-name">आपका स्कूल</h3>
                    <p class="tagline">शिक्षा का माध्यम</p>
                </div>
            </div>
            <div class="nav-right">
                <a href="index.php" class="nav-link">
                    <i class="fas fa-home"></i> Home
                </a>          
                <div class="user-menu">
                    <button class="user-btn" onclick="toggleUserMenu()">
                        <i class="fas fa-user-circle"></i>
                        <span><?= $_SESSION['user_name'] ?></span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="dropdown-menu" id="userMenu">
                        <a href="profile.php">
                            <i class="fas fa-user"></i> My Profile
                        </a>
                        <a href="settings.php">
                            <i class="fas fa-cog"></i> Settings
                        </a>
                        <hr>
                        <a href="logout.php" class="logout-link">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Dashboard Container -->
    <div class="dashboard-container">
        <div class="sidebar">
            <div class="sidebar-header">
                <h3>Dashboard</h3>
            </div>
            <ul class="sidebar-menu">
                <li class="active"><a href="#"><i class="fas fa-tachometer-alt"></i> Overview</a></li>
                <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
                <li><a href="#"><i class="fas fa-book"></i> Academics</a></li>
                <li><a href="#"><i class="fas fa-calendar"></i> Calendar</a></li>
                <li><a href="#"><i class="fas fa-bell"></i> Notifications</a></li>
                <li><a href="#"><i class="fas fa-envelope"></i> Messages</a></li>
            </ul>
        </div>

        <div class="main-content">
            <!-- Welcome Section -->
            <div class="welcome-section">
                <h1>स्वागत है, <?= htmlspecialchars($user['name']) ?>! 👋</h1>
                <p>आपके खाते में सभी जानकारी और सुविधाएं यहां उपलब्ध हैं।</p>
            </div>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #667eea, #764ba2);">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Courses</h3>
                        <p class="stat-number">5</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #f093fb, #f5576c);">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Assignments</h3>
                        <p class="stat-number">12</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Attendance</h3>
                        <p class="stat-number">92%</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #43e97b, #38f9d7);">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stat-content">
                        <h3>CGPA</h3>
                        <p class="stat-number">3.8</p>
                    </div>
                </div>
            </div>

            <!-- Info Cards -->
            <div class="info-section">
                <div class="info-card">
                    <h3><i class="fas fa-user"></i> User Information</h3>
                    <div class="info-content">
                        <p><strong>नाम / Name:</strong> <?= htmlspecialchars($user['name']) ?></p>
                        <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
                        <p><strong>User Type:</strong> <?= ucfirst($user['user_type']) ?></p>
                        <p><strong>Status:</strong> <span class="status-badge active"><?= ucfirst($user['status']) ?></span></p>
                        <p><strong>Member Since:</strong> <?= date('d M Y', strtotime($user['created_at'])) ?></p>
                    </div>
                </div>

                <div class="info-card">
                    <h3><i class="fas fa-bell"></i> Recent Notices</h3>
                    <div class="info-content">
                        <div class="notice-item">
                            <h4>Summer Vacation</h4>
                            <p>School will remain closed from 10 June to 25 June.</p>
                            <small>2 days ago</small>
                        </div>
                        <div class="notice-item">
                            <h4>Admission Open</h4>
                            <p>Admissions are open for Session 2026-27.</p>
                            <small>1 week ago</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleUserMenu() {
            const menu = document.getElementById('userMenu');
            menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
        }

        // Close menu when clicking outside
        document.addEventListener('click', (e) => {
            const userMenu = document.querySelector('.user-menu');
            if (!userMenu.contains(e.target)) {
                document.getElementById('userMenu').style.display = 'none';
            }
        });
    </script>
</body>
</html>
