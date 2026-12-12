<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>PETZONE | Find • Adopt • Care • Protect</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<!-- Animated Background Layers -->
<div class="animated-bg">
    <!-- Gradient Orbs -->
    <div class="gradient-orb orb-1"></div>
    <div class="gradient-orb orb-2"></div>
    <div class="gradient-orb orb-3"></div>
    <div class="gradient-orb orb-4"></div>

    <!-- Floating Shapes -->
    <div class="floating-shape shape-1">🐾</div>
    <div class="floating-shape shape-2">🐶</div>
    <div class="floating-shape shape-3">🐱</div>
    <div class="floating-shape shape-4">🦴</div>
    <div class="floating-shape shape-5">❤️</div>

    <!-- Geometric Elements -->
    <div class="geometric-shape triangle-1"></div>
    <div class="geometric-shape triangle-2"></div>
    <div class="geometric-shape circle-1"></div>
    <div class="geometric-shape circle-2"></div>
    <div class="geometric-shape square-1"></div>

    <!-- Wave Effects -->
    <div class="wave wave-1"></div>
    <div class="wave wave-2"></div>
    <div class="wave wave-3"></div>

    <!-- Particle System -->
    <div class="particle-system">
        <div class="particle-dot dot-1"></div>
        <div class="particle-dot dot-2"></div>
        <div class="particle-dot dot-3"></div>
        <div class="particle-dot dot-4"></div>
        <div class="particle-dot dot-5"></div>
        <div class="particle-dot dot-6"></div>
        <div class="particle-dot dot-7"></div>
        <div class="particle-dot dot-8"></div>
        <div class="particle-dot dot-9"></div>
        <div class="particle-dot dot-10"></div>
    </div>

    <!-- Animated Lines -->
    <div class="animated-line line-1"></div>
    <div class="animated-line line-2"></div>
    <div class="animated-line line-3"></div>

    <!-- Pulsing Rings -->
    <div class="pulsing-ring ring-1"></div>
    <div class="pulsing-ring ring-2"></div>
    <div class="pulsing-ring ring-3"></div>
</div>

<!-- Floating Particles (Original) -->
<div class="floating-particles">
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
</div>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top px-4">
    <div class="container-fluid">
        <a class="navbar-brand text-white" href="#">🐾 PETZONE</a>

        <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="#adopt">Adopt</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- HERO -->


<!-- HERO SECTION (NEW STRUCTURE) -->
<div class="hero">
    <div class="hero-content">
        <h1>Find Your Perfect Companion</h1>
        <p>Discover amazing pets waiting for their forever homes</p>
        <a href="views/auth/register.php" class="btn-adopt">Adopt Now</a>
    </div>
    <div class="hero-image">
        <img src="assets/images/logo1.jpeg" alt="Pet" style="max-width:400px;width:100%;animation;">;">
    </div>
</div>

<div class="section-curve">

<!-- ABOUT -->
<section id="about" class="container py-5 about-section">
    <div class="text-center mb-5">
        <h2 class="fw-bold mb-3">About PETZONE 🐾</h2>
        <p class="text-muted lead">Connecting Hearts, Saving Lives</p>
    </div>

    <div class="row align-items-center">
        <div class="col-12 col-md-6 mb-4 mb-md-0">
            <div class="about-img-wrapper">
                <img src="assets/images/img.jfif" class="img-fluid about-img rounded-3" alt="About PETZONE">
            </div>
        </div>

        <div class="col-12 col-md-6 text-center text-md-start">
            <h4 class="fw-bold mb-3 text-primary">Why We Exist ❤️</h4>
            <p class="fs-5 lh-base">
                PETZONE connects loving families with pets in need.
                We ensure safe and secure adoption processes,
                bringing joy to both pets and their new families.
            </p>
        </div>
    </div>
</section>

