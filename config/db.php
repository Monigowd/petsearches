<?php

$conn = new PDO(
    "mysql:host=localhost;dbname=pet_search_db;charset=utf8mb4",
    "root",
    ""
);

$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$conn->exec(
    "CREATE TABLE IF NOT EXISTS settings (
        setting_key VARCHAR(100) NOT NULL PRIMARY KEY,
        setting_value TEXT NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci"
);

$pdo = $conn;

// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
