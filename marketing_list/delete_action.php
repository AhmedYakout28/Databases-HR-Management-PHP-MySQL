<?php
require_once __DIR__ . '/../inc/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: list.php?err=invalid_method");
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($id <= 0) {
    header("Location: list.php?err=invalid_id");
    exit;
}

try {
    $stmt = $pdo->prepare("DELETE FROM marketing_list WHERE id = :id");
    $stmt->execute([':id' => $id]);

    if ($stmt->rowCount() === 0) {
        header("Location: list.php?err=notfound");
        exit;
    }

} catch (PDOException $ex) {
    $pageTitle = "Error";
    require_once __DIR__ . '/../inc/header.php';
    echo "<div class='card-custom'><pre>{$ex->getMessage()}</pre></div>";
    require_once __DIR__ . '/../inc/footer.php';
    exit;
}

header("Location: list.php?msg=deleted");
exit;
