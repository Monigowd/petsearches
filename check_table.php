<?php
include 'config/db.php';

try {
    $stmt = $pdo->query("DESCRIBE pets");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "Current pets table structure:\n";
    foreach ($columns as $column) {
        echo "- {$column['Field']}: {$column['Type']} " . ($column['Null'] === 'YES' ? 'NULL' : 'NOT NULL') . "\n";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>