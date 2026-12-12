<?php
include __DIR__ . '/../../config/db.php';
include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/admin_theme.php';

/* FETCH FEEDBACK WITH REPLIES */
$sql = "
    SELECT 
        f.feedback_id,
        f.message,
        f.created_at,
        u.full_name,
        u.email,
        fr.id as reply_id,
        fr.reply_message,
        fr.created_at as reply_date,
        a.full_name as admin_name
    FROM feedback f
    JOIN users u ON f.user_id = u.user_id
    LEFT JOIN feedback_replies fr ON f.feedback_id = fr.feedback_id
    LEFT JOIN users a ON fr.admin_id = a.user_id
    ORDER BY f.created_at DESC, fr.created_at ASC
";
$stmt = $conn->query($sql);
$feedbacks = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Group replies by feedback_id
$feedbackData = [];
foreach ($feedbacks as $row) {
    $fid = $row['feedback_id'];
    if (!isset($feedbackData[$fid])) {
        $feedbackData[$fid] = [
            'feedback_id' => $row['feedback_id'],
            'message' => $row['message'],
            'created_at' => $row['created_at'],
            'full_name' => $row['full_name'],
            'email' => $row['email'],
            'replies' => []
        ];
    }
    if ($row['reply_id']) {
        $feedbackData[$fid]['replies'][] = [
            'reply_message' => $row['reply_message'],
            'reply_date' => $row['reply_date'],
            'admin_name' => $row['admin_name']
        ];
    }
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<div class="dashboard <?= $backgroundTheme == 'dark' ? 'dark-mode' : '' ?>">

<!-- ================= LEFT SIDEBAR ================= -->
<aside class="sidebar">
  <h4 class="logo">ProAdmin</h4>
  <ul>
    <li>
      <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    </li>
    <li>
      <a href="services.php"><i class="bi bi-briefcase"></i> Services</a>
    </li>
    <li>
      <a href="reports.php"><i class="bi bi-bar-chart"></i> Reports</a>
    </li>
    <li class="active">
      <a href="feedback.php"><i class="bi bi-chat-dots"></i> Feedback</a>
    </li>
    <li>
      <a href="settings.php"><i class="bi bi-gear"></i> Settings</a>
    </li>
  </ul>
</aside>

<!-- ================= MAIN CONTENT ================= -->
<main class="main">

<!-- TOP BAR CONTENT -->
<div class="topbar">
  <div>
    <h2 class="page-title">User Feedback</h2>
    <span class="page-sub">View and manage user feedback</span>
  </div>
  <div class="top-actions">
    <div class="stats-badge">
      <i class="bi bi-chat-dots"></i>
      <span><?= count($feedbackData) ?> Total</span>
    </div>
  </div>
</div>

<!-- ================= FEEDBACK CONTENT ================= -->
<div class="container-fluid mt-4">
  <div class="row g-4">

    <?php if (empty($feedbacks)): ?>
    <!-- NO FEEDBACK STATE -->
    <div class="col-12">
      <div class="empty-state-card">
        <div class="empty-icon">
          <i class="bi bi-chat-dots"></i>
        </div>
        <h4>No Feedback Yet</h4>
        <p>Users haven't submitted any feedback. Check back later!</p>
      </div>
    </div>
    <?php else: ?>
      <?php foreach ($feedbackData as $feedback): ?>
      <!-- FEEDBACK CARD -->
      <div class="col-lg-6">
        <div class="feedback-card">
          <div class="card-header">
            <div class="user-info">
              <div class="user-avatar">
                <i class="bi bi-person-circle"></i>
              </div>
              <div>
                <h6 class="user-name"><?= htmlspecialchars($feedback['full_name']) ?></h6>
                <span class="user-email"><?= htmlspecialchars($feedback['email']) ?></span>
              </div>
            </div>
            <div class="feedback-date">
              <i class="bi bi-calendar"></i>
              <?= date('M d, Y', strtotime($feedback['created_at'])) ?>
              <br>
              <small class="text-muted"><?= date('h:i A', strtotime($feedback['created_at'])) ?></small>
            </div>
          </div>
          <div class="card-body">
            <div class="feedback-message">
              <i class="bi bi-quote"></i>
              <p><?= htmlspecialchars($feedback['message']) ?></p>
            </div>

            <?php if (!empty($feedback['replies'])): ?>
            <div class="replies-section">
              <h6><i class="bi bi-reply"></i> Admin Replies</h6>
              <?php foreach ($feedback['replies'] as $reply): ?>
              <div class="reply-item">
                <div class="reply-header">
                  <strong><?= htmlspecialchars($reply['admin_name']) ?></strong>
                  <small class="text-muted"><?= date('M d, Y h:i A', strtotime($reply['reply_date'])) ?></small>
                </div>
                <p class="reply-message"><?= htmlspecialchars($reply['reply_message']) ?></p>
              </div>
              <?php endforeach; ?>
            </div>
            <?php endif; ?>
          </div>
          <div class="card-footer">
            <button class="btn btn-sm btn-outline-primary reply-btn" data-id="<?= $feedback['feedback_id'] ?>" data-user="<?= htmlspecialchars($feedback['full_name']) ?>">
              <i class="bi bi-reply"></i> Reply
            </button>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    <?php endif; ?>

  </div>
</div>

</main>
</div>

<!-- REPLY MODAL -->
<div class="modal fade" id="replyModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-reply"></i> Reply to Feedback</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="user-info mb-3">
          <strong>Replying to: <span id="replyUserName"></span></strong>
        </div>
        <form id="replyForm">
          <input type="hidden" id="feedbackId" name="feedback_id">
          <div class="mb-3">
            <label for="replyMessage" class="form-label">Your Reply</label>
            <textarea class="form-control" id="replyMessage" name="reply_message" rows="4" placeholder="Enter your reply message..." required></textarea>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="sendReplyBtn">
          <i class="bi bi-send"></i> Send Reply
        </button>
      </div>
    </div>
  </div>
</div>

<style>
/* ===== PREMIUM FEEDBACK STYLES ===== */
html, body{
  margin:0;
  padding:0;
  height:100%;
  font-family:'Poppins',sans-serif;
  background: #fff;
  color:#0F172A;
  width:100vw;
  max-width:100vw;
}

.dashboard{
  display:flex;
  min-height:100vh;
  width:100vw;
  margin:0;
  padding:0;
  box-sizing:border-box;
}

.sidebar{
  width:250px;
  background: linear-gradient(180deg, #2c3e50 0%, #34495e 100%);
  color:#fff;
  padding:30px 20px;
  box-shadow: 2px 0 10px rgba(0,0,0,0.1);
  margin:0;
  position:fixed;
  left:0;
  top:0;
  height:100vh;
  z-index:10;
}

.sidebar .logo{
  font-size:1.5rem;
  font-weight:700;
  margin-bottom:30px;
  text-align:center;
  color:#ecf0f1;
}

.sidebar ul{
  list-style:none;
}

.sidebar ul li{
  margin-bottom:10px;
}

.sidebar ul li a{
  color:#bdc3c7;
  text-decoration:none;
  display:flex;
  align-items:center;
  padding:12px 15px;
  border-radius:8px;
  transition: all 0.3s ease;
}

.sidebar ul li a:hover,
.sidebar ul li.active a{
  background: rgba(255,255,255,0.1);
  color:#fff;
  box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}

.sidebar ul li a i{
  margin-right:10px;
}

.main{
  flex:1;
  background: transparent;
  padding-top:40px;
  padding-left:0;
  padding-right:0;
  overflow-y:auto;
  width:calc(100vw - 250px);
  max-width:calc(100vw - 250px);
  margin-left:250px;
  box-sizing:border-box;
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
  color:#7f8c8d;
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

.feedback-card{
  background: var(--card-bg);
  border-radius:15px;
  box-shadow: 0 8px 25px rgba(0,0,0,0.1);
  overflow:hidden;
  transition: all 0.3s ease;
  border:1px solid var(--border-color);
  margin-bottom:20px;
}

.feedback-card:hover{
  transform: translateY(-5px);
  box-shadow: 0 12px 35px rgba(0,0,0,0.15);
}

.feedback-card .card-header{
  background: linear-gradient(90deg, var(--main-bg) 0%, var(--border-color) 100%);
  padding:20px 25px;
  border-bottom:1px solid var(--border-color);
  display:flex;
  justify-content:space-between;
  align-items:flex-start;
}

.user-info{
  display:flex;
  align-items:center;
  gap:12px;
}

.user-avatar{
  width:45px;
  height:45px;
  border-radius:50%;
  background: linear-gradient(135deg, var(--primary-color), #667eea);
  display:flex;
  align-items:center;
  justify-content:center;
  color:#fff;
  font-size:1.2rem;
}

.user-name{
  margin:0;
  font-weight:600;
  color: var(--text-color);
  font-size:1rem;
}

.user-email{
  color:#7f8c8d;
  font-size:0.85rem;
}

.feedback-date{
  text-align:right;
  color:#7f8c8d;
  font-size:0.85rem;
  font-weight:500;
}

.feedback-card .card-body{
  padding:25px;
}

.feedback-message{
  position:relative;
  padding-left:30px;
}

.feedback-message i{
  position:absolute;
  left:0;
  top:0;
  color: var(--primary-color);
  font-size:1.2rem;
  opacity:0.7;
}

.feedback-message p{
  margin:0;
  color: var(--text-color);
  line-height:1.6;
  font-size:0.95rem;
}

.feedback-card .card-footer{
  background: var(--main-bg);
  padding:15px 25px;
  border-top:1px solid var(--border-color);
  text-align:right;
}

.reply-btn{
  background: transparent;
  border:1px solid var(--primary-color);
  color: var(--primary-color);
  padding:6px 12px;
  border-radius:20px;
  font-size:0.85rem;
  transition: all 0.3s ease;
}

.reply-btn:hover{
  background: var(--primary-color);
  color:#fff;
  transform: translateY(-1px);
}

.replies-section{
  margin-top:20px;
  padding-top:20px;
  border-top:1px solid var(--border-color);
}

.replies-section h6{
  color: var(--text-color);
  font-size:0.9rem;
  margin-bottom:15px;
  display:flex;
  align-items:center;
  gap:8px;
}

.reply-item{
  background: var(--main-bg);
  padding:12px 15px;
  border-radius:8px;
  margin-bottom:10px;
  border-left:3px solid var(--primary-color);
}

.reply-header{
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin-bottom:5px;
}

.reply-header strong{
  color: var(--primary-color);
  font-size:0.85rem;
}

.reply-message{
  margin:0;
  color: var(--text-color);
  font-size:0.9rem;
  line-height:1.4;
}

/* Modal Styles */
.modal-content{
  background: var(--card-bg);
  color: var(--text-color);
  border:1px solid var(--border-color);
}

.modal-header{
  border-bottom:1px solid var(--border-color);
}

.modal-title{
  color: var(--text-color);
}

.modal-body .user-info{
  padding:10px 15px;
  background: var(--main-bg);
  border-radius:8px;
  border:1px solid var(--border-color);
}

.form-label{
  color: var(--text-color);
  font-weight:600;
}

.form-control{
  background: var(--main-bg);
  border:1px solid var(--border-color);
  color: var(--text-color);
}

.form-control:focus{
  background: var(--main-bg);
  border-color: var(--primary-color);
  color: var(--text-color);
  box-shadow: 0 0 0 0.2rem rgba(var(--primary-color-rgb), 0.25);
}

.modal-footer{
  border-top:1px solid var(--border-color);
}

.empty-state-card{
  background: var(--card-bg);
  border-radius:15px;
  padding:60px 40px;
  text-align:center;
  box-shadow: 0 8px 25px rgba(0,0,0,0.1);
  border:1px solid var(--border-color);
}

.empty-icon{
  font-size:4rem;
  color: var(--primary-color);
  margin-bottom:20px;
  opacity:0.6;
}

.empty-state-card h4{
  color: var(--text-color);
  margin-bottom:10px;
  font-weight:600;
}

.empty-state-card p{
  color:#7f8c8d;
  margin:0;
  font-size:0.95rem;
}

/* --- Gradient Theme for Admin Pages (Background & Text) --- */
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

/* --- Gradient Theme for Admin Pages --- */
:root {
  --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  --primary-gradient-hover: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
  --card-bg: rgba(255,255,255,0.97);
  --header-bg: var(--primary-gradient);
  --search-bg: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  --badge-bg: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  --btn-bg: var(--primary-gradient);
  --btn-bg-hover: var(--primary-gradient-hover);
  --btn-color: #fff;
}

.page-header, .user-header, .doctor-header, .settings-card .card-header, .content-header {
  background: var(--header-bg) !important;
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

<script>
// Reply functionality
document.querySelectorAll('.reply-btn').forEach(btn => {
  btn.addEventListener('click', function() {
    const feedbackId = this.getAttribute('data-id');
    const userName = this.getAttribute('data-user');

    document.getElementById('feedbackId').value = feedbackId;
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
  this.innerHTML = '<i class="bi bi-hourglass"></i> Sending...';

  fetch('../../save_feedback_reply.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      alert('Reply sent successfully!');
      bootstrap.Modal.getInstance(document.getElementById('replyModal')).hide();
      location.reload(); // Refresh to show the new reply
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
    this.innerHTML = '<i class="bi bi-send"></i> Send Reply';
  });
});
</script>

<?php
include __DIR__ . '/../../includes/footer.php';
?>
