<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'includes/db.php';

$error = '';
$success = '';

// Handle Registration
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['reg_email']);
    $password = $_POST['reg_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    if(empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = "सभी फ़ील्ड भरें / All fields are required";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format";
    } elseif($password !== $confirm_password) {
        $error = "पासवर्ड मेल नहीं खा रहे / Passwords don't match";
    } elseif(strlen($password) < 6) {
        $error = "पासवर्ड कम से कम 6 characters होना चाहिए / Password must be at least 6 characters";
    } else {
        // Check if email already exists
        $check_email = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
        if(mysqli_num_rows($check_email) > 0) {
            $error = "यह email पहले से registered है / Email already registered";
        } else {
            // Insert user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $query = "INSERT INTO users(name, email, password, created_at) VALUES('$name', '$email', '$hashed_password', NOW())";
            
            if(mysqli_query($conn, $query)) {
                $success = "✓ पंजीकरण सफल! / Registration successful! आप अब login कर सकते हैं";
                // Clear form
                $name = $email = '';
            } else {
                $error = "Registration failed: " . mysqli_error($conn);
            }
        }
    }
}

// Handle Login
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['login_email']);
    $password = $_POST['login_password'];
    
    if(empty($email) || empty($password)) {
        $error = "Email और password दोनों आवश्यक हैं / Email and password are required";
    } else {
        $query = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($conn, $query);
        
        if(mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);
            if(password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                
                header('Location: dashboard.php');
                exit();
            } else {
                $error = "गलत पासवर्ड / Invalid password";
            }
        } else {
            $error = "यह email registered नहीं है / Email not registered";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Registration - School Website</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/login-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="login-container">
        <div class="login-wrapper">
            <!-- Header -->
            <div class="login-header">
                <div class="school-logo-login">
                    <i class="fas fa-school"></i>
                </div>
                <h1>आपका स्कूल वेबसाइट</h1>
                <p>Login & Registration Portal</p>
            </div>

            <!-- Alert Messages -->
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

            <!-- Toggle Buttons -->
            <div class="form-toggle">
                <button class="toggle-btn active" id="login-toggle">
                    <i class="fas fa-sign-in-alt"></i> Login करें
                </button>
                <button class="toggle-btn" id="register-toggle">
                    <i class="fas fa-user-plus"></i> Register करें
                </button>
            </div>

            <!-- Login Form -->
            <form id="login-form" class="form-container active" method="POST" action="">
                <div class="form-group">
                    <label for="login_email">
                        <i class="fas fa-envelope"></i> Email Address
                    </label>
                    <input 
                        type="email" 
                        id="login_email" 
                        name="login_email" 
                        placeholder="अपना email दर्ज करें" 
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="login_password">
                        <i class="fas fa-lock"></i> Password
                    </label>
                    <div class="password-wrapper">
                        <input 
                            type="password" 
                            id="login_password" 
                            name="login_password" 
                            placeholder="अपना password दर्ज करें" 
                            required
                        >
                        <button type="button" class="toggle-password" onclick="togglePassword('login_password')">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="form-group-checkbox">
                    <label>
                        <input type="checkbox" name="remember"> मुझे याद रखें / Remember me
                    </label>
                    <a href="#" class="forgot-password">पासवर्ड भूल गए? / Forgot Password?</a>
                </div>

                <button type="submit" name="login" class="btn btn-login">
                    <i class="fas fa-sign-in-alt"></i> LOGIN करें
                </button>

                <p class="form-footer">
                    अभी पंजीकृत नहीं हैं? <a href="#" onclick="switchForm('register')">यहाँ साइन अप करें</a>
                </p>
            </form>

            <!-- Registration Form -->
            <form id="register-form" class="form-container" method="POST" action="">
                <div class="form-group">
                    <label for="name">
                        <i class="fas fa-user"></i> Full Name
                    </label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        placeholder="अपना पूरा नाम दर्ज करें" 
                        value="<?= isset($name) ? $name : '' ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="reg_email">
                        <i class="fas fa-envelope"></i> Email Address
                    </label>
                    <input 
                        type="email" 
                        id="reg_email" 
                        name="reg_email" 
                        placeholder="अपना email दर्ज करें" 
                        value="<?= isset($email) ? $email : '' ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="reg_password">
                        <i class="fas fa-lock"></i> Password
                    </label>
                    <div class="password-wrapper">
                        <input 
                            type="password" 
                            id="reg_password" 
                            name="reg_password" 
                            placeholder="मजबूत password बनाएं" 
                            required
                        >
                        <button type="button" class="toggle-password" onclick="togglePassword('reg_password')">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <small>कम से कम 6 characters होने चाहिए</small>
                </div>

                <div class="form-group">
                    <label for="confirm_password">
                        <i class="fas fa-lock"></i> Confirm Password
                    </label>
                    <div class="password-wrapper">
                        <input 
                            type="password" 
                            id="confirm_password" 
                            name="confirm_password" 
                            placeholder="password दोबारा दर्ज करें" 
                            required
                        >
                        <button type="button" class="toggle-password" onclick="togglePassword('confirm_password')">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="form-group-checkbox">
                    <label>
                        <input type="checkbox" name="agree" required> 
                        मैं Terms & Conditions से सहमत हूं / I agree to Terms & Conditions
                    </label>
                </div>

                <button type="submit" name="register" class="btn btn-register">
                    <i class="fas fa-user-plus"></i> REGISTER करें
                </button>

                <p class="form-footer">
                    पहले से account है? <a href="#" onclick="switchForm('login')">यहाँ login करें</a>
                </p>
            </form>
        </div>

        <!-- Side Panel -->
        <div class="login-side-panel">
            <div class="panel-content">
                <h2>आपका स्कूल</h2>
                <p>शिक्षा का माध्यम - ज्ञान का श्रोत</p>
                <div class="features">
                    <div class="feature-item">
                        <i class="fas fa-book"></i>
                        <span>Quality Education</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-users"></i>
                        <span>Expert Faculty</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-laptop"></i>
                        <span>Modern Facilities</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-award"></i>
                        <span>Excellence</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Form Toggle
        function switchForm(form) {
            document.getElementById('login-form').classList.toggle('active');
            document.getElementById('register-form').classList.toggle('active');
            document.getElementById('login-toggle').classList.toggle('active');
            document.getElementById('register-toggle').classList.toggle('active');
            event.preventDefault();
        }

        // Toggle Password Visibility
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const type = input.type === 'password' ? 'text' : 'password';
            input.type = type;
        }

        // Toggle buttons
        document.getElementById('login-toggle')?.addEventListener('click', () => {
            if(!document.getElementById('login-form').classList.contains('active')) {
                switchForm('login');
            }
        });

        document.getElementById('register-toggle')?.addEventListener('click', () => {
            if(!document.getElementById('register-form').classList.contains('active')) {
                switchForm('register');
            }
        });

        // Auto hide alerts
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.3s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 300);
            });
        }, 5000);
    </script>
</body>
</html>
