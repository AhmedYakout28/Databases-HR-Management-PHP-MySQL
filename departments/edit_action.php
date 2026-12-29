<?php
require_once __DIR__ . '/../inc/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: edit.php');
    exit;
}

$id = isset($_POST['id']) && ctype_digit((string)$_POST['id']) ? (int)$_POST['id'] : 0;
$name = trim($_POST['name'] ?? '');
$head_employee_id = isset($_POST['head_employee_id']) && $_POST['head_employee_id'] !== '' ? (int)$_POST['head_employee_id'] : null;

$errors = [];
if ($id <= 0) $errors[] = 'Invalid department id.';
if ($name === '') $errors[] = 'Department name is required.';

if (!empty($errors)) {
    $pageTitle = 'Edit Department - Errors';
    require_once __DIR__ . '/../inc/header.php';
    echo '<div class="card-custom"><h4>Validation errors</h4><ul>';
    foreach ($errors as $err) echo '<li style="color:#ffb3b3;">' . htmlspecialchars($err) . '</li>';
    echo '</ul><p><a href="edit.php?id=' . $id . '" class="btn btn-secondary">Back</a></p></div>';
    require_once __DIR__ . '/../inc/footer.php';
    exit;
}

try {
    $stmt = $pdo->prepare("UPDATE departments SET name = :name, head_employee_id = :head WHERE id = :id");
    $stmt->execute([':name' => $name, ':head' => $head_employee_id, ':id' => $id]);
} catch (PDOException $ex) {
    $msg = $ex->getMessage();
    $pageTitle = 'Edit Department - Error';
    require_once __DIR__ . '/../inc/header.php';
    // Trigger might throw SQLSTATE '45000' with user-friendly message
    if ($ex->getCode() === '45000') {
        echo '<div class="card-custom"><h4>Business rule violation</h4>';
        echo '<p style="color:#ffb3b3;">' . htmlspecialchars($msg) . '</p>';
        echo '<p><a href="edit.php?id=' . $id . '" class="btn btn-secondary">Back</a></p></div>';
    } else {
        echo '<div class="card-custom"><h4>Database error</h4><pre>' . htmlspecialchars($msg) . '</pre><p><a href="edit.php?id=' . $id . '" class="btn btn-secondary">Back</a></p></div>';
    }
    require_once __DIR__ . '/../inc/footer.php';
    exit;
}

header('Location: list.php?msg=updated');
exit;