<!-- ADOPT -->
<section id="adopt" class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold mb-3">Adopt a Friend 🐶</h2>
        <p class="text-muted lead">Find your perfect companion today</p>
    </div>

    <!-- Filter Panel Toggle -->
    <div class="filter-toggle text-center mb-4">
        <button class="btn btn-outline-light" id="filterBtn"><i class="fas fa-filter"></i> Filters</button>
    </div>
    <div class="filter-panel" id="filterPanel">
        <div class="row g-3">
            <div class="col-sm-6 col-md-3">
                <select class="form-select">
                    <option>All Species</option>
                    <option>Dog</option>
                    <option>Cat</option>
                    <option>Other</option>
                </select>
            </div>
            <div class="col-sm-6 col-md-3">
                <select class="form-select">
                    <option>Any Age</option>
                    <option>Puppy/Kitten</option>
                    <option>Young</option>
                    <option>Adult</option>
                </select>
            </div>
            <div class="col-sm-6 col-md-3">
                <select class="form-select">
                    <option>Any Gender</option>
                    <option>Male</option>
                    <option>Female</option>
                </select>
            </div>
            <div class="col-sm-6 col-md-3">
                <select class="form-select">
                    <option>Any Location</option>
                    <option>City A</option>
                    <option>City B</option>
                </select>
            </div>
        </div>
    </div>

    <div class="row g-4 justify-content-center adopt-grid">
        <!-- CARD 1 -->
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="pet-card glass-card">
                <span class="status-badge available">Available</span>
                <div class="card-image-wrapper">
                    <img src="assets/images/img3.jfif" alt="Pet for adoption" class="w-100">
                    <i class="fas fa-heart heart-icon"></i>
                </div>
                <div class="pet-info">
                    <h5 class="mb-2">Sweet Companion</h5>
                    <p class="mb-3">Ready for a loving home</p>
                    <a href="views/auth/register.php" class="btn btn-adopt">Adopt Me</a>
                </div>
            </div>
        </div>
        <!-- CARD 2 VIDEO -->
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="pet-card glass-card">
                <span class="status-badge reserved">Reserved</span>
                <div class="card-image-wrapper">
                    <video class="w-100" autoplay muted loop playsinline poster="assets/images/img1.jfif">
                        <source src="assets/videos/petvd.mp4" type="video/mp4">
                    </video>
                    <i class="fas fa-heart heart-icon"></i>
                </div>
                <div class="pet-info">
                    <h5 class="mb-2">Playful Friend</h5>
                    <p class="mb-3">Full of energy and love</p>
                    <a href="views/auth/register.php" class="btn btn-adopt">Adopt Me</a>
                </div>
            </div>
        </div>
        <!-- CARD 3 -->
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="pet-card glass-card">
                <span class="status-badge adopted">Adopted</span>
                <div class="card-image-wrapper">
                    <img src="assets/images/img2.jfif" alt="Pet for adoption" class="w-100">
                    <i class="fas fa-heart heart-icon"></i>
                </div>
                <div class="pet-info">
                    <h5 class="mb-2">Gentle Soul</h5>
                    <p class="mb-3">Perfect family addition</p>
                    <a href="views/auth/register.php" class="btn btn-adopt">Adopt Me</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- STATS -->
<section id="stats" class="container py-5 stats-section text-center">
    <div class="row g-4">
        <div class="col-sm-4">
            <div class="stat-card glass-card p-4">
                <h3 class="counter" data-target="3421">0</h3>
                <p>Pets Rescued</p>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="stat-card glass-card p-4">
                <h3 class="counter" data-target="2890">0</h3>
                <p>Pets Adopted</p>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="stat-card glass-card p-4">
                <h3 class="counter" data-target="563">0</h3>
                <p>Waiting</p>
            </div>
        </div>
    </div>
</section>

<!-- EXTRAS -->
<section class="container py-5 extras">
   <div class="row g-4">
     <div class="col-md-4">
        <div class="quiz-card glass-card p-4 text-center">
            <h5>Match Me a Pet</h5>
            <p>Take the quick quiz to find your ideal companion.</p>
            <button class="btn btn-custom start-quiz">Start Quiz</button>
        </div>
     </div>
     <div class="col-md-4">
        <div class="mood-card glass-card p-4 text-center">
            <h5>Mood Based Suggestions</h5>
            <div class="mood-options d-flex justify-content-center gap-2 mt-3">
               <button class="mood-btn calm">Calm</button>
               <button class="mood-btn playful">Playful</button>
               <button class="mood-btn protective">Protective</button>
            </div>
        </div>
     </div>
     <div class="col-md-4">
        <div class="progress-tracker glass-card p-4">
            <div class="step active">Choose Pet</div>
            <div class="step">Apply</div>
            <div class="step">Home Visit</div>
            <div class="step">Complete</div>
        </div>
     </div>
   </div>
