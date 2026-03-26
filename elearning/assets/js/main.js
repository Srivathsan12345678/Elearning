// ============================================================
// LearnHub - Main JavaScript
// ============================================================

document.addEventListener('DOMContentLoaded', () => {

    // ---- Hamburger / Mobile Nav ----
    const hamburger  = document.getElementById('hamburger');
    const navLinks   = document.getElementById('navLinks');

    if (hamburger && navLinks) {
        hamburger.addEventListener('click', () => {
            navLinks.classList.toggle('open');
            hamburger.classList.toggle('active');
        });

        // Close on link click
        navLinks.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('open');
                hamburger.classList.remove('active');
            });
        });
    }

    // ---- Active nav link highlight ----
    const currentPath = window.location.pathname.split('/').pop() || 'index.php';
    document.querySelectorAll('.nav-links a').forEach(link => {
        const href = link.getAttribute('href') || '';
        if (href.includes(currentPath) || (currentPath === '' && href.includes('index'))) {
            link.classList.add('active');
        }
    });

    // ---- Course Filter Buttons (courses.php) ----
    const filterBtns = document.querySelectorAll('.filter-btn');
    const courseCards = document.querySelectorAll('.course-card[data-category]');

    if (filterBtns.length && courseCards.length) {
        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                filterBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                const cat = btn.dataset.filter;
                courseCards.forEach(card => {
                    if (cat === 'all' || card.dataset.category === cat) {
                        card.style.display = '';
                        card.style.animation = 'fadeIn 0.35s ease';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });
    }

    // ---- Search Filter (courses.php) ----
    const searchInput = document.getElementById('courseSearch');
    if (searchInput) {
        searchInput.addEventListener('input', debounce(() => {
            const q = searchInput.value.toLowerCase().trim();
            courseCards.forEach(card => {
                const title = (card.querySelector('.card-title')?.textContent || '').toLowerCase();
                const desc  = (card.querySelector('.card-desc')?.textContent  || '').toLowerCase();
                card.style.display = (title.includes(q) || desc.includes(q)) ? '' : 'none';
            });
        }, 200));
    }

    // ---- Auto-dismiss alerts ----
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 4500);
    });

    // ---- Smooth hero stat counter ----
    const counters = document.querySelectorAll('[data-count]');
    if (counters.length) {
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });
        counters.forEach(c => observer.observe(c));
    }

    // ---- Progress bar animation (dashboard) ----
    document.querySelectorAll('.progress-bar[data-width]').forEach(bar => {
        setTimeout(() => {
            bar.style.width = bar.dataset.width + '%';
        }, 300);
    });

    // ---- Scroll-reveal cards ----
    const revealItems = document.querySelectorAll('.course-card, .feature-card, .stat-card, .enrolled-card');
    if ('IntersectionObserver' in window && revealItems.length) {
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity  = '1';
                    entry.target.style.transform = 'translateY(0)';
                    revealObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        revealItems.forEach((item, i) => {
            item.style.opacity   = '0';
            item.style.transform = 'translateY(24px)';
            item.style.transition = `opacity 0.5s ease ${i * 0.05}s, transform 0.5s ease ${i * 0.05}s, border-color 0.3s ease, box-shadow 0.3s ease`;
            revealObserver.observe(item);
        });
    }

    // ---- Enroll confirm dialog ----
    const enrollForms = document.querySelectorAll('.enroll-form');
    enrollForms.forEach(form => {
        form.addEventListener('submit', (e) => {
            const alreadyEnrolled = form.dataset.enrolled === '1';
            if (alreadyEnrolled) {
                e.preventDefault();
                showToast('You are already enrolled in this course! ✅', 'success');
            }
        });
    });

    // ---- Toast Notification ----
    window.showToast = function(msg, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.innerHTML = `<span>${msg}</span>`;
        toast.style.cssText = `
            position:fixed; bottom:1.5rem; right:1.5rem;
            background:${type === 'success' ? '#43e97b' : type === 'error' ? '#e74c3c' : '#6c63ff'};
            color:${type === 'success' ? '#0f0e1a' : '#fff'};
            padding:0.9rem 1.5rem; border-radius:12px;
            font-size:0.9rem; font-weight:600;
            box-shadow:0 8px 32px rgba(0,0,0,0.35);
            z-index:9999; animation:slideUp 0.35s ease;
            font-family:var(--font,sans-serif);
        `;
        document.body.appendChild(toast);
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transition = 'opacity 0.4s ease';
            setTimeout(() => toast.remove(), 400);
        }, 3500);
    };

    // ---- Password strength indicator (register.php) ----
    const pwInput = document.getElementById('password');
    const pwStrength = document.getElementById('pwStrength');
    if (pwInput && pwStrength) {
        pwInput.addEventListener('input', () => {
            const val = pwInput.value;
            let score = 0;
            if (val.length >= 8) score++;
            if (/[A-Z]/.test(val)) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;

            const labels = ['', 'Weak', 'Fair', 'Good', 'Strong'];
            const colors = ['', '#e74c3c', '#f39c12', '#3498db', '#43e97b'];
            pwStrength.textContent = val ? `Password strength: ${labels[score]}` : '';
            pwStrength.style.color = colors[score];
        });
    }
});

// ---- Helpers ----
function debounce(fn, delay) {
    let timer;
    return (...args) => { clearTimeout(timer); timer = setTimeout(() => fn(...args), delay); };
}

function animateCounter(el) {
    const target = parseInt(el.dataset.count, 10);
    const duration = 1600;
    const step = 20;
    let current = 0;
    const increment = target / (duration / step);
    const interval = setInterval(() => {
        current = Math.min(current + increment, target);
        el.textContent = Math.floor(current).toLocaleString() + (el.dataset.suffix || '');
        if (current >= target) clearInterval(interval);
    }, step);
}

// CSS for slide-up toast animation
const toastStyle = document.createElement('style');
toastStyle.textContent = `
@keyframes slideUp {
    from { opacity:0; transform:translateY(20px); }
    to   { opacity:1; transform:translateY(0); }
}
@keyframes fadeIn {
    from { opacity:0; }
    to   { opacity:1; }
}`;
document.head.appendChild(toastStyle);
