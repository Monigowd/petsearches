<?php
session_start();
// ensure only admins access this page
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

include __DIR__ . '/../../config/db.php';
include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/admin_theme.php';

// Load current settings
$settings = [];
$stmt = $conn->prepare("SELECT setting_key, setting_value FROM settings");
$stmt->execute();
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

// Default values
$primaryColor = $settings['primary_color'] ?? '#007bff';
$backgroundTheme = $settings['background_theme'] ?? 'light';

$primaryColorRgb = hexToRgb($primaryColor);

/* ================= COUNTS ================= */


$petCount = $conn->query("SELECT COUNT(*) FROM pets")->fetchColumn();
$counts = [
  'Users'        => $conn->query("SELECT COUNT(*) FROM users")->fetchColumn(),
  'Pets'         => $petCount,
  'Appointments' => $conn->query("SELECT COUNT(*) FROM appointments")->fetchColumn(),
  'Doctors'      => $conn->query("SELECT COUNT(*) FROM provider_doctors")->fetchColumn(),
  'Providers'    => $conn->query("SELECT COUNT(*) FROM services")->fetchColumn()
];

/* ================= GRAPH DATA ================= */
function monthlyData($conn, $table){
  return array_column(
    $conn->query("
      SELECT MONTH(created_at) m, COUNT(*) t
      FROM $table
      GROUP BY MONTH(created_at)
      ORDER BY m
    ")->fetchAll(PDO::FETCH_ASSOC),
    't'
  );
}

$graphData = [
  'Users'        => monthlyData($conn,'users'),
  //'Pets'         => monthlyData($conn,'pets'),
  'Appointments' => monthlyData($conn,'appointments'),
  'Doctors'      => monthlyData($conn,'consultations'),
  'Providers'    => monthlyData($conn,'services')
];

/* ================= LINKS FOR STAT CARDS ================= */
$links = [
  'Users'        => 'users.php',
  'Pets'         => '../owner/my_pets.php',
  'Appointments' => 'appointments.php',
  'Doctors'      => 'doctors.php',
  'Providers'    => 'services.php'
];
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="admin-dashboard-layout <?= $backgroundTheme == 'dark' ? 'dark-mode' : '' ?>">
  <aside class="admin-sidebar">
    <div class="sidebar-header">ProAdmin</div>
    <nav>
      <ul>
        <li class="active">
          <a href="dashboard.php"><i class="bi bi-speedometer2"></i> <span>Dashboard</span></a>
        </li>
        <li>
          <a href="services.php"><i class="bi bi-briefcase"></i> <span>Services</span></a>
        </li>
        <li>
          <a href="reports.php"><i class="bi bi-bar-chart"></i> <span>Reports</span></a>
        </li>
        <li>
          <a href="feedback.php"><i class="bi bi-chat-dots"></i> <span>Feedback</span></a>
        </li>
        <li>
          <a href="settings.php"><i class="bi bi-gear"></i> <span>Settings</span></a>
        </li>
      </ul>
    </nav>
  </aside>
  <main class="admin-main-content" style="margin-left:260px;width:calc(100vw - 260px);min-width:0;box-sizing:border-box;position:relative;margin-top:90px;margin-left:260px;">
    <div class="topbar" style="margin-left: 20px;">
      <div>
        <h2 class="page-title" style="margin-left: 20px;">Dashboard Overview</h2>
        <span class="page-sub" style="margin-left: 20px;">System analytics & statistics</span>
      </div>
      <div class="top-actions"></div>
    </div>
    <div class="dashboard-content-wrapper mt-4">
      <div class="row g-4">
        <?php foreach ($counts as $name=>$count): ?>
          <div class="col-xl-3 col-md-6">
            <?php if (isset($links[$name])): ?>
              <a href="<?= $links[$name] ?>" style="text-decoration: none; color: inherit;">
            <?php endif; ?>
            <div class="stat-box">
              <div>
                <span class="stat-label"><?= $name ?></span>
                <h3 class="stat-number"><?= $count ?></h3>
                <span class="stat-growth">Live data</span>
              </div>
              <div class="stat-icon">
                <i class="bi bi-graph-up"></i>
              </div>
            </div>
            <?php if (isset($links[$name])): ?>
              </a>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="dashboard-content-wrapper mt-5">
      <div class="row g-4">
        <div class="col-lg-4">
          <div class="chart-card">
            <h5>Overall Distribution</h5>
            <canvas id="pieChart"></canvas>
          </div>
        </div>
        <div class="col-lg-8">
          <div class="chart-card">
            <h5 id="lineTitle">Users Monthly</h5>
            <canvas id="lineChart"></canvas>
          </div>
        </div>
      </div>
    </div>
  </main>
</div>

<style>
.dashboard-content-wrapper {
  width: 100%;
  max-width: none;
  margin-left: 0;
  margin-right: 0;
  padding-left: 0;
  padding-right: 0;
  background: #fff !important;
}
@media (max-width: 1200px) {
  .admin-main-content {
    padding-left: 8px;
    padding-right: 8px;
  }
  .dashboard-content-wrapper {
    padding-left: 0;
    padding-right: 0;
  }
}
@media (max-width: 768px) {
  .admin-sidebar {
    width: 60px;
    min-width: 60px;
  }
  .admin-main-content {
    margin-left: 60px;
    padding-left: 4px;
    padding-right: 4px;
  }
}
.admin-dashboard-layout {
  display: flex;
  min-height: 100vh;
  background: #fff !important;
}
.admin-sidebar {
  width: 260px;
  min-width: 260px;
  max-width: 260px;
  background: #fff !important;
  color: #222 !important;
  position: fixed;
  left: 0;
  top: 0;
  bottom: 0;
  z-index: 100;
  display: flex;
  flex-direction: column;
  align-items: stretch;
  box-shadow: 2px 0 16px rgba(0,0,0,0.07);
}
.sidebar-header {
  font-size: 2rem;
  font-weight: 700;
  padding: 32px 0 24px 32px;
  letter-spacing: 1px;
  background: #fff !important;
  color: #222 !important;
  border-bottom: 1px solid #eee;
}
.admin-sidebar nav ul {
  list-style: none;
  margin: 0;
  padding: 0;
}
.admin-sidebar nav ul li {
  margin: 0;
}
.admin-sidebar nav ul li a {
  display: flex;
  align-items: center;
  padding: 18px 32px;
  color: #222 !important;
  font-size: 1.15rem;
  text-decoration: none;
  transition: background 0.2s, color 0.2s;
  border-left: 4px solid transparent;
}
.admin-sidebar nav ul li a i {
  font-size: 1.4rem;
  margin-right: 16px;
}
.admin-sidebar nav ul li a:hover,
  background: #f5f5f5 !important;
  color: #222 !important;
  border-left: 4px solid #007bff;
}
.admin-main-content {
  margin-left: 260px;
  flex: 1;
  padding: 0 !important;
  background: #fff !important;
  min-height: 100vh;
  margin-top: 70px !important;
  overflow: visible;
  width: calc(100vw - 260px);
  max-width: 100vw;
  box-sizing: border-box;
}
body {
  margin: 0 !important;
  padding: 0 !important;
  background: #fff !important;
}
html {
  margin: 0 !important;
  padding: 0 !important;
  background: #fff !important;
}
}
.topbar {
  display: flex;
  justify-content: space-between;
  align-items: flex-end;
  margin-bottom: 32px;
  min-height: 80px;
  padding-top: 32px;
  overflow: visible;
}
.page-title {
  font-size: 2.2rem;
  font-weight: 700;
  margin-bottom: 0.5rem;
  color: var(--primary-color);
  padding-top: 8px;
  padding-bottom: 8px;
  overflow: visible;
}
.page-sub {
  font-size: 1.1rem;
  color: #64748B;
}
.stat-box {
  background: var(--card-bg);
  padding: 25px;
  border-radius: 16px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  box-shadow: 0 12px 30px rgba(0,0,0,.05);
}
.stat-label {
  font-size: .85rem;
  color: #64748B;
}
.stat-number {
  font-size: 2rem;
  font-weight: 800;
  color: var(--text-color);
}
.stat-growth {
  font-size: .75rem;
  color: #2563EB;
}
.stat-icon {
  width: 55px;
  height: 55px;
  border-radius: 12px;
  background: #2563EB;
  color: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
}
.chart-card {
  background: var(--card-bg);
  padding: 25px;
  border-radius: 16px;
  box-shadow: 0 12px 30px rgba(0,0,0,.05);
}
.dark-mode .admin-sidebar {
  background: #000;
}
.dark-mode .admin-main-content {
  background: #1a1a1a;
}
.dark-mode .stat-box,
.dark-mode .chart-card {
  background: #2d2d2d;
}
</style>

