<?php

$link = require_once 'db_connection.php';

$total_rows_read = 0;
$inserted_count = 0;
$skipped_count = 0;
$success_message = "";
$error_message = "";
$status = "error";

if (isset($_POST["import_data"]) && isset($_FILES["csv_file"])) {
    $file = $_FILES["csv_file"]["tmp_name"];
    
    $file_info = pathinfo($_FILES["csv_file"]["name"]);
    if (strtolower($file_info['extension']) !== 'csv') {
        $error_message = "Error: Only CSV files are allowed.";
    }

    if (!$error_message && ($handle = fopen($file, "r")) !== FALSE) {

        $headers = fgetcsv($handle); 
        
        // تجهيز الاستعلام مرة واحدة قبل الحلقة
        $stmt = $link->prepare("INSERT IGNORE INTO " . EMAIL_LIST_TABLE . " (email_address, signup_date, is_active) 
                                 VALUES (?, NOW(), 1)");

        if (!$stmt) {
            $error_message = "Database error: Could not prepare statement.";
        } else {
            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                $total_rows_read++;
                
                if (!isset($data[0]) || empty(trim($data[0]))) {
                    $skipped_count++;
                    continue;
                }
                
                $email = trim($data[0]); 
                
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $skipped_count++;
                    continue;
                }

                $stmt->bind_param("s", $email); 

                if ($stmt->execute()) {
                    if ($link->affected_rows > 0) {
                        $inserted_count++;
                    } else {
                        $skipped_count++;
                    }
                } else {
                    $skipped_count++;
                }
            }
            $stmt->close();
        }
        
        fclose($handle);

        if (!$error_message) {
            $success_message = "Import process completed successfully!";
            $status = "success";
        }

    } elseif (!$error_message) {
        $error_message = "Error: Could not open the uploaded file.";
    }
} else {
    $error_message = "Please use the upload form to submit a CSV file.";
}

if ($status === "error" && !$error_message) {
    $error_message = "An unexpected error occurred.";
}

$link->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Import Process Results</title>
    <link rel="stylesheet" href="import.css">
</head>
<body>
    <div class="container">
        <h1>Import Process Results</h1>
        
        <?php if ($status === "success"): ?>
            <p style='color:green; text-align:center; font-weight:bold;'><?php echo $success_message; ?></p>
        <?php elseif ($error_message): ?>
            <p style='color:red; text-align:center; font-weight:bold;'><?php echo $error_message; ?></p>
        <?php else: ?>
             <p style='color:red; text-align:center; font-weight:bold;'>An unexpected error occurred.</p>
        <?php endif; ?>

        <?php if ($status === "success" && $total_rows_read > 0): ?>
            <p>
                <span>Total rows read:</span>
                <span class="result-value"><?php echo $total_rows_read; ?></span>
            </p>
            
            <p>
                <span>New emails inserted:</span>
                <span class="result-value"><?php echo $inserted_count; ?></span>
            </p>

            <p>
                <span>Rows skipped (duplicates/errors):</span>
                <span class="result-value"><?php echo $skipped_count; ?></span>
            </p>
        <?php endif; ?>

        <button onclick="window.location.href='import_form.html'">Back to Import Form</button>

    </div>
</body>
</html>