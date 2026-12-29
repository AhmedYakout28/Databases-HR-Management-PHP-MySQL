<?php
// delete_action.php
// Process deletion POST, handle triggers and errors.

require_once __DIR__ . '/../inc/config.php';

// Only accept POST to perform delete
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: list.php?err=invalid_method');
    exit;
}

// Validate id from POST
$id = isset($_POST['id']) && ctype_digit((string)$_POST['id']) ? (int)$_POST['id'] : 0;
if ($id <= 0) {
    header('Location: list.php?err=invalid_id');
    exit;
}

// Optional: fetch for clarity and UX
try {
    $fetch = $pdo->prepare("SELECT id, first_name, last_name, role FROM employees WHERE id = :id LIMIT 1");
    $fetch->execute([':id' => $id]);
    $emp = $fetch->fetch(PDO::FETCH_ASSOC);
    if (!$emp) {
        header('Location: list.php?err=notfound');
        exit;
    }
} catch (PDOException $ex) {
    header('Location: list.php?err=db');
    exit;
}

// Attempt delete
try {
    $stmt = $pdo->prepare("DELETE FROM employees WHERE id = :id");
    $stmt->execute([':id' => $id]);

    if ($stmt->rowCount() === 0) {
        // Nothing deleted — likely prevented by trigger/constraint
        $pageTitle = 'Delete failed';
        require_once __DIR__ . '/../inc/header.php';
        echo '<div class="card-custom"><h4>Delete failed</h4>';
        echo '<p style="color:#ffb3b3;">The employee was not deleted. Possible reasons:</p>';
        echo '<ul><li>The employee no longer exists.</li><li>A database trigger or constraint prevented the deletion.</li></ul>';
        echo '<p><a href="list.php" class="btn btn-secondary">Back to list</a></p></div>';
        require_once __DIR__ . '/../inc/footer.php';
        exit;
    }

    header('Location: list.php?msg=deleted');
    exit;

} catch (PDOException $ex) {
    $code = $ex->getCode();
    $msg = $ex->getMessage();

    if ($code === '45000' || stripos($msg, 'Cannot delete') !== false || stripos($msg, 'supervisor') !== false || stripos($msg, 'department head') !== false) {
        $pageTitle = 'Delete blocked';
        require_once __DIR__ . '/../inc/header.php';
        echo '<div class="card-custom"><h4>Cannot delete employee</h4>';
        echo '<p style="color:#ffb3b3;">A business rule prevented deletion:</p>';
        echo '<pre style="white-space:pre-wrap;color:#f88;background:#111;padding:8px;border-radius:6px;">' . htmlspecialchars($msg) . '</pre>';
        echo '<p><a href="list.php" class="btn btn-secondary">Back to list</a></p></div>';
        require_once __DIR__ . '/../inc/footer.php';
        exit;
    }

    $pageTitle = 'Delete error';
    require_once __DIR__ . '/../inc/header.php';
    echo '<div class="card-custom"><h4>Database error</h4>';
    echo '<pre style="color:#f88;background:#111;padding:8px;border-radius:6px;">' . htmlspecialchars($msg) . '</pre>';
    echo '<p><a href="list.php" class="btn btn-secondary">Back to list</a></p></div>';
    require_once __DIR__ . '/../inc/footer.php';
    exit;
}
