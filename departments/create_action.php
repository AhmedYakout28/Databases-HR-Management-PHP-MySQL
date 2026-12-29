<?php
require_once __DIR__ . '/../inc/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: list.php');
    exit;
}

$name = trim($_POST['name'] ?? '');
$head_employee_id = isset($_POST['head_employee_id']) && $_POST['head_employee_id'] !== '' ? (int)$_POST['head_employee_id'] : null;

$errors = [];
if ($name === '') $errors[] = 'Department name is required.';
if (!empty($errors)) {
    $pageTitle = 'Add Department - Errors';
    require_once __DIR__ . '/../inc/header.php';
    echo '<div class="card-custom"><h4>Validation errors</h4><ul>';
    foreach ($errors as $err) echo '<li style="color:#ffb3b3;">' . htmlspecialchars($err) . '</li>';
    echo '</ul><p><a href="create.php" class="btn btn-secondary">Back</a></p></div>';
    require_once __DIR__ . '/../inc/footer.php';
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO departments (name, head_employee_id) VALUES (:name, :head)");
    $stmt->execute([':name' => $name, ':head' => $head_employee_id]);
} catch (PDOException $ex) {
    $msg = $ex->getMessage();
    $pageTitle = 'Add Department - Error';
    require_once __DIR__ . '/../inc/header.php';
    if (stripos($msg, 'Duplicate') !== false || stripos($msg, 'unique') !== false) {
        echo '<div class="card-custom"><h4>Error</h4><p style="color:#ffb3b3;">A department with that name already exists.</p><p><a href="create.php" class="btn btn-secondary">Back</a></p></div>';
    } else {
        echo '<div class="card-custom"><h4>Database error</h4><pre>' . htmlspecialchars($msg) . '</pre><p><a href="create.php" class="btn btn-secondary">Back</a></p></div>';
    }
    require_once __DIR__ . '/../inc/footer.php';
    exit;
}

header('Location: list.php?msg=created');
exit;
