<?php
// ============================================================
// register.php — User Registration
// ============================================================
require_once 'config/db.php';

if (isLoggedIn()) {
    redirect('dashboard.php');
}

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']     ?? '');
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm  = trim($_POST['confirm']  ?? '');

    if (empty($name) || empty($email) || empty($password) || empty($confirm)) {
        $error = 'Please fill in all fields.';
    } elseif (strlen($name) < 2) {
        $error = 'Name must be at least 2 characters.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match. Please try again.';
    } else {
        // Check if email already exists
        $chkStmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $chkStmt->bind_param('s', $email);
        $chkStmt->execute();
        $chkStmt->store_result();

        if ($chkStmt->num_rows > 0) {
            $error = 'This email is already registered. Try logging in.';
        } else {
            $hashedPw = password_hash($password, PASSWORD_BCRYPT);
            $insStmt  = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $insStmt->bind_param('sss', $name, $email, $hashedPw);

            if ($insStmt->execute()) {
                $success = '🎉 Account created successfully! You can now log in.';
                $_POST   = []; // Clear form
            } else {
                $error = 'Registration failed. Please try again.';
            }
            $insStmt->close();
        }
        $chkStmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account — LearnHub</title>
    <meta name="description" content="Join LearnHub for free and access world-class online courses.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <div class="navbar-inner">
        <a href="index.php" class="nav-logo">📚 Learn<span>Hub</span></a>
        <ul class="nav-links" id="navLinks">
            <li><a href="index.php">Home</a></li>
            <li><a href="courses.php">Courses</a></li>
            <li><a href="login.php">Login</a></li>
        </ul>
        <button class="hamburger" id="hamburger" aria-label="Toggle navigation">
            <span></span><span></span><span></span>
        </button>
    </div>
</nav>

<div class="page-wrapper">
<div class="auth-page">
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-icon">✨</div>
            <h2>Create Your Account</h2>
            <p>Join thousands of learners — it's completely free.</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="POST" action="register.php" novalidate>
            <div class="form-group">
                <label for="name">Full Name</label>
                <input
                    class="form-control"
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Jane Smith"
                    value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                    required
                    autocomplete="name">
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input
                    class="form-control"
                    type="email"
                    id="email"
                    name="email"
                    placeholder="you@example.com"
                    value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                    required
                    autocomplete="email">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    class="form-control"
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Min. 6 characters"
                    required
                    autocomplete="new-password">
                <p class="form-hint" id="pwStrength"></p>
            </div>

            <div class="form-group">
                <label for="confirm">Confirm Password</label>
                <input
                    class="form-control"
                    type="password"
                    id="confirm"
                    name="confirm"
                    placeholder="Repeat your password"
                    required
                    autocomplete="new-password">
            </div>

            <button type="submit" class="btn btn-primary btn-block" style="margin-top:0.5rem;">
                Create Account →
            </button>
        </form>

        <div class="auth-footer">
            Already have an account? <a href="login.php">Sign in →</a>
        </div>
    </div>
</div>
</div>

<script src="assets/js/main.js"></script>
</body>
</html>
