<?php
// Load current settings
$settings = [];
$stmt = $conn->prepare("SELECT setting_key, setting_value FROM settings");
$stmt->execute();
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

// helper to read settings with fallback to camelCase
function _read($settings, $snake, $default) {
    if (isset($settings[$snake])) return $settings[$snake];
    $camel = preg_replace_callback('/_([a-z])/', function($m){ return strtoupper($m[1]); }, $snake);
    if (isset($settings[$camel])) return $settings[$camel];
    return $default;
}

// Default values
$primaryColor = _read($settings,'primary_color','#007bff');
$backgroundTheme = _read($settings,'background_theme','light');

// Function to convert hex to rgb
function hexToRgb($hex) {
    $hex = str_replace("#", "", $hex);
    if (strlen($hex) == 3) {
        $r = hexdec(substr($hex, 0, 1) . substr($hex, 0, 1));
        $g = hexdec(substr($hex, 1, 1) . substr($hex, 1, 1));
        $b = hexdec(substr($hex, 2, 1) . substr($hex, 2, 1));
    } else {
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
    }
    return "$r, $g, $b";
}

$primaryColorRgb = hexToRgb($primaryColor);
?>

<style>
/* ===== CSS VARIABLES FOR THEME ===== */
:root {
  --primary-color: <?= $primaryColor ?>;
  --primary-color-rgb: <?= $primaryColorRgb ?>;
  --main-bg: #F4F7FB;
  --text-color: #0F172A;
  --card-bg: #fff;
  --sidebar-bg: #111827;
  --border-color: #e5e7eb;
  --navbar-bg: linear-gradient(135deg, rgba(15,20,35,0.95), rgba(30,35,70,0.95));
  --shadow-color: rgba(0,0,0,0.1);
}

.dark-mode {
  --main-bg: #1a1a1a;
  --text-color: #e8e8e8;
  --text-muted: #cccccc;
  --card-bg: #2d2d2d;
  --sidebar-bg: #000;
  --border-color: #444;
  --navbar-bg: linear-gradient(135deg, rgba(0,0,0,0.95), rgba(20,20,20,0.95));
  --shadow-color: rgba(0,0,0,0.3);
}

/* ===== DARK MODE TRANSITIONS ===== */
* {
  transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
}

.dark-mode .pet-navbar {
  background: var(--navbar-bg) !important;
}

.dark-mode .stat-card,
.dark-mode .card,
.dark-mode .modal-content {
  background: var(--card-bg) !important;
  color: var(--text-color) !important;
  border-color: var(--border-color) !important;
}

.dark-mode .form-control,
.dark-mode .form-select {
  background: var(--card-bg) !important;
  color: var(--text-color) !important;
  border-color: var(--border-color) !important;
}

.dark-mode .table {
  background: var(--card-bg) !important;
  color: var(--text-color) !important;
}

.dark-mode .table th,
.dark-mode .table td {
  background: transparent !important;
  color: var(--text-color) !important;
  border-color: var(--border-color) !important;
}

.dark-mode .btn-outline-light {
  color: var(--text-color) !important;
  border-color: var(--border-color) !important;
}

.dark-mode .btn-outline-light:hover {
  background: var(--card-bg) !important;
  color: var(--text-color) !important;
}

.dark-mode .text-muted,
.dark-mode .text-secondary,
.dark-mode .form-text,
.dark-mode small {
  color: var(--text-muted) !important;
}

.dark-mode .border {
  border-color: var(--border-color) !important;
}

.dark-mode .shadow {
  box-shadow: 0 0.125rem 0.25rem var(--shadow-color) !important;
}

.dark-mode .badge {
  background: var(--primary-color) !important;
  color: #fff !important;
}

.dark-mode .alert {
  background: var(--card-bg) !important;
  color: var(--text-color) !important;
  border-color: var(--border-color) !important;
}

.dark-mode .dropdown-menu {
  background: var(--card-bg) !important;
  border-color: var(--border-color) !important;
}

.dark-mode .dropdown-item {
  color: var(--text-color) !important;
}

.dark-mode .dropdown-item:hover {
  background: var(--main-bg) !important;
}

/* Additional text readability improvements for dark mode */
.dark-mode .form-control::placeholder,
.dark-mode .form-select::placeholder {
  color: #999 !important;
  opacity: 0.7 !important;
}

.dark-mode .card-title,
.dark-mode .card-header,
.dark-mode .modal-title {
  color: var(--text-color) !important;
}

.dark-mode .breadcrumb-item,
.dark-mode .breadcrumb-item a {
  color: var(--text-muted) !important;
}

.dark-mode .breadcrumb-item.active {
  color: var(--text-color) !important;
}

.dark-mode .list-group-item {
  background-color: var(--card-bg) !important;
  color: var(--text-color) !important;
  border-color: var(--border-color) !important;
}
</style>

<script>
// Initialize dark mode on page load
document.addEventListener('DOMContentLoaded', function() {
    const body = document.body;
    const savedTheme = localStorage.getItem('admin-theme') || 'light';

    if (savedTheme === 'dark') {
        body.classList.add('dark-mode');
        body.setAttribute('data-theme', 'dark');
    } else {
        body.classList.remove('dark-mode');
        body.setAttribute('data-theme', 'light');
    }
});
</script>