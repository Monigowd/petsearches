<?php
session_start();
require_once '../../config/db.php';
require_once '../../includes/header.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

// Handle block/delete actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && isset($_POST['apt_id'])) {
    $apt_id = (int)$_POST['apt_id'];
    if ($_POST['action'] === 'delete') {
        $del = $conn->prepare("DELETE FROM appointments WHERE id = ?");
        $del->execute([$apt_id]);
    } elseif ($_POST['action'] === 'block') {
        // Toggle block/unblock
        $status_stmt = $conn->prepare("SELECT status FROM appointments WHERE id = ?");
        $status_stmt->execute([$apt_id]);
        $current_status = $status_stmt->fetchColumn();
        if ($current_status === 'blocked') {
            $block = $conn->prepare("UPDATE appointments SET status = 'approved' WHERE id = ?");
            $block->execute([$apt_id]);
        } else {
            $block = $conn->prepare("UPDATE appointments SET status = 'blocked' WHERE id = ?");
            $block->execute([$apt_id]);
        }
    }
}

$sql = "SELECT a.*, u.full_name AS owner_name, u.email AS owner_email, p.pet_name FROM appointments a
        LEFT JOIN users u ON a.owner_id = u.user_id
        LEFT JOIN pets p ON a.pet_id = p.id
        ORDER BY a.created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->execute();
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
</div>
<style>
th, td {
    vertical-align: middle !important;
    color: #222 !important;
    background: transparent !important;
}
.table thead th {
    font-size: 1.1rem;
    color: #222 !important;
    background: #e0e7ff !important;
}
.table tbody tr:hover {
    background: #f3f4f6 !important;
}
.badge {
    font-size: 1em;
    padding: 0.6em 1.1em;
    border-radius: 12px;
}
/* Zebra striping for table rows */
.table-striped tbody tr:nth-of-type(odd) {
    background-color: #f8f9fa !important;
}
.table-striped tbody tr:nth-of-type(even) {
    background-color: #e9ecef !important;
}
/* Force text color for all table content */
.table, .table td, .table th, .table thead th, .table tbody td, .table-striped tbody tr, .table-striped tbody tr td {
    color: #222 !important;
}
</style>
<div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 60%, #f093fb 100%); min-height: 100vh; padding:40px 0;">
    <div class="container">
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-striped align-middle text-center" style="border-radius:12px;overflow:hidden;">
                <thead class="table-dark">
                    <tr>
                        <th>Owner</th>
                        <th>Pet</th>
                        <th>Doctor</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Remarks</th>
                        <th>Payment</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($appointments) === 0): ?>
                        <tr><td colspan="9" class="text-center">&nbsp;</td></tr>
                    <?php else: foreach ($appointments as $apt): ?>
                        <tr>
                            <td>
                                <div style="font-weight:600;"> <?= htmlspecialchars($apt['owner_name'] ?? '') ?> </div>
                                <div style="font-size:0.9em;color:#64748b;"> <?= htmlspecialchars($apt['owner_email'] ?? '') ?> </div>
                            </td>
                            <td><?= htmlspecialchars($apt['pet_name'] ?? '') ?></td>
                            <td><?= htmlspecialchars($apt['doctor_name']) ?></td>
                            <td><?= htmlspecialchars($apt['appointment_date']) ?></td>
                            <td><?= htmlspecialchars($apt['appointment_time']) ?></td>
                            <td>
                                <span class="badge bg-
                                    <?php
                                        $s = strtolower($apt['status']);
                                        if ($s === 'pending') echo 'warning text-dark';
                                        elseif ($s === 'approved') echo 'success';
                                        elseif ($s === 'rejected') echo 'danger';
                                        else echo 'secondary';
                                    ?>">
                                    <?= ucfirst($apt['status']) ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($apt['remarks']) ?></td>
                            <td><?= htmlspecialchars($apt['payment_method']) ?></td>
                            <td><?= date('M d, Y H:i', strtotime($apt['created_at'])) ?></td>
                            <td>
                                <form method="post" style="display:inline;">
                                    <input type="hidden" name="apt_id" value="<?= $apt['id'] ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this appointment?');">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </form>
                                <form method="post" style="display:inline;">
                                    <input type="hidden" name="apt_id" value="<?= $apt['id'] ?>">
                                    <input type="hidden" name="action" value="block">
                                    <button class="btn btn-sm btn-warning text-dark">
                                        <i class="bi bi-ban"></i> <?= strtolower($apt['status']) === 'blocked' ? 'Unblock' : 'Block' ?>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- Table style already included above -->
<?php require '../../includes/footer.php'; ?>
                                            elseif ($s === 'approved') echo 'success';
