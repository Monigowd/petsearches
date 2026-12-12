<?php
include __DIR__ . '/../../config/db.php';
include __DIR__ . '/../../includes/header.php';

$admin_id = $_SESSION['user_id'] ?? 0;
$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ? AND role = 'admin' LIMIT 1");
$stmt->execute([$admin_id]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

// Set defaults if not found
$admin_name = $admin['full_name'] ?? '';
$admin_email = $admin['email'] ?? '';
$admin_mobile = $admin['mobile'] ?? '';
$admin_photo = $admin['profile_photo'] ?? '';

?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h2 class="page-title">Profile Settings</h2>
      <span class="page-sub">Manage your admin account details</span>
    </div>
    <div class="top-actions">
      <button class="btn btn-primary" id="saveProfileSettings"><i class="bi bi-check-circle"></i> Save Changes</button>
    </div>
  </div>
  <div class="row justify-content-center">
    <div class="col-lg-7">
      <div class="settings-card">
        <div class="card-header">
          <h5><i class="bi bi-person-circle"></i> Admin Profile</h5>
        </div>
        <div class="card-body">
          <form id="adminProfileForm" enctype="multipart/form-data" method="post" action="update_admin_profile.php">
            <div class="text-center mb-4">
              <img src="<?= $admin_photo ? '../../uploads/avatars/' . htmlspecialchars($admin_photo) : '../../assets/images/img1.jfif' ?>" class="rounded-circle shadow" style="width:90px;height:90px;object-fit:cover;">
              <div class="mt-2">
                <input type="file" name="profile_photo" accept="image/*" class="form-control" style="max-width:250px;display:inline-block;">
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label">Full Name</label>
              <input type="text" class="form-control" name="full_name" value="<?= htmlspecialchars($admin_name) ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($admin_email) ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Mobile</label>
              <input type="text" class="form-control" name="mobile" value="<?= htmlspecialchars($admin_mobile) ?>">
            </div>
            <hr>
            <div class="mb-3">
              <label class="form-label">Change Password</label>
              <input type="password" class="form-control mb-2" name="current_password" placeholder="Current Password">
              <input type="password" class="form-control mb-2" name="new_password" placeholder="New Password">
              <input type="password" class="form-control" name="confirm_password" placeholder="Confirm New Password">
            </div>
            <div class="text-end">
              <button type="submit" class="btn btn-primary">Save Profile</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
.page-title {
  font-weight: 700;
  font-size: 2.1rem;
}
.page-sub {
  color: #888;
  font-size: 1.1rem;
}
.settings-card {
  background: #fff;
  border-radius: 18px;
  box-shadow: 0 4px 24px rgba(80,80,180,0.10);
  padding: 0 0 1.5rem 0;
  margin-bottom: 1.5rem;
}
.card-header {
  background: #f8f9fa;
  border-bottom: 1px solid #e9ecef;
  border-radius: 18px 18px 0 0;
  padding: 1rem 1.5rem;
}
.card-header h5 {
  margin: 0;
  font-weight: 600;
  font-size: 1.2rem;
}
.card-body {
  padding: 1.5rem;
}
.btn-primary {
  background: #667eea;
  border: none;
  border-radius: 8px;
  font-weight: 600;
  padding: 0.6rem 1.5rem;
}
.btn-primary:active, .btn-primary:focus {
  background: #5a67d8;
}
</style>
<script>
document.getElementById('adminProfileForm').addEventListener('submit', function(e) {
  e.preventDefault();
  const form = this;
  const formData = new FormData(form);
  fetch('update_admin_profile.php', {
    method: 'POST',
    body: formData
  })
  .then(res => res.text())
  .then(data => {
    if (data.trim() === 'success') {
      alert('Profile updated successfully!');
    } else {
      alert(data);
    }
  })
  .catch(() => alert('An error occurred while saving.'));
});
</script>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
