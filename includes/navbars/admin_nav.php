<?php
$current_page = basename($_SERVER['PHP_SELF']);
$admin_base = '/pet_search/views/admin/';
$owner_base = '/pet_search/views/owner/';
$doctor_base = '/pet_search/views/doctor/';
?>

<!-- ===== ADMIN NAVBAR ===== -->
<nav class="navbar navbar-expand-lg pet-navbar fixed-top">
  <div class="container-fluid">

    <!-- BRAND WITH LOGO -->
    <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?php echo $admin_base; ?>dashboard.php">
      <img src="../../assets/images/logo1.jpeg"
           alt="Pet Search Logo"
           class="nav-logo">
    </a>

    <!-- TOGGLE -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#ownerNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- MENU -->
    <div class="collapse navbar-collapse" id="ownerNavbar">
      <ul class="navbar-nav ms-auto align-items-lg-center">

        <li class="nav-item">
          <a class="nav-link <?= $current_page=='dashboard.php'?'active':'' ?>" href="<?php echo $admin_base; ?>dashboard.php">
            Dashboard
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link <?= $current_page=='users.php'?'active':'' ?>" href="<?php echo $admin_base; ?>users.php">
            Users
          </a>
        </li>

          <li class="nav-item">
            <a class="nav-link <?= $current_page=='services.php'?'active':'' ?>" href="<?php echo $admin_base; ?>services.php">
              🛠️ Services
            </a>
          </li>

        <li class="nav-item">
          <a class="nav-link" href="<?php echo $owner_base; ?>my_pets.php">
            🐾 All Pets
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link <?= $current_page=='appointments.php'?'active':'' ?>" href="<?php echo $admin_base; ?>appointments.php">
            📅 Appointments
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link <?= $current_page=='feedback.php'?'active':'' ?>" href="<?php echo $admin_base; ?>feedback.php">
            💬 Feedback
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link <?= $current_page=='doctors.php'?'active':'' ?>" href="<?php echo $admin_base; ?>doctors.php">
            👨‍⚕️ Doctors
          </a>
        </li>

        <li class="nav-item">
	  <a class="nav-link <?= $current_page=='reports.php'?'active':'' ?>" href="<?php echo $admin_base; ?>reports.php">
            📊 Reports
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link <?= $current_page=='settings.php'?'active':'' ?>" href="<?php echo $admin_base; ?>settings.php">
            Settings
          </a>
        </li>

        <!-- DARK MODE TOGGLE -->
        <li class="nav-item ms-lg-2">
          <button id="darkModeToggle" class="btn btn-outline-light px-3 py-1 me-2" title="Toggle Dark Mode">
            <i class="bi bi-moon-stars"></i>
          </button>
        </li>

        <!-- LOGOUT -->
        <li class="nav-item">
          <a href="/pet_search/views/auth/logout.php" class="btn logout-btn px-3 py-1">
            Logout
          </a>
        </li>

      </ul>
    </div>
  </div>
</nav>

<!-- ===== PAGE OFFSET ===== -->
<style>
body{
  padding-top:72px;   /* prevents content hiding */
}

/* NAVBAR */
.pet-navbar{
  background: var(--navbar-bg);
  backdrop-filter: blur(12px);
  box-shadow: 0 8px 30px var(--shadow-color);
  padding: 0.45rem 1rem;
  z-index: 1050;
  transition: background 0.3s ease;
}

/* LOGO */
.nav-logo{
  height:38px;
  width:auto;
  border-radius:8px;
}

/* BRAND */
.navbar-brand{
  color:#fff;
  font-size:1.25rem;
}
.navbar-brand:hover{
  color:#22c55e;
}

/* LINKS */
.navbar-nav .nav-link{
  color:#dbeafe;
  padding:0.35rem 0.8rem;
  position:relative;
  font-weight:500;
}

/* ACTIVE UNDERLINE */
.navbar-nav .nav-link::after{
  content:'';
  position:absolute;
  left:50%;
  bottom:0;
  width:0;
  height:3px;
  background:#22c55e;
  transform:translateX(-50%);
  transition:0.3s;
  border-radius:6px;
}
.navbar-nav .nav-link:hover::after,
.navbar-nav .nav-link.active::after{
  width:70%;
}
.navbar-nav .nav-link.active,
.navbar-nav .nav-link:hover{
  color:#fff;
}

/* LOGOUT */
.logout-btn{
  background:#22c55e;
  border-radius:30px;
  color:#fff;
  font-weight:600;
}
.logout-btn:hover{
  background:#16a34a;
}

/* DARK MODE TOGGLE */
#darkModeToggle {
  border-radius: 20px;
  transition: all 0.3s ease;
  background: rgba(255,255,255,0.1);
  border: 1px solid rgba(255,255,255,0.2);
}

#darkModeToggle:hover {
  background: rgba(255,255,255,0.2);
  transform: scale(1.05);
}

.dark-mode #darkModeToggle {
  background: rgba(0,0,0,0.3);
  border-color: rgba(255,255,255,0.3);
}

/* TOGGLER */
.navbar-toggler{
  border:none;
}
.navbar-toggler-icon{
  filter:invert(1);
}
</style>

<!-- Bootstrap Icons -->
<!-- Bootstrap Icons + JS loaded in shared header/footer -->

<!-- Dark Mode Toggle Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const darkModeToggle = document.getElementById('darkModeToggle');
    const body = document.body;
    const icon = darkModeToggle.querySelector('i');

    // Check for saved theme preference or default to light mode
    const currentTheme = localStorage.getItem('admin-theme') || 'light';

    // Apply the current theme
    if (currentTheme === 'dark') {
        body.classList.add('dark-mode');
        icon.className = 'bi bi-sun';
        darkModeToggle.title = 'Switch to Light Mode';
    } else {
        body.classList.remove('dark-mode');
        icon.className = 'bi bi-moon-stars';
        darkModeToggle.title = 'Switch to Dark Mode';
    }

    // Toggle dark mode on button click
    darkModeToggle.addEventListener('click', function() {
        const isDark = body.classList.contains('dark-mode');

        if (isDark) {
            // Switch to light mode
            body.classList.remove('dark-mode');
            icon.className = 'bi bi-moon-stars';
            darkModeToggle.title = 'Switch to Dark Mode';
            localStorage.setItem('admin-theme', 'light');
        } else {
            // Switch to dark mode
            body.classList.add('dark-mode');
            icon.className = 'bi bi-sun';
            darkModeToggle.title = 'Switch to Light Mode';
            localStorage.setItem('admin-theme', 'dark');
        }

        // Add smooth transition effect
        body.style.transition = 'background-color 0.3s ease, color 0.3s ease';
        setTimeout(() => {
            body.style.transition = '';
        }, 300);
    });
});
</script>
