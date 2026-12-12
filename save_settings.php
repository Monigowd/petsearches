<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $settings_json = $_POST['settings'] ?? '[]';
    error_log("Received settings: " . $settings_json);
    $settings = json_decode($settings_json, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        echo json_encode(['success' => false, 'message' => 'Invalid JSON: ' . json_last_error_msg()]);
        exit;
    }

    // normalize keys: convert camelCase to snake_case so they match database names
    $normalized = [];
    foreach ($settings as $key => $value) {
        // convert e.g. defaultLanguage -> default_language
        $snake = strtolower(preg_replace('/([a-z])([A-Z])/', '$1_$2', $key));
        $normalized[$snake] = $value;
    }
    $settings = $normalized;

    error_log("Decoded settings: " . print_r($settings, true));

    try {
        $conn->beginTransaction();

        // Clear existing settings
        $conn->exec("DELETE FROM settings");

        // Insert new settings
        $stmt = $conn->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)");
        foreach ($settings as $key => $value) {
            $stmt->execute([$key, $value]);
        }

        // if default_language was changed, update session immediately
        if (isset($settings['default_language'])) {
            $_SESSION['lang'] = $settings['default_language'];
        }

        $conn->commit();
        echo json_encode(['success' => true, 'message' => 'Settings saved successfully']);
    } catch (Exception $e) {
        $conn->rollBack();
        error_log("DB Error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Error saving settings: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>