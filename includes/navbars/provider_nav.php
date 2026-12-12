<nav class="navbar navbar-expand-lg navbar-dark py-3 glass-navbar">
  <div class="container-fluid">

    <!-- BRAND WITH LOGO -->
    <a class="navbar-brand d-flex align-items-center fw-bold text-white gap-2 glass-brand"
       href="dashboard.php">
      <img src="../../assets/images/logo1.jpeg" alt="PetZone Logo" class="nav-logo">
      <div class="brand-text">
        <span class="brand-title">PetZone</span>
        <small class="brand-role">Service Provider</small>
      </div>
    </a>

    <!-- TOGGLE -->
    <button class="navbar-toggler glass-toggler border-0" type="button"
            data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- MENU -->
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">

        <li class="nav-item">
          <a class="nav-link glass-link" href="dashboard.php">Dashboard</a>
        </li>

        <li class="nav-item">
          <a class="nav-link glass-link" href="services.php">My Services</a>
        </li>

        <li class="nav-item">
          <a class="nav-link glass-link" href="doctors.php">Doctors</a>
        </li>

        <li class="nav-item">
          <a class="nav-link glass-link" href="appointments.php">Appointments</a>
        </li>


        <!-- Pet Items option removed -->
        <li class="nav-item">
          <a class="nav-link glass-link" href="view_service_requests.php">Service Requests</a>
        </li>

      </ul>

      <a href="../auth/logout.php"
         class="btn glass-btn fw-bold px-4 py-2">
        Logout
      </a>
    </div>
  </div>
</nav>

<style>
body{
  padding-top:0 !important;
}

/* GLASSMORPHISM NAVBAR */
.glass-navbar {
  background: rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(20px);
  -webkit-backdrop-filter: blur(20px);
  border-radius: 0 0 25px 25px;
  box-shadow:
    0 8px 32px rgba(0, 0, 0, 0.1),
    inset 0 1px 0 rgba(255, 255, 255, 0.2);
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  z-index: 1030;
  transition: all 0.3s ease;
}

/* MIRROR EFFECT GRADIENT OVERLAY */
.glass-navbar::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: linear-gradient(
    135deg,
    rgba(255, 255, 255, 0.1) 0%,
    rgba(255, 255, 255, 0.05) 25%,
    rgba(255, 255, 255, 0.1) 50%,
    rgba(255, 255, 255, 0.05) 75%,
    rgba(255, 255, 255, 0.1) 100%
  );
  border-radius: 0 0 25px 25px;
  pointer-events: none;
}

/* LOGO */
.nav-logo{
  height:44px;
  width:auto;
  border-radius:12px;
  box-shadow:0 4px 15px rgba(0,0,0,0.2);
  transition: transform 0.3s ease;
}

.nav-logo:hover {
  transform: scale(1.05);
}

/* BRAND TEXT */
.brand-text{
  display:flex;
  flex-direction:column;
  line-height:1;
}
.brand-title{
  font-size:1.2rem;
  font-weight:700;
  color:#fff;
  text-shadow: 0 2px 4px rgba(0,0,0,0.3);
}
.brand-role{
  font-size:.75rem;
  font-weight:600;
  color:#fff3e0;
  letter-spacing:.4px;
  opacity: 0.9;
}

/* GLASS LINKS */
.nav-link.glass-link {
  position: relative;
  color: rgba(255, 255, 255, 0.9) !important;
  font-weight: 500;
  margin: 0 0.5rem;
  padding: 0.5rem 1rem;
  border-radius: 15px;
  transition: all 0.3s ease;
  text-shadow: 0 1px 2px rgba(0,0,0,0.3);
}

.nav-link.glass-link::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: linear-gradient(
    135deg,
    rgba(255, 255, 255, 0.1),
    rgba(255, 255, 255, 0.05)
  );
  border-radius: 15px;
  opacity: 0;
  transition: opacity 0.3s ease;
}

.nav-link.glass-link:hover::before {
  opacity: 1;
}

.nav-link.glass-link:hover {
  color: #fff !important;
  transform: translateY(-2px);
  text-shadow: 0 2px 8px rgba(255,255,255,0.5);
  box-shadow: 0 4px 20px rgba(255,255,255,0.2);
}

/* ACTIVE LINK GLOW */
.nav-link.glass-link.active {
  background: rgba(255, 255, 255, 0.15);
  box-shadow: 0 0 20px rgba(255,255,255,0.3);
}

/* GLASS BUTTON */
.btn.glass-btn {
  background: rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.3);
  color: white;
  border-radius: 25px;
  transition: all 0.3s ease;
  text-shadow: 0 1px 2px rgba(0,0,0,0.3);
  position: relative;
  overflow: hidden;
}

.btn.glass-btn::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(
    90deg,
    transparent,
    rgba(255, 255, 255, 0.2),
    transparent
  );
  transition: left 0.5s ease;
}

.btn.glass-btn:hover::before {
  left: 100%;
}

.btn.glass-btn:hover {
  background: rgba(255, 255, 255, 0.2);
  transform: translateY(-2px) scale(1.05);
  box-shadow:
    0 8px 25px rgba(255,255,255,0.3),
    0 0 30px rgba(255,255,255,0.2);
  border-color: rgba(255, 255, 255, 0.5);
}

/* GLASS TOGGLER */
.glass-toggler {
  background: rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.2);
  border-radius: 10px;
  transition: all 0.3s ease;
}

.glass-toggler:hover {
  background: rgba(255, 255, 255, 0.2);
  box-shadow: 0 0 15px rgba(255,255,255,0.3);
}

/* MOBILE RESPONSIVE */
@media(max-width:768px){
  .brand-role{
    display:none;
  }
  .glass-navbar {
    border-radius: 0 0 20px 20px;
  }
  .glass-navbar::before {
    border-radius: 0 0 20px 20px;
  }
}
</style>
