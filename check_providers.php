<?php
include 'config/db.php';

try {
    // Check users table
    $stmt = $conn->query("SELECT user_id, full_name, role FROM users WHERE role = 'provider' LIMIT 5");
    $providers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "Providers:\n";
    print_r($providers);

    // Check if provider_doctors table has any data
    $stmt = $conn->query("SELECT * FROM provider_doctors LIMIT 5");
    $doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "\nDoctors:\n";
    print_r($doctors);

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>