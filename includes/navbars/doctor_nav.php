<!-- ===== MODERN GLASS GREEN VET NAVBAR ===== -->
<nav class="navbar navbar-expand-lg vet-navbar fixed-top">
  <div class="container-fluid px-4">

    <!-- BRAND WITH LOGO -->
    <a class="navbar-brand d-flex align-items-center gap-2" href="dashboard.php">
      <img src="../../assets/images/logo1.jpeg" alt="PetZone Logo" class="vet-logo">
      <div class="brand-text">
        <span class="brand-title">PetZone</span>
        <small class="brand-role">Veterinary Doctor</small>
      </div>
    </a>

    <!-- TOGGLE -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#vetNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- MENU -->
    <div class="collapse navbar-collapse" id="vetNav">
      <ul class="navbar-nav mx-auto gap-lg-2">

        <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='dashboard.php'?'active':'' ?>"
             href="dashboard.php">Dashboard</a>
        </li>

        <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='consultation.php'?'active':'' ?>"
             href="consultation.php">Consultation</a>
        </li>

        <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='appointments.php'?'active':'' ?>"
             href="appointments.php">📅 Appointments</a>
        </li>

        <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='add_vaccination.php'?'active':'' ?>"
             href="add_vaccination.php">Add Vaccination</a>
        </li>

      </ul>

      <!-- RIGHT SIDE -->
      <div class="d-flex align-items-center gap-3">
        <span class="vet-user">
          👨‍⚕️ <?= $_SESSION['name'] ?? 'Veterinary' ?>
        </span>
        <a href="../auth/logout.php" class="btn vet-logout-btn">
          Logout
        </a>
      </div>
    </div>
  </div>
</nav>

<!-- ===== ICONS ===== -->
<!-- Bootstrap Icons loaded in shared header -->

<style>
body{
  padding-top:80px;
}

/* ===== NAVBAR BASE ===== */
.vet-navbar{
  background: linear-gradient(135deg,#0f9b6c,#1fc8a6);
  backdrop-filter: blur(14px);
  box-shadow: 0 8px 30px rgba(0,0,0,0.3);
  padding: 0.65rem 0;
  z-index: 999;
}

/* LOGO */
.vet-logo{
  height:44px;
  width:auto;
  border-radius:10px;
  box-shadow:0 4px 12px rgba(0,0,0,0.3);
}

/* BRAND TEXT */
.brand-text{
  display:flex;
  flex-direction:column;
  line-height:1;
}
.brand-title{
  font-size:1.25rem;
  font-weight:700;
  color:#fff;
}
.brand-role{
  font-size:.75rem;
  font-weight:600;
  color:#eafff6;
  letter-spacing:.5px;
}

/* LINKS */
.vet-navbar .nav-link{
  color: rgba(255,255,255,0.9);
  font-weight: 500;
  padding: 0.45rem 1rem;
  border-radius: 25px;
  transition: all .35s ease;
}

.vet-navbar .nav-link:hover{
  background: rgba(255,255,255,0.18);
  color: #fff;
  transform: translateY(-1px);
}

.vet-navbar .nav-link.active{
  background: #ffffff;
  color: #0f9b6c;
  font-weight: 600;
  box-shadow: 0 4px 14px rgba(255,255,255,0.45);
}

/* USER */
.vet-user{
  color:#ffffff;
  font-size:.9rem;
  opacity:.95;
}

/* LOGOUT */
.vet-logout-btn{
  background:#ffffff;
  color:#0f9b6c;
  border-radius:30px;
  padding:.4rem 1.2rem;
  font-weight:600;
  transition:.35s;
}
.vet-logout-btn:hover{
  background:#0b6e4f;
  color:#fff;
  box-shadow:0 0 18px rgba(11,110,79,.8);
}

/* TOGGLE */
.navbar-toggler{
  border:none;
}
.navbar-toggler-icon{
  filter:invert(1);
}

/* MOBILE */
@media(max-width:991px){
  .vet-user{display:none;}
  .brand-role{display:none;}
}
</style>

<!-- Bootstrap JS loaded in shared footer -->
