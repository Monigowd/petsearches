<?php
include __DIR__ . '/../../config/db.php';
include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/admin_theme.php';

/* Handle block / unblock */

// Handle block
if (isset($_GET['toggle'])) {
  $doc_id = (int)$_GET['toggle'];
  $conn->query("UPDATE provider_doctors SET status = IF(status='active','blocked','active') WHERE id = $doc_id");
  header("Location: doctors.php");
  exit;
}

// Handle delete
if (isset($_GET['remove'])) {
  $doc_id = (int)$_GET['remove'];
  // Delete doctor photo if exists
  $stmt = $conn->prepare("SELECT photo FROM provider_doctors WHERE id=?");
  $stmt->execute([$doc_id]);
  $doc = $stmt->fetch(PDO::FETCH_ASSOC);
  if ($doc && !empty($doc['photo']) && file_exists("../../uploads/doctors/" . $doc['photo'])) {
    unlink("../../uploads/doctors/" . $doc['photo']);
  }
  $conn->query("DELETE FROM provider_doctors WHERE id = $doc_id");
  header("Location: doctors.php");
  exit;
}

/* Handle search (support POST from form and GET from links) */
$search = '';
if (isset($_POST['search'])) {
    $search = trim($_POST['search']);
} elseif (isset($_GET['search'])) {
    // allow redirect from provider links
    $search = trim($_GET['search']);
}

$query = "SELECT * FROM provider_doctors ORDER BY id DESC";
if (!empty($search)) {
  $query = "SELECT * FROM provider_doctors WHERE name LIKE :search OR specialization LIKE :search OR email LIKE :search ORDER BY id DESC";
  $stmt = $conn->prepare($query);
  $stmt->execute([':search' => '%' . $search . '%']);
} else {
  $stmt = $conn->prepare($query);
  $stmt->execute();
}
$doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<div class="doctor-wrapper">

  <!-- HEADER BAR -->
  <div class="doctor-header">
    <div>
      <h4>👨‍⚕️ Doctor Management</h4>
      <span>Home / Doctors</span>
    </div>

    <div class="header-actions">
      <form method="POST" style="display: flex; gap: 10px; width: 100%;">
        <input type="text" name="search" placeholder="Search Doctors" value="<?= htmlspecialchars($search) ?>" style="flex: 1;">
        <button type="submit" class="add-btn" style="background: #667eea;">Search</button>
        <?php if (!empty($search)): ?>
          <a href="doctors.php" class="add-btn" style="background: #ff6b6b; text-decoration: none; display: flex; align-items: center;">Clear</a>
        <?php endif; ?>
      </form>
    </div>
  </div>

  <!-- TABLE CARD -->
  <div class="doctor-card">
    <table class="doctor-table">
      <thead>
        <tr>
          <th style="width: 60px;">S.No</th>
          <th style="width: 200px;">Doctor Name</th>
          <th style="width: 180px;">Qualification</th>
          <th style="width: 180px;">Specialization</th>
          <th style="width: 120px;">Experience</th>
          <th style="width: 120px;">Phone</th>
          <th style="width: 200px;">Email</th>
          <th style="width: 100px;">Status</th>
          <th style="width: 140px;">Actions</th>
        </tr>
      </thead>

      <tbody>
        <?php
        $slno = 1;
        foreach ($doctors as $d):
        ?>
        <tr>
          <td style="font-weight: 700; color: #667eea;"><?= $slno++ ?></td>
          <td>
            <div class="doctor-info">
              <div class="avatar">
                <i class="bi bi-person-badge"></i>
              </div>
              <div>
                <span class="doctor-name"><?= htmlspecialchars($d['name']) ?></span>
              </div>
            </div>
          </td>
          <td><?= htmlspecialchars($d['qualification'] ?? 'N/A') ?></td>
          <td><?= htmlspecialchars($d['specialization'] ?? 'General') ?></td>
          <td><?= htmlspecialchars($d['experience'] ? $d['experience'] . ' years' : 'N/A') ?></td>
          <td><?= htmlspecialchars($d['phone'] ?? 'N/A') ?></td>
          <td><?= htmlspecialchars($d['email'] ?? 'N/A') ?></td>
          <td>
            <?php if (($d['status'] ?? 'active') == 'active'): ?>
              <span class="badge active">✓ Active</span>
            <?php else: ?>
              <span class="badge blocked">✕ Blocked</span>
            <?php endif; ?>
          </td>
          <td>
            <div class="action-buttons">
              <a href="?toggle=<?= $d['id'] ?>"
                 class="action-btn <?= ($d['status'] ?? 'active') == 'active' ? 'block' : 'unblock' ?>"
                 title="<?= ($d['status'] ?? 'active') == 'active' ? 'Block' : 'Unblock' ?> Doctor">
                 <i class="bi bi-<?= ($d['status'] ?? 'active') == 'active' ? 'slash-circle' : 'check-circle' ?>"></i>
              </a>
              <a href="?remove=<?= $d['id'] ?>"
                 class="action-btn remove"
                 onclick="return confirm('Are you sure you want to remove this doctor? This action cannot be undone.')"
                 title="Remove Doctor">
                 <i class="bi bi-trash"></i>
              </a>
            </div>
          </td>

        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <?php if (count($doctors) == 0): ?>
      <div class="no-doctors">
        <i class="bi bi-person-x"></i>
        <h3>No Doctors Found</h3>
        <p>No doctors match your search criteria.</p>
        <?php if (!empty($search)): ?>
          <a href="doctors.php" class="clear-search">Clear Search</a>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>

