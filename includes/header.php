<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/auth_check.php';
$role = $_SESSION['role'] ?? null;

// determine language from session or settings
try {
    $stmtLang = $conn->prepare("SELECT setting_value FROM settings WHERE setting_key='default_language' LIMIT 1");
    $stmtLang->execute();
    if ($rowL = $stmtLang->fetch(PDO::FETCH_ASSOC)) {
        $dbLang = $rowL['setting_value'];
    } else {
        $dbLang = 'English';
    }
} catch (Exception $e) {
    $dbLang = 'English';
}

// update session if missing or out of sync
if (!isset($_SESSION['lang']) || $_SESSION['lang'] !== $dbLang) {
    $_SESSION['lang'] = $dbLang;
}
$selectedLang = $_SESSION['lang'];

// start buffer to translate output
require_once __DIR__ . '/translations.php';
ob_start(function($buffer) use ($selectedLang, $translations) {
    if ($selectedLang !== 'English' && isset($translations[$selectedLang])) {
        return strtr($buffer, $translations[$selectedLang]);
    }
    return $buffer;
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Pet Search</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo htmlspecialchars(BASE_URL); ?>assets/css/style.css">
</head>
<body>
<div class="animated-bg"></div>
<?php
if ($role) {
    include __DIR__ . "/navbars/{$role}_nav.php";
}
?>

<main class="container-xxl px-3 px-md-4 py-4">
