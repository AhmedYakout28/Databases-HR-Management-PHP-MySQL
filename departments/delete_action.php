<?php
require_once __DIR__ . '/../inc/config.php';

// Only POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: list.php?err=invalid_method');
    exit;
}

$id = isset($_POST['id']) && ctype_digit((string)$_POST['id']) ? (int)$_POST['id'] : 0;
if ($id <= 0) {
    header('Location: list.php?err=invalid_id');
    exit;
}

// Optional: fetch for clarity
try {
    $fetch = $pdo->prepare("SELECT id, name FROM departments WHERE id = :id LIMIT 1");
    $fetch->execute([':id' => $id]);
    $dep = $fetch->fetch(PDO::FETCH_ASSOC);
    if (!$dep) {
        header('Location: list.php?err=notfound');
        exit;
    }
} catch (PDOException $ex) {
    header('Location: list.php?err=db');
    exit;
}

try {
    $stmt = $pdo->prepare("DELETE FROM departments WHERE id = :id");
    $stmt->execute([':id' => $id]);

    if ($stmt->rowCount() === 0) {
        // Nothing deleted — might be prevented by FK or triggers (e.g. ON DELETE RESTRICT / business rules)
        $pageTitle = 'Delete failed';
        require_once __DIR__ . '/../inc/header.php';
        echo '<div class="card-custom"><h4>Delete failed</h4>';
        echo '<p style="color:#ffb3b3;">The department was not deleted. Possible reasons:</p>';
        echo '<ul><li>There are employees linked to this department (DB FK or policies).</li><li>A business rule prevented deletion (see triggers).</li></ul>';
        echo '<p><a href="list.php" class="btn btn-secondary">Back to list</a></p></div>';
        require_once __DIR__ . '/../inc/footer.php';
        exit;
    }

    header('Location: list.php?msg=deleted');
    exit;

} catch (PDOException $ex) {
    $code = $ex->getCode();
    $msg = $ex->getMessage();

    // If triggers raised SQLSTATE 45000, show the message
    if ($code === '45000' || stripos($msg, 'Cannot') !== false || stripos($msg, 'supervisor') !== false) {
        $pageTitle = 'Delete blocked';
        require_once __DIR__ . '/../inc/header.php';
        echo '<div class="card-custom"><h4>Cannot delete department</h4>';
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
