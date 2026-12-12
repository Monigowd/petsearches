<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: views/auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Only allow owners and adopters to submit reports
if (!in_array($role, ['owner', 'adopter'])) {
    header("Location: index.php");
    exit;
}

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $report_type = $_POST['report_type'] ?? '';
    $subject = trim($_POST['subject'] ?? '');
    $message_text = trim($_POST['message'] ?? '');
    $priority = $_POST['priority'] ?? 'medium';
    $provider_id = $_POST['provider_id'] ?? null;

    if (empty($subject) || empty($message_text)) {
        $message = 'Please fill in all required fields.';
        $message_type = 'danger';
    } else {
        try {
            $stmt = $conn->prepare("INSERT INTO reports (user_id, report_type, subject, message, priority, provider_id) VALUES (?, ?, ?, ?, ?, ?)");
            $result = $stmt->execute([$user_id, $report_type, $subject, $message_text, $priority, $provider_id]);

            if ($result) {
                $message = 'Your report has been submitted successfully! Our team will review it shortly.';
                $message_type = 'success';
            } else {
                $message = 'Failed to submit report. Please try again.';
                $message_type = 'danger';
            }
        } catch (Exception $e) {
            $message = 'An error occurred while submitting your report.';
            $message_type = 'danger';
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<style>
body {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.report-container {
    max-width: 800px;
    margin: 50px auto;
    background: rgba(255, 255, 255, 0.95);
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}

.report-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 30px;
    text-align: center;
}

.report-header h2 {
    margin: 0;
    font-size: 2.5rem;
    font-weight: 700;
}

.report-header p {
    margin: 10px 0 0;
    opacity: 0.9;
    font-size: 1.1rem;
}

.report-form {
    padding: 40px;
}

.form-group {
    margin-bottom: 25px;
}

.form-label {
    font-weight: 600;
    color: #333;
    margin-bottom: 8px;
    display: block;
}

.form-control {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e1e8ed;
    border-radius: 10px;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.form-control:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.form-select {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e1e8ed;
    border-radius: 10px;
    font-size: 1rem;
    background: white;
    transition: all 0.3s ease;
}

.form-select:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

textarea.form-control {
    resize: vertical;
    min-height: 120px;
}

.btn-submit {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 15px 40px;
    border-radius: 10px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    width: 100%;
}

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
}

.btn-submit:active {
    transform: translateY(0);
}

.alert {
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 25px;
    border: none;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.alert-danger {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.required {
    color: #dc3545;
}

.info-box {
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 25px;
}

.info-box h5 {
    color: #495057;
    margin-bottom: 10px;
}

.info-box ul {
    margin: 0;
    padding-left: 20px;
}

.info-box li {
    margin-bottom: 5px;
    color: #6c757d;
}

@media (max-width: 768px) {
    .report-container {
        margin: 20px;
        border-radius: 15px;
    }

    .report-header {
        padding: 20px;
    }

    .report-header h2 {
        font-size: 2rem;
    }

    .report-form {
        padding: 20px;
    }
}
</style>

<div class="report-container">
    <div class="report-header">
        <h2><i class="bi bi-flag"></i> Report an Issue</h2>
        <p>Help us improve by reporting bugs, complaints, or suggesting features</p>
    </div>

    <div class="report-form">
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <i class="bi bi-<?php echo $message_type === 'success' ? 'check-circle' : 'exclamation-triangle'; ?>"></i>
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="info-box">
            <h5><i class="bi bi-info-circle"></i> What can you report?</h5>
            <ul>
                <li>Bug reports - Technical issues or errors</li>
                <li>Complaints - Problems with service or other users</li>
                <li>Feature requests - Suggestions for new functionality</li>
                <li>General issues - Any other concerns</li>
            </ul>
        </div>

        <form method="POST" action="">
            <input type="hidden" name="provider_id" value="<?php echo htmlspecialchars($_GET['provider_id'] ?? ''); ?>">
            <div class="form-group">
                <label for="report_type" class="form-label">
                    Report Type <span class="required">*</span>
                </label>
                <select name="report_type" id="report_type" class="form-select" required>
                    <option value="">Select a type...</option>
                    <option value="bug">🐛 Bug Report</option>
                    <option value="complaint">😞 Complaint</option>
                    <option value="feature_request">💡 Feature Request</option>
                    <option value="other">❓ Other</option>
                </select>
            </div>

            <div class="form-group">
                <label for="priority" class="form-label">Priority Level</label>
                <select name="priority" id="priority" class="form-select">
                    <option value="low">🟢 Low - Minor issue, can wait</option>
                    <option value="medium" selected>🟡 Medium - Should be addressed soon</option>
                    <option value="high">🟠 High - Important issue</option>
                    <option value="urgent">🔴 Urgent - Critical problem</option>
                </select>
            </div>

            <div class="form-group">
                <label for="subject" class="form-label">
                    Subject <span class="required">*</span>
                </label>
                <input type="text" name="subject" id="subject" class="form-control"
                       placeholder="Brief summary of your report" required maxlength="255">
            </div>

            <div class="form-group">
                <label for="message" class="form-label">
                    Description <span class="required">*</span>
                </label>
                <textarea name="message" id="message" class="form-control"
                          placeholder="Please provide detailed information about your report. Include steps to reproduce bugs, specific complaints, or detailed feature suggestions." required></textarea>
            </div>

            <button type="submit" class="btn-submit">
                <i class="bi bi-send"></i> Submit Report
            </button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>