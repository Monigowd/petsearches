<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!-- ===== PET OWNER NAVBAR ===== -->
<nav class="navbar navbar-expand-lg pet-navbar fixed-top">
  <div class="container-fluid">

    <!-- BRAND WITH LOGO -->
    <a class="navbar-brand d-flex align-items-center gap-2" href="<?php echo $_SESSION['role'] === 'admin' ? '../admin/dashboard.php' : 'dashboard.php'; ?>">
      <img src="../../assets/images/logo1.jpeg" alt="PetZone Logo" class="nav-logo">
      <div class="brand-text">
        <span class="title">PetZone</span>
      </div>
    </a>

    <!-- TOGGLER -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#ownerNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- MENU -->
    <div class="collapse navbar-collapse" id="ownerNavbar">
      <ul class="navbar-nav ms-auto align-items-lg-center">

        <li class="nav-item">
          <a class="nav-link <?= $current_page=='dashboard.php'?'active':'' ?>" href="dashboard.php">Home Page</a>
        </li>

        <li class="nav-item">
          <a class="nav-link <?= $current_page=='add_pet.php'?'active':'' ?>" href="add_pet.php">Add Pet</a>
        </li>

        <li class="nav-item">
          <a class="nav-link <?= $current_page=='my_pets.php'?'active':'' ?>" href="my_pets.php">My Pets</a>
        </li>

        <li class="nav-item">
          <a class="nav-link <?= $current_page=='adoption_list.php'?'active':'' ?>" href="adoption_list.php">Adoptions</a>
        </li>


        <li class="nav-item">
          <a class="nav-link <?= $current_page=='services.php'?'active':'' ?>" href="services.php">Pet Services</a>
        </li>
<style>
/* Show dropdown on hover for Pet Services */
.navbar-nav .dropdown:hover .dropdown-menu {
  display: block;
  margin-top: 0;
}
</style>

        <li class="nav-item">
          <a class="nav-link <?= $current_page=='appointments.php'?'active':'' ?>" href="appointments.php">📅 Appointments</a>
        </li>



        <li class="nav-item">
          <a class="nav-link <?= $current_page=='feedback.php'?'active':'' ?>" href="feedback.php">Feedback</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $current_page=='settings.php'?'active':'' ?>" href="settings.php">Settings</a>
        </li>

        <!-- LOGOUT -->
        <li class="nav-item ms-lg-3">
          <a href="../auth/logout.php" class="btn logout-btn px-4 py-1">
            Logout
          </a>
        </li>

      </ul>
    </div>
  </div>
</nav>

<!-- ===== STYLES ===== -->
<style>
body{
  padding-top:76px;
}

/* NAVBAR */
.pet-navbar{
  background: linear-gradient(135deg, #0f172a, #1e293b);
  backdrop-filter: blur(14px);
  box-shadow: 0 10px 40px rgba(0,0,0,0.6);
  padding: 0.5rem 1rem;
  z-index: 1050;
}

/* make active item more prominent with full-color pill background */
.pet-navbar .nav-link.active {
  background: #3b82f6; /* blue */
  color: #fff !important;
  border-radius: 8px;
  padding: 0.5rem 0.75rem;
}
.pet-navbar .nav-link.active:hover {
  background: #2563eb;
}

/* LOGO */
.nav-logo{
  height:42px;
  width:auto;
  border-radius:10px;
}

/* BRAND TEXT */
.brand-text{
  display:flex;
  flex-direction:column;
  line-height:1;
}
.brand-text .title{
  color:#fff;
  font-size:1.15rem;
  font-weight:700;
}
.brand-text .role{
  color:#22c55e;
  font-size:0.75rem;
  font-weight:600;
}

/* LINKS */
.navbar-nav .nav-link{
  color:#c7d2fe;
  padding:0.4rem 0.9rem;
  font-weight:500;
  position:relative;
  transition:.3s;
}

/* HOVER UNDERLINE */
.navbar-nav .nav-link::after{
  content:'';
  position:absolute;
  left:50%;
  bottom:0;
  width:0;
  height:3px;
  background:#22c55e;
  transform:translateX(-50%);
  transition:.3s;
  border-radius:6px;
}
.navbar-nav .nav-link:hover::after,
.navbar-nav .nav-link.active::after{
  width:65%;
}

.navbar-nav .nav-link:hover,
.navbar-nav .nav-link.active{
  color:#fff;
}

/* DROPDOWN */
.glass-dropdown{
  background:rgba(15,23,42,0.98);
  border-radius:14px;
  border:1px solid rgba(255,255,255,0.1);
  box-shadow:0 20px 40px rgba(0,0,0,0.6);
}
.dropdown-item{
  color:#e0e7ff;
  padding:10px 16px;
}
.dropdown-item:hover{
  background:#22c55e;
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

/* TOGGLER */
.navbar-toggler{
  border:none;
}
.navbar-toggler-icon{
  filter:invert(1);
}

/* MOBILE */
@media(max-width:768px){
  .brand-text .role{display:none;}
}
</style>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
