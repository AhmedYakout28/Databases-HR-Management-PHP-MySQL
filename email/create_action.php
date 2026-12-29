<?php

ini_set('display_errors', 0);
error_reporting(0);

require_once __DIR__ . '/../inc/config.php'; // include DB config

// Simple POST input retrieval and validation
$email = trim($_POST['email_address'] ?? '');
$is_active = isset($_POST['is_active']) && $_POST['is_active'] ? 1 : 0;

// Basic validation
if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    // Redirect back with error (you can implement flash messages if you prefer)
    header('Location: list.php?err=invalid_email');
    exit;
}

try {
    $sql = "INSERT INTO email_list (email_address, signup_date, is_active)
            VALUES (:email, CURRENT_TIMESTAMP, :is_active)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':email' => $email,
        ':is_active' => $is_active
    ]);

    // Success redirect
    header('Location: list.php?msg=created');
    exit;

} catch (PDOException $ex) {
    // Handle duplicate email (unique constraint) or other DB errors
    $code = $ex->getCode();

    if ($code === '23000') {
        // Unique constraint violation (duplicate)
        header('Location: list.php?err=duplicate');
        exit;
    }

    // For unexpected DB errors, send a generic error code. Log details on server if needed.
    // You can log $ex->getMessage() to a file instead of exposing it.
    header('Location: list.php?err=db');
    exit;
}
