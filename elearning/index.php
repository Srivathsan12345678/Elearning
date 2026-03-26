<?php
// ============================================================
// index.php — Home / Landing Page
// ============================================================
require_once 'config/db.php';

// Fetch 6 featured courses
$featuredResult = $conn->query("SELECT * FROM courses ORDER BY id ASC LIMIT 6");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LearnHub — Online Learning Platform</title>
    <meta name="description" content="Discover world-class courses in development, design, data science, and more. Learn at your own pace with LearnHub.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- ===== NAVBAR ===== -->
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

<!-- ===== HERO ===== -->
<section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-content">
        <div class="hero-badge">🚀 Over 9 Expert Courses Available</div>
        <h1>Unlock Your Potential.<br>Learn <span class="highlight">Without Limits.</span></h1>
        <p>Join thousands of learners mastering in-demand skills through expert-led courses — at your own pace, on any device.</p>
        <div class="hero-actions">
            <a href="courses.php" class="btn btn-primary">Explore Courses →</a>
            <?php if (!isLoggedIn()): ?>
                <a href="register.php" class="btn btn-outline">Get Started Free</a>
            <?php else: ?>
                <a href="dashboard.php" class="btn btn-outline">My Dashboard</a>
            <?php endif; ?>
        </div>
        <div class="hero-stats">
            <div class="stat-item">
                <strong data-count="9" data-suffix="+">0+</strong>
                <span>Courses</span>
            </div>
            <div class="stat-item">
                <strong data-count="500" data-suffix="+">0+</strong>
                <span>Students</span>
            </div>
            <div class="stat-item">
                <strong data-count="9" data-suffix="">0</strong>
                <span>Expert Instructors</span>
            </div>
            <div class="stat-item">
                <strong data-count="98" data-suffix="%">0%</strong>
                <span>Satisfaction Rate</span>
            </div>
        </div>
    </div>
</section>

<!-- ===== FEATURES ===== -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Why Choose LearnHub?</h2>
            <p>Everything you need to go from beginner to professional.</p>
            <div class="divider"></div>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <span class="feature-icon">🎯</span>
                <h3>Expert Instructors</h3>
                <p>Learn from industry professionals with real-world experience and proven teaching methods.</p>
            </div>
            <div class="feature-card">
                <span class="feature-icon">⚡</span>
                <h3>Learn at Your Pace</h3>
                <p>No deadlines, no pressure. Access course content anytime, from any device, anywhere in the world.</p>
            </div>
            <div class="feature-card">
                <span class="feature-icon">🏆</span>
                <h3>Earn Certificates</h3>
                <p>Complete courses and earn certificates to showcase your new skills to employers.</p>
            </div>
            <div class="feature-card">
                <span class="feature-icon">🌐</span>
                <h3>Live Community</h3>
                <p>Join a thriving community of learners. Ask questions, share progress, and grow together.</p>
            </div>
        </div>
    </div>
</section>

<!-- ===== FEATURED COURSES ===== -->
<section class="section" style="padding-top:0;">
    <div class="container">
        <div class="section-header">
            <h2>Featured Courses</h2>
            <p>Handpicked courses to kickstart your learning journey.</p>
            <div class="divider"></div>
        </div>
        <div class="courses-grid">
            <?php while ($course = $featuredResult->fetch_assoc()): ?>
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
        <div style="text-align:center; margin-top:2.5rem;">
            <a href="courses.php" class="btn btn-primary">View All Courses →</a>
        </div>
    </div>
</section>

<!-- ===== CTA BANNER ===== -->
<?php if (!isLoggedIn()): ?>
<section class="section-sm" style="background:linear-gradient(135deg,rgba(108,99,255,0.12),rgba(67,233,123,0.05));border-top:1px solid var(--border);border-bottom:1px solid var(--border);">
    <div class="container" style="text-align:center;">
        <h2 style="font-size:clamp(1.5rem,3vw,2rem);font-weight:800;margin-bottom:0.8rem;">Ready to start your learning journey?</h2>
        <p style="color:var(--text-muted);margin-bottom:1.8rem;">Create a free account and enroll in your first course today.</p>
        <a href="register.php" class="btn btn-primary">Sign Up for Free →</a>
    </div>
</section>
<?php endif; ?>

<!-- ===== FOOTER ===== -->
<footer class="footer">
    <div class="footer-inner">
        <div class="footer-top">
            <div class="footer-brand">
                <div class="nav-logo" style="font-size:1.3rem;">📚 Learn<span>Hub</span></div>
                <p>Empowering learners worldwide with high-quality online education.</p>
            </div>
            <div class="footer-col">
                <h4>Platform</h4>
                <ul>
                    <li><a href="courses.php">All Courses</a></li>
                    <li><a href="register.php">Get Started</a></li>
                    <li><a href="dashboard.php">Dashboard</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Account</h4>
                <ul>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                    <?php if (isLoggedIn()): ?>
                    <li><a href="logout.php">Logout</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Categories</h4>
                <ul>
                    <li><a href="courses.php">Development</a></li>
                    <li><a href="courses.php">Design</a></li>
                    <li><a href="courses.php">Data Science</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; <?= date('Y') ?> LearnHub. All rights reserved.</span>
            <span>Built with ❤️ on XAMPP</span>
        </div>
    </div>
</footer>

</div><!-- .page-wrapper -->
<script src="assets/js/main.js"></script>
</body>
</html>
