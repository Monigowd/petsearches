<?php
include "config/db.php";

$queries = [
    "ALTER TABLE `adoption_requests` ADD COLUMN `full_name` VARCHAR(255) NOT NULL AFTER `requester_id`;",
    "ALTER TABLE `adoption_requests` ADD COLUMN `phone_number` VARCHAR(20) NOT NULL AFTER `full_name`;",
    "ALTER TABLE `adoption_requests` ADD COLUMN `address` TEXT NOT NULL AFTER `phone_number`;",
    "ALTER TABLE `adoption_requests` ADD COLUMN `city` VARCHAR(100) NOT NULL AFTER `address`;",
    "ALTER TABLE `adoption_requests` ADD COLUMN `pincode` VARCHAR(10) NOT NULL AFTER `city`;",
    "ALTER TABLE `adoption_requests` ADD COLUMN `delivery_instructions` TEXT DEFAULT NULL AFTER `pincode`;",
    "ALTER TABLE `adoption_requests` ADD COLUMN `payment_method` ENUM('online','cash_on_delivery') NOT NULL AFTER `delivery_instructions`;",
    "ALTER TABLE `adoption_requests` ADD COLUMN `payment_status` ENUM('pending','completed') DEFAULT 'pending' AFTER `payment_method`;"
];

foreach ($queries as $query) {
    try {
        $conn->exec($query);
        echo "Executed: $query\n";
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }
}

echo "Database update complete.";
?>