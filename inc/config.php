<?php

$DB_HOST = '127.0.0.1';   
$DB_NAME = 'company_db';  // Database name
$DB_USER = 'root';        // Default user 
$DB_PASS = '';            

try {
    // Create a new PDO connection with UTF-8 encoding
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,       // Throw exceptions on errors
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,  // Fetch rows as associative arrays
        ]
    );

} catch (PDOException $e) {
    // If connection fails, stop execution and show error message
    die("Database connection failed: " . $e->getMessage());
}
