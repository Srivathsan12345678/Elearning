<?php
// ============================================================
// course_details.php — Course Detail Page + Enroll
// ============================================================
require_once 'config/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    redirect('courses.php');
}

$stmt = $conn->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$course  = $result->fetch_assoc();
$stmt->close();

if (!$course) {
    redirect('courses.php');
}

// --- Handle Enrollment ---
$enrollMsg  = '';
$enrollType = '';
$isEnrolled  = false;

if (isLoggedIn()) {
    $uid = (int)$_SESSION['user_id'];
    $checkStmt = $conn->prepare("SELECT id FROM enrollments WHERE user_id = ? AND course_id = ?");
    $checkStmt->bind_param('ii', $uid, $id);
    $checkStmt->execute();
    $checkStmt->store_result();
    $isEnrolled = ($checkStmt->num_rows > 0);
    $checkStmt->close();

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enroll'])) {
        if ($isEnrolled) {
            $enrollMsg  = '✅ You are already enrolled in this course!';
            $enrollType = 'info';
        } else {
            $insStmt = $conn->prepare("INSERT INTO enrollments (user_id, course_id) VALUES (?, ?)");
            $insStmt->bind_param('ii', $uid, $id);
            if ($insStmt->execute()) {
                $enrollMsg  = '🎉 Successfully enrolled! Go to your dashboard to start learning.';
                $enrollType = 'success';
                $isEnrolled  = true;
            } else {
                $enrollMsg  = '❗ Enrollment failed. Please try again.';
                $enrollType = 'error';
            }
            $insStmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($course['title']) ?> — LearnHub</title>
    <meta name="description" content="<?= htmlspecialchars(substr($course['description'], 0, 160)) ?>">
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
            <?php if (isLoggedIn()): ?>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php" class="btn-nav-login">Login</a></li>
            <?php endif; ?>
        </ul>
        <button class="hamburger" id="hamburger" aria-label="Toggle navigation">
            <span></span><span></span><span></span>
        </button>
    </div>
</nav>

<div class="page-wrapper">

<!-- ===== COURSE HERO ===== -->
<div class="course-detail-hero">
    <div class="course-detail-grid">
        <!-- Left: Info -->
        <div>
            <nav class="breadcrumb">
                <a href="index.php">Home</a>
                <span class="sep">›</span>
                <a href="courses.php">Courses</a>
                <span class="sep">›</span>
                <span><?= htmlspecialchars($course['category']) ?></span>
            </nav>

            <h1 style="font-size:clamp(1.6rem,4vw,2.4rem);font-weight:800;line-height:1.2;margin-bottom:1rem;">
                <?= htmlspecialchars($course['title']) ?>
            </h1>

            <p style="color:var(--text-muted);font-size:1.05rem;line-height:1.75;margin-bottom:1.2rem;">
                <?= htmlspecialchars($course['description']) ?>
            </p>

            <div class="course-meta-chips">
                <span class="chip">📁 <?= htmlspecialchars($course['category']) ?></span>
                <span class="chip">📊 <?= htmlspecialchars($course['level']) ?></span>
                <span class="chip">⏱️ <?= htmlspecialchars($course['duration']) ?></span>
                <span class="chip">👨‍🏫 <?= htmlspecialchars($course['instructor']) ?></span>
            </div>
        </div>

        <!-- Right: Enroll Card -->
        <div>
            <div class="enroll-card">
                <div class="enroll-card-img">
                    <img src="<?= htmlspecialchars($course['image']) ?>"
                         alt="<?= htmlspecialchars($course['title']) ?>"
                         onerror="this.src='https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600&q=80'">
                </div>
                <div class="enroll-card-body">
                    <h3>Course Details</h3>

                    <?php if ($enrollMsg): ?>
                        <div class="alert alert-<?= $enrollType ?>">
                            <?= htmlspecialchars($enrollMsg) ?>
                        </div>
                    <?php endif; ?>

                    <div class="enroll-details">
                        <div class="enroll-detail-row">
                            <span class="label">Instructor</span>
                            <span class="value"><?= htmlspecialchars($course['instructor']) ?></span>
                        </div>
                        <div class="enroll-detail-row">
                            <span class="label">Duration</span>
                            <span class="value"><?= htmlspecialchars($course['duration']) ?></span>
                        </div>
                        <div class="enroll-detail-row">
                            <span class="label">Level</span>
                            <span class="value"><?= htmlspecialchars($course['level']) ?></span>
                        </div>
                        <div class="enroll-detail-row">
                            <span class="label">Category</span>
                            <span class="value"><?= htmlspecialchars($course['category']) ?></span>
                        </div>
                    </div>

                    <?php if (isLoggedIn()): ?>
                        <?php if ($isEnrolled): ?>
                            <div class="alert alert-success">✅ You are enrolled in this course!</div>
                            <a href="dashboard.php" class="btn btn-primary btn-block">Go to Dashboard →</a>
                        <?php else: ?>
                            <form method="POST" class="enroll-form" data-enrolled="0">
                                <input type="hidden" name="enroll" value="1">
                                <button type="submit" class="btn btn-primary btn-block">🎓 Enroll Now — It's Free</button>
                            </form>
                        <?php endif; ?>
                    <?php else: ?>
                        <a href="login.php?redirect=course_details.php?id=<?= $id ?>" class="btn btn-primary btn-block">
                            Login to Enroll →
                        </a>
                        <p style="text-align:center;font-size:0.82rem;color:var(--text-muted);margin-top:0.75rem;">
                            Don't have an account? <a href="register.php">Register free</a>
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===== COURSE DESCRIPTION SECTION ===== -->
<div class="detail-section">
    <h3>About This Course</h3>
    <p><?= nl2br(htmlspecialchars($course['description'])) ?></p>

    <div style="margin-top:2.5rem;">
        <h3>What You'll Learn</h3>
        <ul style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:0.75rem;margin-top:1rem;">
            <?php
            $outcomes = [
                'Core concepts and fundamentals',
                'Hands-on practical projects',
                'Industry best practices',
                'Problem-solving techniques',
                'Real-world application skills',
                'Portfolio-ready projects',
            ];
            foreach ($outcomes as $o):
            ?>
            <li style="display:flex;align-items:flex-start;gap:0.5rem;color:var(--text-muted);font-size:0.92rem;">
                <span style="color:var(--accent);flex-shrink:0;">✔</span> <?= htmlspecialchars($o) ?>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <div style="margin-top:2.5rem;">
        <a href="courses.php" class="btn btn-outline">← Back to All Courses</a>
    </div>
</div>

<footer class="footer">
    <div class="footer-inner">
        <div class="footer-bottom" style="justify-content:center;padding-top:0;border-top:none;">
            <span>&copy; <?= date('Y') ?> LearnHub. All rights reserved.</span>
        </div>
    </div>
</footer>

</div>
<script src="assets/js/main.js"></script>
</body>
</html>
