<?php
session_start();

// Check if user is logged in
if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

include 'includes/db.php';

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Handle profile update
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    
    if(empty($name)) {
        $error = "Name is required";
    } else {
        $query = "UPDATE users SET name = '$name', phone = '$phone' WHERE id = $user_id";
        if(mysqli_query($conn, $query)) {
            $_SESSION['user_name'] = $name;
            $success = "Profile updated successfully!";
        } else {
            $error = "Update failed: " . mysqli_error($conn);
        }
    }
}

// Fetch user data
$query = "SELECT * FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - School Website</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/profile-style.css">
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
                <a href="dashboard.php" class="nav-link">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
                <a href="logout.php" class="nav-link logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="profile-container">
        <div class="profile-header">
            <div class="profile-avatar">
                <i class="fas fa-user-circle"></i>
            </div>
            <div class="profile-header-info">
                <h1><?= htmlspecialchars($user['name']) ?></h1>
                <p><?= htmlspecialchars($user['email']) ?></p>
            </div>
        </div>

        <?php if($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?= $error ?>
            </div>
        <?php endif; ?>

        <?php if($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?= $success ?>
            </div>
        <?php endif; ?>

        <div class="profile-content">
            <div class="profile-card">
                <h2><i class="fas fa-user"></i> Personal Information</h2>
                <form method="POST" action="">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled>
                        <small>Email cannot be changed</small>
                    </div>

                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="tel" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" placeholder="Enter phone number">
                    </div>

                    <div class="form-group">
                        <label>User Type</label>
                        <input type="text" value="<?= ucfirst($user['user_type']) ?>" disabled>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </form>
            </div>

            <div class="profile-card">
                <h2><i class="fas fa-shield-alt"></i> Account Security</h2>
                <div class="security-info">
                    <div class="info-item">
                        <label>Account Status</label>
                        <span class="status-badge active"><?= ucfirst($user['status']) ?></span>
                    </div>
                    <div class="info-item">
                        <label>Member Since</label>
                        <span><?= date('d M Y', strtotime($user['created_at'])) ?></span>
                    </div>
                    <div class="info-item">
                        <label>Last Updated</label>
                        <span><?= date('d M Y H:i A', strtotime($user['updated_at'])) ?></span>
                    </div>
                </div>
                <button type="button" class="btn btn-secondary">
                    <i class="fas fa-key"></i> Change Password
                </button>
            </div>
        </div>
    </div>

    <script>
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.3s ease';
                setTimeout(() => {
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 300);
                }, 4000);
            });
        }, 0);
    </script>
</body>
</html>
