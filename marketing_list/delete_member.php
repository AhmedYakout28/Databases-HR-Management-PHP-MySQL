<?php
require_once __DIR__ . '/../inc/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: list.php");
    exit;
}

$list_id = isset($_POST['list_id']) ? (int)$_POST['list_id'] : 0;
$email_id = isset($_POST['email_id']) ? (int)$_POST['email_id'] : 0;

if ($list_id <= 0 || $email_id <= 0) {
    echo "<div class='card-custom'><p class='kv'>Invalid member info.</p></div>";
    exit;
}

try {
    $stmt = $pdo->prepare("DELETE FROM email_list_member WHERE list_id = :l AND email_id = :e");
    $stmt->execute([
        ':l' => $list_id,
        ':e' => $email_id
    ]);

    header("Location: members.php?id=$list_id&msg=deleted");
    exit;

} catch (PDOException $ex) {
    require_once __DIR__ . '/../inc/header.php';

    echo "<div class='card-custom'><h4>Error</h4>";
    echo "<p style='color:#ffb3b3;'>Database error while deleting member.</p>";
    echo "<pre>" . htmlspecialchars($ex->getMessage()) . "</pre>";
    echo "<a href='members.php?id=$list_id' class='btn btn-secondary mt-3'>Back</a></div>";

    require_once __DIR__ . '/../inc/footer.php';
    exit;
}