</section>

<!-- TESTIMONIALS -->
<section id="testimonials" class="container py-5">
   <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
       <div class="carousel-inner text-center">
           <div class="carousel-item active">
              <p class="fs-5">"We found our dog thanks to PETZONE!" <br><small>- Jane D</small></p>
           </div>
           <div class="carousel-item">
              <p class="fs-5">"Amazing service and caring staff." <br><small>- Mark T</small></p>
           </div>
           <div class="carousel-item">
              <p class="fs-5">"Highly recommend adopting here." <br><small>- Sarah L</small></p>
           </div>
       </div>
       <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
           <span class="carousel-control-prev-icon" aria-hidden="true"></span>
       </button>
       <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
           <span class="carousel-control-next-icon" aria-hidden="true"></span>
       </button>
   </div>
</section>

</div>

<!-- CONTACT -->
<section id="contact" class="contact text-center contact-section">
    <div class="container">
        <h2 class="fw-bold mb-4">Contact Us</h2>
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                <p class="mb-2 fs-5">📧 <strong>Email:</strong> support@petzone.com</p>
                <p class="mb-4 fs-5">📞 <strong>Phone:</strong> +91 9876543210</p>
                <p class="text-muted">We're here to help you find your perfect pet companion!</p>
            </div>
        </div>
    </div>
</section>

<footer class="text-center py-4">
    <div class="container">
        <p class="mb-0">© 2026 PETZONE | Designed with ❤️ for pets and their families</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Smooth scrolling for navigation links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Navbar scroll effect
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

// Intersection Observer for scroll animations
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('animate');
        }
    });
}, observerOptions);

// Observe elements for animation
document.querySelectorAll('.about-section, .contact-section, .pet-card').forEach(el => {
    observer.observe(el);
});

// Add loading animation to pet cards with delay
document.querySelectorAll('.pet-card').forEach((card, index) => {
    card.style.animationDelay = `${index * 0.2}s`;
});

// Parallax effect for hero background
window.addEventListener('scroll', function() {
    const scrolled = window.pageYOffset;
    const hero = document.querySelector('.hero');
    if (hero) {
        hero.style.backgroundPosition = `0% ${50 + scrolled * 0.5}%`;
    }
});

// Typing effect for hero text (optional enhancement)
function typeWriter(element, text, speed = 100) {
    let i = 0;
    element.innerHTML = '';
    function type() {
        if (i < text.length) {
            element.innerHTML += text.charAt(i);
            i++;
            setTimeout(type, speed);
        }
    }
    type();
}

// Apply typing effect to hero title
const heroTitle = document.querySelector('.hero h1');
if (heroTitle) {
    const originalText = heroTitle.textContent;
    heroTitle.textContent = '';
    setTimeout(() => {
        typeWriter(heroTitle, originalText, 80);
    }, 500);
}

// Filter panel toggle
const filterBtn = document.getElementById('filterBtn');
if (filterBtn) {
    filterBtn.addEventListener('click', () => {
        const panel = document.getElementById('filterPanel');
        if (panel) panel.classList.toggle('open');
    });
}

// Counters animation
const counters = document.querySelectorAll('.counter');
counters.forEach(counter => {
    const update = () => {
        const target = +counter.getAttribute('data-target');
        const current = +counter.innerText;
        const increment = target / 200;
        if (current < target) {
            counter.innerText = Math.ceil(current + increment);
            requestAnimationFrame(update);
        } else {
            counter.innerText = target;
        }
    };
    update();
});

// Heart animation
document.querySelectorAll('.heart-icon').forEach(icon => {
    icon.addEventListener('click', () => {
        icon.classList.toggle('liked');
    });
});

// Mood buttons
document.querySelectorAll('.mood-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.mood-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
    });
});

// Progress tracker steps
document.querySelectorAll('.progress-tracker .step').forEach((step, idx, steps) => {
    step.addEventListener('click', () => {
        steps.forEach(s => s.classList.remove('active'));
        step.classList.add('active');
    });
});
</script>

</body>
</html>