<script>
const labels = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
const monthlyData = <?= json_encode($graphData) ?>;
const pieLabels   = <?= json_encode(array_keys($counts)) ?>.filter(l => l !== 'Birds');
const pieValues   = Object.entries(<?= json_encode($counts) ?>).filter(([k]) => k !== 'Birds').map(([,v]) => v);

let lineChart;

function drawLine(type){
  document.getElementById('lineTitle').innerText = type + ' Monthly';
  if(lineChart) lineChart.destroy();

  lineChart = new Chart(document.getElementById('lineChart'),{
    type:'line',
    data:{
      labels:labels,
      datasets:[{
        data:monthlyData[type],
        borderColor:'#2563EB',
        backgroundColor:'rgba(37,99,235,.2)',
        fill:true,
        tension:.4
      }]
    },
    options:{plugins:{legend:{display:false}},scales:{y:{beginAtZero:true}}}
  });
}

new Chart(document.getElementById('pieChart'),{
  type:'pie',
  data:{
    labels:pieLabels,
    datasets:[{
      data:pieValues,
      backgroundColor:['#2563EB','#22C55E','#F59E0B','#8B5CF6','#38BDF8']
    }]
  },
  options:{
    onClick:(e,el)=>{
      if(el.length){
        drawLine(pieLabels[el[0].index]);
      }
    }
  }
});

drawLine('Users');
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
