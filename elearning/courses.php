<?php
// ============================================================
// courses.php — All Courses Listing with Filter & Search
// ============================================================
require_once 'config/db.php';

$allCourses = $conn->query("SELECT * FROM courses ORDER BY id ASC");
$categories = $conn->query("SELECT DISTINCT category FROM courses ORDER BY category ASC");
$cats = [];
while ($c = $categories->fetch_assoc()) { $cats[] = $c['category']; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Courses — LearnHub</title>
    <meta name="description" content="Browse all expert-led courses on LearnHub. Filter by category and find your perfect course today.">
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

<!-- Page Header -->
<section style="padding:55px 2rem 30px;background:linear-gradient(135deg,rgba(108,99,255,0.1) 0%,transparent 70%);border-bottom:1px solid var(--border);">
    <div class="container">
        <h1 style="font-size:clamp(1.8rem,4vw,2.6rem);font-weight:800;margin-bottom:0.4rem;">All Courses</h1>
        <p style="color:var(--text-muted);">Expand your skills with our expert-led curriculum.</p>
    </div>
</section>

<section class="section">
    <div class="container">

        <!-- Search -->
        <div class="search-bar">
            <input type="text" id="courseSearch" placeholder="🔍  Search courses..." autocomplete="off">
        </div>

        <!-- Category Filters -->
        <div class="filter-bar">
            <button class="filter-btn active" data-filter="all">All</button>
            <?php foreach ($cats as $cat): ?>
                <button class="filter-btn" data-filter="<?= htmlspecialchars($cat) ?>"><?= htmlspecialchars($cat) ?></button>
            <?php endforeach; ?>
        </div>

        <!-- Courses Grid -->
        <div class="courses-grid">
            <?php
            $allCourses->data_seek(0);
            while ($course = $allCourses->fetch_assoc()):
            ?>
            <article class="course-card" data-category="<?= htmlspecialchars($course['category']) ?>">
                <div class="card-img-wrap">
                    <img src="<?= htmlspecialchars($course['image']) ?>"
                         alt="<?= htmlspecialchars($course['title']) ?>"
                         loading="lazy"
                         onerror="this.src='https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600&q=80'">
                    <span class="card-category"><?= htmlspecialchars($course['category']) ?></span>
                    <span class="card-level"><?= htmlspecialchars($course['level']) ?></span>
                </div>
                <div class="card-body">
                    <h3 class="card-title"><?= htmlspecialchars($course['title']) ?></h3>
                    <p class="card-desc"><?= htmlspecialchars($course['description']) ?></p>
                    <div class="card-meta">
                        <span>⏱️ <?= htmlspecialchars($course['duration']) ?></span>
                        <span>📊 <?= htmlspecialchars($course['level']) ?></span>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="instructor-avatar">
                        <?= strtoupper(substr($course['instructor'], 0, 1)) ?>
                    </div>
                    <span class="instructor-name"><?= htmlspecialchars($course['instructor']) ?></span>
                    <a href="course_details.php?id=<?= $course['id'] ?>" class="btn btn-ghost btn-sm card-btn">View →</a>
                </div>
            </article>
            <?php endwhile; ?>
        </div>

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
