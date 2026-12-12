<?php
require '../config/db.php';

$conn->query("
UPDATE pet_vaccinations 
SET status='overdue' 
WHERE due_date < CURDATE() AND (given_date IS NULL OR given_date='')
");