</div>

<style>

/* GOOGLE FONTS */
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap');

* {
  font-family: 'Poppins', sans-serif;
}

/* BACKGROUND */
body {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 25%, #f093fb 50%, #4facfe 75%, #00f2fe 100%);
  background-size: 400% 400%;
  animation: gradientShift 8s ease infinite;
  min-height: 100vh;
}

@keyframes gradientShift {
  0% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}

/* WRAPPER */
.doctor-wrapper {
  padding: 50px 20px;
  max-width: 1400px;
  margin: 0 auto;
}

/* HEADER */
.doctor-header {
  background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #d946ef 100%);
  color: #fff;
  padding: 40px 45px;
  border-radius: 20px 20px 0 0;
  display: flex;
  justify-content: space-between;
  align-items: center;
  box-shadow: 0 20px 60px rgba(99, 102, 241, 0.35), 0 0 1px rgba(0, 0, 0, 0.1);
  margin-bottom: 0;
  backdrop-filter: blur(10px);
  position: relative;
  overflow: hidden;
}

.doctor-header::before {
  content: '';
  position: absolute;
  top: -50%;
  right: -10%;
  width: 300px;
  height: 300px;
  background: rgba(255, 255, 255, 0.1);
  border-radius: 50%;
  filter: blur(40px);
}

.doctor-header::after {
  content: '';
  position: absolute;
  bottom: -30%;
  left: -5%;
  width: 250px;
  height: 250px;
  background: rgba(255, 255, 255, 0.08);
  border-radius: 50%;
  filter: blur(40px);
}

.doctor-header h4 {
  margin: 0;
  font-weight: 800;
  font-size: 2rem;
  letter-spacing: -1px;
  position: relative;
  z-index: 2;
  text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.doctor-header span {
  font-size: 0.95rem;
  opacity: 0.95;
  font-weight: 500;
  position: relative;
  z-index: 2;
}

.header-actions {
  display: flex;
  gap: 12px;
  align-items: center;
  flex: 1;
  max-width: 650px;
  position: relative;
  z-index: 3;
}

.header-actions input {
  flex: 1;
  padding: 14px 22px;
  border-radius: 12px;
  border: 2px solid transparent;
  outline: none;
  font-size: 0.95rem;
  background: rgba(255, 255, 255, 0.98);
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12), inset 0 1px 3px rgba(0, 0, 0, 0.05);
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  font-weight: 600;
}

.header-actions input:focus {
  background: #ffffff;
  box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15), inset 0 1px 3px rgba(0, 0, 0, 0.05);
  border-color: rgba(255, 255, 255, 0.3);
  transform: translateY(-2px);
}

.header-actions input::placeholder {
  color: #a0a0a0;
  font-weight: 500;
}

.add-btn {
  background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
  color: #fff;
  border: none;
  padding: 14px 28px;
  border-radius: 12px;
  font-weight: 700;
  cursor: pointer;
  font-size: 0.95rem;
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  box-shadow: 0 8px 25px rgba(251, 191, 36, 0.3);
  white-space: nowrap;
  text-transform: uppercase;
  letter-spacing: 0.8px;
}

.add-btn:hover {
  transform: translateY(-3px);
  box-shadow: 0 12px 40px rgba(251, 191, 36, 0.4);
}

.add-btn:active {
  transform: translateY(-1px);
}

/* CARD */
.doctor-card {
  background: rgba(255, 255, 255, 0.98);
  padding: 35px;
  border-radius: 0 0 20px 20px;
  box-shadow: 0 25px 60px rgba(0, 0, 0, 0.1);
  overflow-x: auto;
  backdrop-filter: blur(10px);
}

/* TABLE */
.doctor-table {
  width: 100%;
  border-collapse: collapse;
}

