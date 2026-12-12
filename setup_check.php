<?php
header('Content-Type: application/json');

// Check database connection
try {
    $conn = new PDO(
        "mysql:host=localhost;dbname=pet_search",
        "root",
        ""
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Check key tables
    $tables = ['users', 'pets', 'adoption_requests', 'appointments'];
    $results = [];
    
    foreach ($tables as $table) {
        try {
            $stmt = $conn->query("SELECT COUNT(*) FROM $table");
            $count = $stmt->fetchColumn();
            $results[$table] = "✓ OK ($count records)";
        } catch (Exception $e) {
            $results[$table] = "✗ Missing";
        }
    }
    
    echo json_encode([
        'status' => 'success',
        'message' => 'Database connection successful',
        'tables' => $results
    ], JSON_PRETTY_PRINT);
    
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database connection failed: ' . $e->getMessage()
    ], JSON_PRETTY_PRINT);
}
?>
