<?php
include __DIR__ . '/../../config/db.php';
include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/admin_theme.php';

/* FETCH REPORTS WITH USER INFO */
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'all';
$type_filter = isset($_GET['type']) ? $_GET['type'] : 'all';

$sql = "
    SELECT
        r.report_id,
        r.user_id,
        r.report_type,
        r.subject,
        r.message,
        r.status,
        r.priority,
        r.created_at,
        r.updated_at,
        u.full_name,
        u.email,
        u.role
    FROM reports r
    JOIN users u ON r.user_id = u.user_id
";

$conditions = [];
$params = [];

if ($status_filter !== 'all') {
    $conditions[] = "r.status = ?";
    $params[] = $status_filter;
}

if ($type_filter !== 'all') {
    $conditions[] = "r.report_type = ?";
    $params[] = $type_filter;
}

if (!empty($conditions)) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}

$sql .= " ORDER BY
    CASE r.priority
        WHEN 'urgent' THEN 1
        WHEN 'high' THEN 2
        WHEN 'medium' THEN 3
        WHEN 'low' THEN 4
    END,
    r.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get report counts for badges
$report_counts = $conn->query("
    SELECT
        COUNT(*) as total,
        SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
        SUM(CASE WHEN status = 'investigating' THEN 1 ELSE 0 END) as investigating,
        SUM(CASE WHEN status = 'resolved' THEN 1 ELSE 0 END) as resolved,
        SUM(CASE WHEN priority = 'urgent' THEN 1 ELSE 0 END) as urgent
    FROM reports
")->fetch(PDO::FETCH_ASSOC);
?>

<!-- Font Awesome (icons) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
/* ===== PREMIUM REPORTS STYLES ===== */
html, body{
  margin:0;
  padding:0;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background: var(--main-bg);
  color: var(--text-color);
}

*{
  box-sizing: border-box;
}

.sidebar{
  position:fixed;
  left:0;
  top:0;
  height:100vh;
  width:250px;
  background: var(--sidebar-bg);
  color:#fff;
  padding:20px 0;
  box-shadow: 2px 0 10px rgba(0,0,0,0.1);
  z-index:1000;
}

.sidebar ul{
  list-style:none;
  padding:0;
  margin:0;
}

.sidebar ul li{
  padding:0;
}

.sidebar ul li a{
  display:block;
  padding:15px 30px;
  color:#fff;
  text-decoration:none;
  transition: all 0.3s ease;
  border-left:4px solid transparent;
}

.sidebar ul li a:hover,
.sidebar ul li a.active{
  background: rgba(255,255,255,0.1);
  border-left-color: var(--primary-color);
  color:#fff;
}

.sidebar ul li a i{
  margin-right:10px;
}

.main{
  flex:1;
  background: var(--main-bg);
  padding:20px;
  overflow-y:auto;
}

.topbar{
  display:flex;
  justify-content:space-between;
  align-items:center;
  background: var(--card-bg);
  padding:20px 30px;
  border-radius:12px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
  margin-bottom:20px;
}

.page-title{
  font-size:1.8rem;
  font-weight:600;
  color: var(--text-color);
  margin:0;
}

.page-sub{
  color: var(--text-muted, #7f8c8d);
  font-size:0.9rem;
}

.top-actions .stats-badge{
  background: linear-gradient(45deg, var(--primary-color), #0056b3);
  color:#fff;
  padding:10px 15px;
  border-radius:20px;
  display:flex;
  align-items:center;
  gap:8px;
  font-weight:500;
}

.report-card{
  background: var(--card-bg);
  border-radius:12px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
  margin-bottom:20px;
  border-left:4px solid;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.report-card:hover{
  transform: translateY(-2px);
  box-shadow: 0 4px 20px rgba(0,0,0,0.15);
}

.report-card.pending{ border-left-color: #f39c12; }
.report-card.investigating{ border-left-color: #3498db; }
.report-card.resolved{ border-left-color: #27ae60; }
.report-card.closed{ border-left-color: #95a5a6; }

.report-header{
  display:flex;
  justify-content:space-between;
  align-items:center;
  padding:20px 25px;
  border-bottom:1px solid rgba(0,0,0,0.1);
}

.report-user{
  display:flex;
  align-items:center;
  gap:12px;
}

.report-user .avatar{
  width:45px;
  height:45px;
  border-radius:50%;
  background: linear-gradient(45deg, var(--primary-color), #0056b3);
  display:flex;
  align-items:center;
  justify-content:center;
  color:#fff;
  font-weight:600;
  font-size:1.1rem;
}

.report-user .info h6{
  margin:0;
  font-weight:600;
  color: var(--text-color);
}

.report-user .info small{
  color: var(--text-muted, #7f8c8d);
  font-size:0.85rem;
}

.report-meta{
  display:flex;
  gap:10px;
  align-items:center;
}

.priority-badge{
  padding:4px 8px;
  border-radius:12px;
  font-size:0.75rem;
  font-weight:600;
  text-transform:uppercase;
}

.priority-badge.urgent{ background:#e74c3c; color:#fff; }
.priority-badge.high{ background:#e67e22; color:#fff; }
.priority-badge.medium{ background:#f39c12; color:#fff; }
.priority-badge.low{ background:#27ae60; color:#fff; }

.status-badge{
  padding:4px 8px;
  border-radius:12px;
  font-size:0.75rem;
  font-weight:600;
  text-transform:uppercase;
}

.status-badge.pending{ background:#f39c12; color:#fff; }
.status-badge.investigating{ background:#3498db; color:#fff; }
.status-badge.resolved{ background:#27ae60; color:#fff; }
.status-badge.closed{ background:#95a5a6; color:#fff; }

.report-body{
  padding:20px 25px;
}

.report-subject{
  font-size:1.1rem;
  font-weight:600;
  color: var(--text-color);
  margin-bottom:10px;
}

.report-message{
  color: var(--text-color);
  line-height:1.6;
  margin-bottom:15px;
}

.report-type{
  display:inline-block;
  padding:3px 8px;
  background: rgba(52, 152, 219, 0.1);
  color: var(--primary-color);
  border-radius:8px;
  font-size:0.8rem;
  font-weight:500;
  text-transform:capitalize;
}

.report-footer{
  padding:15px 25px;
  background: rgba(0,0,0,0.02);
  border-top:1px solid rgba(0,0,0,0.05);
  display:flex;
  justify-content:space-between;
  align-items:center;
}

.report-actions{
  display:flex;
  gap:8px;
}

.btn-sm-custom{
  padding:6px 12px;
  border-radius:6px;
  font-size:0.85rem;
  font-weight:500;
  border:none;
  cursor:pointer;
  transition: all 0.2s ease;
}

.btn-outline-primary{
  background: transparent;
  color: var(--primary-color);
  border:1px solid var(--primary-color);
}

.btn-outline-primary:hover{
  background: var(--primary-color);
  color:#fff;
}

.btn-outline-success{
  background: transparent;
  color: #27ae60;
  border:1px solid #27ae60;
}

.btn-outline-success:hover{
  background: #27ae60;
  color:#fff;
}

.btn-outline-warning{
  background: transparent;
  color: #f39c12;
  border:1px solid #f39c12;
}

.btn-outline-warning:hover{
  background: #f39c12;
  color:#fff;
}

.btn-outline-secondary{
  background: transparent;
  color: #95a5a6;
  border:1px solid #95a5a6;
}

.btn-outline-secondary:hover{
  background: #95a5a6;
  color:#fff;
}

.report-timestamp{
  color: var(--text-muted, #7f8c8d);
  font-size:0.85rem;
}

.filter-section{
  background: var(--card-bg);
  border-radius:12px;
  padding:20px;
  margin-bottom:20px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.filter-row{
  display:flex;
  gap:15px;
  align-items:center;
  flex-wrap:wrap;
}

.filter-select{
  padding:8px 12px;
  border:1px solid rgba(0,0,0,0.1);
  border-radius:6px;
  background: var(--main-bg);
  color: var(--text-color);
  font-size:0.9rem;
}

.filter-select:focus{
  outline:none;
  border-color: var(--primary-color);
}

.empty-state{
  text-align:center;
  padding:60px 20px;
  color: var(--text-muted, #7f8c8d);
}

.empty-state i{
  font-size:4rem;
  margin-bottom:20px;
  opacity:0.5;
}

.empty-state h4{
  margin-bottom:10px;
  color: var(--text-color);
}

/* Dark mode adjustments */
[data-theme="dark"] .report-card{
  background: var(--card-bg);
  border:1px solid rgba(255,255,255,0.1);
}

[data-theme="dark"] .report-header,
[data-theme="dark"] .report-footer{
  border-color: rgba(255,255,255,0.1);
}

[data-theme="dark"] .report-body{
  background: var(--card-bg);
}

[data-theme="dark"] .filter-section{
  background: var(--card-bg);
  border:1px solid rgba(255,255,255,0.1);
}

[data-theme="dark"] .filter-select{
  background: var(--card-bg);
  border-color: rgba(255,255,255,0.1);
  color: var(--text-color);
}

/* --- Gradient Theme for Admin Pages --- */
:root {
  --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  --primary-gradient-hover: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
  --admin-bg: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  --admin-text: #fff;
}

body.admin-section {
  background: var(--admin-bg) !important;
  color: var(--admin-text) !important;
}

.admin-section .page-header, .admin-section .card, .admin-section .sidebar, .admin-section .table, .admin-section .btn, .admin-section .badge {
  color: var(--admin-text) !important;
}

.admin-section .table th, .admin-section .table td {
  color: var(--admin-text) !important;
}

.admin-section .sidebar {
  background: rgba(102,126,234,0.15);
}

.admin-section .card {
  background: rgba(255,255,255,0.10);
}

.admin-section .btn, .admin-section .badge {
  background: var(--primary-gradient);
  color: var(--admin-text);
}

.page-header, .user-header, .doctor-header, .settings-card .card-header, .content-header {
  background: var(--header-bg);
  color: #fff !important;
  border-radius: 18px;
  box-shadow: 0 8px 32px rgba(102,126,234,0.12);
  padding: 2rem 2.5rem 1.5rem 2.5rem;
}

.page-title, .user-header h4, .doctor-header h4, .settings-card .card-header h5, .content-header h3 {
  background: var(--header-bg);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  font-weight: 700;
  font-size: 2.2rem;
  margin-bottom: 0.5rem;
}

.card, .user-card, .doctor-card, .settings-card, .content-wrapper {
  background: var(--card-bg);
  border-radius: 18px;
  box-shadow: 0 8px 32px rgba(102,126,234,0.12);
  border: 1px solid rgba(102,126,234,0.08);
}

.header-actions, .filters-section, .search-bar {
  background: var(--search-bg);
  border-radius: 12px;
  box-shadow: 0 4px 16px rgba(102,126,234,0.08);
  padding: 1rem 1.5rem;
}

.status-badge, .badge, .stat-badge {
  background: var(--badge-bg);
  color: #fff;
  border-radius: 20px;
  font-weight: 600;
  box-shadow: 0 2px 8px rgba(102,126,234,0.08);
}

.action-btn, .btn, .add-btn {
  background: var(--btn-bg);
  color: var(--btn-color);
  border-radius: 10px;
  font-weight: 600;
  transition: background 0.3s, color 0.3s, box-shadow 0.3s;
  box-shadow: 0 2px 8px rgba(102,126,234,0.08);
}
.action-btn:hover, .btn:hover, .add-btn:hover {
  background: var(--btn-bg-hover);
  color: #fff;
  box-shadow: 0 4px 16px rgba(102,126,234,0.12);
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .page-header, .user-header, .doctor-header, .settings-card .card-header, .content-header {
    padding: 1.2rem 1rem;
  }
  .card, .user-card, .doctor-card, .settings-card, .content-wrapper {
    padding: 1rem;
  }
}
</style>

<main class="main">
  <div class="topbar">
    <div>
      <h2 class="page-title"><i class="fas fa-flag"></i> User Reports</h2>
      <p class="page-sub">Manage and respond to user reports and issues</p>
    </div>
    <div class="top-actions">
      <div class="stats-badge">
        <i class="fas fa-exclamation-triangle"></i>
        <span><?php echo $report_counts['urgent']; ?> Urgent</span>
      </div>
    </div>
  </div>

  <!-- FILTERS -->
  <div class="filter-section">
    <form method="GET" class="filter-row">
      <div>
        <label for="status" style="font-weight:500; margin-right:8px;">Status:</label>
        <select name="status" id="status" class="filter-select" onchange="this.form.submit()">
          <option value="all" <?php echo $status_filter === 'all' ? 'selected' : ''; ?>>All Status</option>
          <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>Pending</option>
          <option value="investigating" <?php echo $status_filter === 'investigating' ? 'selected' : ''; ?>>Investigating</option>
          <option value="resolved" <?php echo $status_filter === 'resolved' ? 'selected' : ''; ?>>Resolved</option>
          <option value="closed" <?php echo $status_filter === 'closed' ? 'selected' : ''; ?>>Closed</option>
        </select>
      </div>

      <div>
        <label for="type" style="font-weight:500; margin-right:8px;">Type:</label>
        <select name="type" id="type" class="filter-select" onchange="this.form.submit()">
          <option value="all" <?php echo $type_filter === 'all' ? 'selected' : ''; ?>>All Types</option>
          <option value="complaint" <?php echo $type_filter === 'complaint' ? 'selected' : ''; ?>>Complaint</option>
          <option value="bug" <?php echo $type_filter === 'bug' ? 'selected' : ''; ?>>Bug Report</option>
          <option value="feature_request" <?php echo $type_filter === 'feature_request' ? 'selected' : ''; ?>>Feature Request</option>
          <option value="other" <?php echo $type_filter === 'other' ? 'selected' : ''; ?>>Other</option>
        </select>
      </div>

      <div>
        <a href="?status=all&type=all" class="btn btn-sm-custom btn-outline-secondary" style="text-decoration:none;">
          <i class="fas fa-times"></i> Clear Filters
        </a>
      </div>
    </form>
  </div>

  <!-- REPORTS LIST -->
  <div class="reports-container">
    <?php if (empty($reports)): ?>
      <div class="empty-state">
        <i class="fas fa-inbox"></i>
        <h4>No reports found</h4>
        <p><?php echo $status_filter !== 'all' || $type_filter !== 'all' ? 'Try adjusting your filters.' : 'No user reports have been submitted yet.'; ?></p>
      </div>
    <?php else: ?>
      <?php foreach ($reports as $report): ?>
        <div class="report-card <?php echo $report['status']; ?>">
          <div class="report-header">
            <div class="report-user">
              <div class="avatar">
                <?php echo strtoupper(substr($report['full_name'], 0, 1)); ?>
              </div>
              <div class="info">
                <h6><?php echo htmlspecialchars($report['full_name']); ?></h6>
                <small><?php echo htmlspecialchars($report['email']); ?> • <?php echo ucfirst($report['role']); ?></small>
              </div>
            </div>
            <div class="report-meta">
              <span class="priority-badge <?php echo $report['priority']; ?>">
                <?php echo $report['priority']; ?>
              </span>
              <span class="status-badge <?php echo $report['status']; ?>">
                <?php echo $report['status']; ?>
              </span>
            </div>
          </div>

          <div class="report-body">
            <div class="report-subject">
              <?php echo htmlspecialchars($report['subject']); ?>
            </div>
            <div class="report-message">
              <?php echo nl2br(htmlspecialchars($report['message'])); ?>
            </div>
            <div class="report-type">
              <i class="fas fa-tag"></i> <?php echo str_replace('_', ' ', $report['report_type']); ?>
            </div>
          </div>

          <div class="report-footer">
            <div class="report-timestamp">
              <i class="fas fa-clock"></i>
              <?php echo date('M d, Y h:i A', strtotime($report['created_at'])); ?>
              <?php if ($report['updated_at'] !== $report['created_at']): ?>
                (Updated: <?php echo date('M d, Y h:i A', strtotime($report['updated_at'])); ?>)
              <?php endif; ?>
            </div>
            <div class="report-actions">
              <button class="btn btn-sm-custom btn-outline-primary update-status-btn"
                      data-report-id="<?php echo $report['report_id']; ?>"
                      data-current-status="<?php echo $report['status']; ?>">
                <i class="fas fa-edit"></i> Update Status
              </button>
              <button class="btn btn-sm-custom btn-outline-success reply-btn"
                      data-report-id="<?php echo $report['report_id']; ?>"
                      data-user="<?php echo htmlspecialchars($report['full_name']); ?>">
                <i class="fas fa-reply"></i> Reply
              </button>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</main>

<!-- UPDATE STATUS MODAL -->
<div class="modal fade" id="statusModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content" style="background: var(--card-bg); color: var(--text-color);">
      <div class="modal-header">
        <h5 class="modal-title"><i class="fas fa-edit"></i> Update Report Status</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="statusForm">
          <input type="hidden" id="statusReportId" name="report_id">
          <div class="mb-3">
            <label for="newStatus" class="form-label">New Status</label>
            <select class="form-control" id="newStatus" name="status" required
                    style="background: var(--main-bg); color: var(--text-color); border: 1px solid rgba(0,0,0,0.1);">
              <option value="pending">Pending</option>
              <option value="investigating">Investigating</option>
              <option value="resolved">Resolved</option>
              <option value="closed">Closed</option>
            </select>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="updateStatusBtn">
          <i class="fas fa-save"></i> Update Status
        </button>
      </div>
    </div>
  </div>
</div>

<!-- REPLY MODAL -->
<div class="modal fade" id="replyModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content" style="background: var(--card-bg); color: var(--text-color);">
      <div class="modal-header">
        <h5 class="modal-title"><i class="fas fa-reply"></i> Reply to Report</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="user-info mb-3">
          <strong>Replying to: <span id="replyUserName"></span></strong>
        </div>
        <form id="replyForm">
          <input type="hidden" id="replyReportId" name="report_id">
          <div class="mb-3">
            <label for="replyMessage" class="form-label">Your Reply</label>
            <textarea class="form-control" id="replyMessage" name="reply_message" rows="4" placeholder="Enter your reply message..." required
                      style="background: var(--main-bg); color: var(--text-color); border: 1px solid rgba(0,0,0,0.1);"></textarea>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="sendReplyBtn">
          <i class="fas fa-send"></i> Send Reply
        </button>
      </div>
    </div>
  </div>
</div>

<script>
// Update status modal
document.querySelectorAll('.update-status-btn').forEach(btn => {
  btn.addEventListener('click', function() {
    const reportId = this.getAttribute('data-report-id');
    const currentStatus = this.getAttribute('data-current-status');

    document.getElementById('statusReportId').value = reportId;
    document.getElementById('newStatus').value = currentStatus;

    const modal = new bootstrap.Modal(document.getElementById('statusModal'));
    modal.show();
  });
});

// Send status update
document.getElementById('updateStatusBtn').addEventListener('click', function() {
  const form = document.getElementById('statusForm');
  const formData = new FormData(form);

  if (!form.checkValidity()) {
    form.reportValidity();
    return;
  }

  this.disabled = true;
  this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';

  fetch('../../update_report_status.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      alert('Report status updated successfully!');
      bootstrap.Modal.getInstance(document.getElementById('statusModal')).hide();
      location.reload();
    } else {
      alert('Error: ' + data.message);
    }
  })
  .catch(error => {
    console.error('Error:', error);
    alert('An error occurred while updating the status.');
  })
  .finally(() => {
    this.disabled = false;
    this.innerHTML = '<i class="fas fa-save"></i> Update Status';
  });
});

// Reply modal
document.querySelectorAll('.reply-btn').forEach(btn => {
  btn.addEventListener('click', function() {
    const reportId = this.getAttribute('data-report-id');
    const userName = this.getAttribute('data-user');

    document.getElementById('replyReportId').value = reportId;
    document.getElementById('replyUserName').textContent = userName;
    document.getElementById('replyMessage').value = '';

    const modal = new bootstrap.Modal(document.getElementById('replyModal'));
    modal.show();
  });
});

// Send reply
document.getElementById('sendReplyBtn').addEventListener('click', function() {
  const form = document.getElementById('replyForm');
  const formData = new FormData(form);

  if (!form.checkValidity()) {
    form.reportValidity();
    return;
  }

  this.disabled = true;
  this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';

  fetch('../../save_report_reply.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      alert('Reply sent successfully!');
      bootstrap.Modal.getInstance(document.getElementById('replyModal')).hide();
      location.reload();
    } else {
      alert('Error: ' + data.message);
    }
  })
  .catch(error => {
    console.error('Error:', error);
    alert('An error occurred while sending the reply.');
  })
  .finally(() => {
    this.disabled = false;
    this.innerHTML = '<i class="fas fa-send"></i> Send Reply';
  });
});
</script>

<?php
include __DIR__ . '/../../includes/footer.php';
?>