.doctor-table thead {
  background: linear-gradient(90deg, #f8fafc 0%, #f1f5f9 100%);
  border-bottom: 3px solid #e2e8f0;
}

.doctor-table th {
  padding: 18px 20px;
  text-align: left;
  font-size: 0.85rem;
  text-transform: uppercase;
  color: #475569;
  font-weight: 700;
  letter-spacing: 1px;
}

.doctor-table td {
  padding: 18px 20px;
  border-bottom: 1px solid #e2e8f0;
}

.doctor-table tbody tr {
  transition: all 0.3s ease;
}

.doctor-table tbody tr:hover {
  background: linear-gradient(90deg, rgba(99, 102, 241, 0.04) 0%, rgba(139, 92, 246, 0.04) 100%);
  box-shadow: inset 0 0 0 1 rgba(99, 102, 241, 0.1);
  transform: scale(1.01);
}

/* DOCTOR INFO */
.doctor-info {
  display: flex;
  align-items: center;
  gap: 14px;
}

.avatar {
  width: 48px;
  height: 48px;
  border-radius: 12px;
  background: linear-gradient(135deg, #10b981 0%, #059669 100%);
  color: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.2rem;
  box-shadow: 0 6px 20px rgba(16, 185, 129, 0.35);
  position: relative;
  overflow: hidden;
}

.avatar::before {
  content: '';
  position: absolute;
  top: -50%;
  left: -50%;
  width: 200%;
  height: 200%;
  background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1));
  animation: shimmer 3s infinite;
}

@keyframes shimmer {
  0% { transform: translate(-100%, -100%); }
  100% { transform: translate(100%, 100%); }
}

.doctor-name {
  font-weight: 700;
  color: #1e293b;
  font-size: 0.95rem;
  display: block;
}

.qualification {
  font-size: 0.8rem;
  color: #64748b;
  font-weight: 500;
}

/* BADGES */
.badge {
  padding: 8px 16px;
  border-radius: 10px;
  font-size: 0.75rem;
  font-weight: 700;
  display: inline-block;
  text-transform: uppercase;
  letter-spacing: 0.8px;
  border: 0;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.badge.active {
  background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
  color: #065f46;
}

.badge.blocked {
  background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
  color: #991b1b;
}

/* ACTION BUTTONS */
.action-buttons {
  display: flex;
  gap: 8px;
}

.action-btn {
  padding: 10px 14px;
  border-radius: 10px;
  text-decoration: none;
  font-size: 0.8rem;
  font-weight: 700;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  text-transform: uppercase;
  letter-spacing: 0.8px;
  border: none;
  cursor: pointer;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  width: 40px;
  height: 40px;
}

.action-btn.block {
  background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
  color: #991b1b;
}

.action-btn.block:hover {
  transform: translateY(-3px);
  box-shadow: 0 8px 20px rgba(153, 27, 27, 0.3);
  background: linear-gradient(135deg, #fecaca 0%, #fca5a5 100%);
}

.action-btn.unblock {
  background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
  color: #065f46;
}

.action-btn.unblock:hover {
  transform: translateY(-3px);
  box-shadow: 0 8px 20px rgba(6, 95, 70, 0.3);
  background: linear-gradient(135deg, #a7f3d0 0%, #86efac 100%);
}

.action-btn.remove {
  background: linear-gradient(135deg, #f87171 0%, #ef4444 100%);
  color: #fff;
}

.action-btn.remove:hover {
  transform: translateY(-3px);
  box-shadow: 0 8px 20px rgba(239, 68, 68, 0.3);
  background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
}

/* EMPTY STATE */
.no-doctors {
  text-align: center;
  padding: 80px 20px;
  color: #64748b;
}

.no-doctors i {
  font-size: 4rem;
  margin-bottom: 20px;
  opacity: 0.5;
  color: #94a3b8;
}

.no-doctors h3 {
  margin: 0 0 10px 0;
  font-size: 1.5rem;
  font-weight: 600;
}

.no-doctors p {
  margin: 0 0 20px 0;
  font-size: 1rem;
}

.clear-search {
  display: inline-block;
  padding: 12px 24px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: #fff;
  text-decoration: none;
  border-radius: 8px;
  font-weight: 600;
  transition: all 0.3s ease;
}

.clear-search:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
}

/* RESPONSIVE */
@media (max-width: 768px) {
  .doctor-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 25px;
    padding: 30px;
    border-radius: 15px 15px 0 0;
  }

  .doctor-header h4 {
    font-size: 1.5rem;
  }

  .header-actions {
    width: 100%;
    flex-direction: column;
  }

  .header-actions input,
  .add-btn {
    width: 100%;
  }

  .doctor-wrapper {
    padding: 20px 10px;
  }

  .doctor-card {
    padding: 20px;
  }

  .doctor-table th,
  .doctor-table td {
    padding: 14px 10px;
    font-size: 0.85rem;
  }

  .avatar {
    width: 42px;
    height: 42px;
    font-size: 1rem;
  }

  .action-buttons {
    flex-direction: column;
    gap: 6px;
  }

  .action-btn {
    width: 100%;
    padding: 12px;
  }

  body {
    min-height: auto;
  }
}

</style>

<?php include __DIR__ . '/../../includes/footer.php'; ?>