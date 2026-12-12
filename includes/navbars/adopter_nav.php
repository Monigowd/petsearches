<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!-- ===== PET ADOPTER NAVBAR ===== -->
<nav class="navbar navbar-expand-lg pet-navbar fixed-top">
  <div class="container-fluid">

    <!-- BRAND WITH LOGO -->
    <a class="navbar-brand d-flex align-items-center gap-2" href="home.php">
      <img src="../../assets/images/logo1.jpeg" alt="PetZone Logo" class="nav-logo">
      <div class="brand-text">
        <span class="title">PetZone</span>
        <small class="role">Pet Adopter</small>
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
          <a class="nav-link <?= $current_page=='home.php'?'active':'' ?>" href="home.php">
            Home
          </a>
        </li>


        <li class="nav-item">
          <a class="nav-link <?= $current_page=='pets.php'?'active':'' ?>" href="pets.php">
            My Pets
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link <?= $current_page=='my_requests.php'?'active':'' ?>" href="my_requests.php">
            My Requests
          </a>
        </li>




        <li class="nav-item">
          <a class="nav-link <?= $current_page=='appointments.php'?'active':'' ?>" href="appointments.php">
            Appointments
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $current_page=='doctors.php'?'active':'' ?>" href="doctors.php">
            Doctors
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $current_page=='favorites.php'?'active':'' ?>" href="favorites.php">
            Favorites
          </a>
        </li>

        <!-- Messages link removed per request -->

        <li class="nav-item">
          <a class="nav-link <?= $current_page=='profile.php'?'active':'' ?>" href="profile.php">
            Profile
          </a>
        </li>

        <!-- Services dropdown removed -->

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
body{ padding-top:76px; }

/* NAVBAR */
.pet-navbar{
  background: linear-gradient(135deg, rgba(15,20,35,0.95), rgba(30,35,70,0.95));
  backdrop-filter: blur(14px);
  box-shadow: 0 10px 40px rgba(0,0,0,0.35);
  padding: 0.5rem 1rem;
  z-index: 1050;
}

/* LOGO */
.nav-logo{
  height:42px;
  width:auto;
  border-radius:10px;
  line-height:1;
}

/* BRAND TEXT */
.brand-text{ display:flex; flex-direction:column; line-height:1; }
.brand-text .title{ color:#fff; font-size:1.15rem; font-weight:700; }
.brand-text .role{ color:#c7d2fe; font-size:0.75rem; font-weight:600; }

/* LINKS */
.navbar-nav .nav-link{
  color:#dbeafe;
  padding:0.35rem 0.9rem;
  font-weight:500;
  position:relative;
  transition:.3s;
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
  transition:.3s;
  border-radius:6px;
}
.navbar-nav .nav-link:hover::after,
.navbar-nav .nav-link.active::after{
  width:65%;
}

.navbar-nav .nav-link.active,
.navbar-nav .nav-link:hover{
  color:#fff;
}

/* DROPDOWN */
.glass-dropdown{
  background:rgba(20,25,45,0.97);
  border-radius:14px;
  border:1px solid rgba(255,255,255,0.1);
  box-shadow:0 20px 40px rgba(0,0,0,0.6);
}
.dropdown-item{
  color:#e0e7ff;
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

<!-- Bootstrap Icons loaded in shared header -->
