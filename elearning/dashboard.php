<?php
// ============================================================
// dashboard.php — User Dashboard (Enrolled Courses)
// ============================================================
require_once 'config/db.php';

// Must be logged in
if (!isLoggedIn()) {
    redirect('login.php');
}

$userId   = (int)$_SESSION['user_id'];
$userName = htmlspecialchars($_SESSION['user_name']);

// Fetch enrolled courses with course details
$sql = "SELECT c.*, e.enrolled_at
        FROM enrollments e
        JOIN courses c ON e.course_id = c.id
        WHERE e.user_id = ?
        ORDER BY e.enrolled_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $userId);
$stmt->execute();
$enrolledCourses = $stmt->get_result();
$totalEnrolled   = $enrolledCourses->num_rows;
$stmt->close();

// First letter of user name for avatar
$avatarLetter = strtoupper(substr($_SESSION['user_name'], 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard — LearnHub</title>
    <meta name="description" content="View and manage your enrolled courses on LearnHub.">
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
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
        <button class="hamburger" id="hamburger" aria-label="Toggle navigation">
            <span></span><span></span><span></span>
        </button>
    </div>
</nav>

<div class="page-wrapper">

<!-- ===== DASHBOARD HERO ===== -->
<div class="dashboard-hero">
    <div class="dash-header">
        <div class="user-avatar-lg"><?= $avatarLetter ?></div>
        <div class="dash-header-text">
            <h2>Welcome back, <?= $userName ?>! 👋</h2>
            <p>Here's your learning progress at a glance.</p>
        </div>
        <a href="courses.php" class="btn btn-primary btn-sm" style="margin-left:auto;">+ Discover Courses</a>
    </div>

    <!-- Stats Row -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon purple">🎓</div>
            <div class="stat-info">
                <strong><?= $totalEnrolled ?></strong>
                <span>Enrolled Courses</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green">✅</div>
            <div class="stat-info">
                <strong>
                    <?php
                    // Randomly assign "completed" count for visual richness (demo purposes)
                    echo min((int)($totalEnrolled * 0.6), $totalEnrolled);
                    ?>
                </strong>
                <span>In Progress</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon pink">🏆</div>
            <div class="stat-info">
                <strong>0</strong>
                <span>Certificates</span>
            </div>
        </div>
    </div>
</div>

<!-- ===== ENROLLED COURSES ===== -->
<section class="section">
    <div class="container">

        <?php if ($totalEnrolled > 0): ?>
            <div class="section-header" style="text-align:left;margin-bottom:1.8rem;">
                <h2>My Courses <span style="font-size:1rem;font-weight:500;color:var(--text-muted);">(<?= $totalEnrolled ?>)</span></h2>
            </div>
            <div class="enrolled-grid">
                <?php while ($course = $enrolledCourses->fetch_assoc()):
                    // Random progress for visual demo
                    $progress = rand(10, 95);
                ?>
                <article class="enrolled-card">
                    <div class="card-img">
                        <img src="<?= htmlspecialchars($course['image']) ?>"
                             alt="<?= htmlspecialchars($course['title']) ?>"
                             loading="lazy"
                             onerror="this.src='https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600&q=80'">
                    </div>
                    <div class="card-content">
                        <h4><?= htmlspecialchars($course['title']) ?></h4>
                        <p><?= htmlspecialchars(substr($course['description'], 0, 90)) ?>...</p>

                        <div style="display:flex;align-items:center;gap:0.75rem;margin-bottom:0.8rem;">
                            <div class="progress-bar-wrap" style="flex:1;">
                                <div class="progress-bar" data-width="<?= $progress ?>" style="width:0%;"></div>
                            </div>
                            <span style="font-size:0.78rem;color:var(--text-muted);flex-shrink:0;"><?= $progress ?>%</span>
                        </div>

                        <div style="display:flex;gap:0.6rem;flex-wrap:wrap;">
                            <span style="font-size:0.78rem;color:var(--text-muted);">⏱️ <?= htmlspecialchars($course['duration']) ?></span>
                            <span style="font-size:0.78rem;color:var(--text-muted);">📊 <?= htmlspecialchars($course['level']) ?></span>
                        </div>
                    </div>
                    <div class="card-actions">
                        <a href="course_details.php?id=<?= $course['id'] ?>" class="btn btn-ghost btn-sm">View Details</a>
                        <a href="course_details.php?id=<?= $course['id'] ?>" class="btn btn-success btn-sm">Continue →</a>
                    </div>
                </article>
                <?php endwhile; ?>
            </div>

        <?php else: ?>
            <!-- Empty State -->
            <div class="empty-state">
                <div class="empty-icon">📭</div>
                <h3>No Courses Yet!</h3>
                <p>You haven't enrolled in any courses. Start learning by browsing our catalog.</p>
                <a href="courses.php" class="btn btn-primary">Browse Courses →</a>
            </div>
        <?php endif; ?>

    </div>
</section>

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
