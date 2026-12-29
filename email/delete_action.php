<?php

require_once __DIR__ . '/../inc/config.php';
$pageTitle = "Delete Email";
require_once __DIR__ . '/../inc/header.php';

// If POST perform delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) && ctype_digit((string)$_POST['id']) ? (int)$_POST['id'] : 0;
    if ($id <= 0) {
        echo '<div class="card-custom"><p style="color:#ff6666;">Invalid selection.</p><p><a href="delete.php" class="btn btn-secondary">Back</a></p></div>';
        require_once __DIR__ . '/../inc/footer.php';
        exit;
    }

    try {
        $st = $pdo->prepare("DELETE FROM email_list WHERE id = :id");
        $st->execute([':id' => $id]);
        header('Location: list.php?msg=deleted');
        exit;
    } catch (PDOException $ex) {
        echo '<div class="card-custom"><h4>Delete failed</h4>';
        echo '<p style="color:#ffb3b3;">Unable to delete this record. It may be referenced by other records.</p>';
        echo '<pre style="color:#f88;background:#111;padding:8px;border-radius:6px;">' . htmlspecialchars($ex->getMessage()) . '</pre>';
        echo '<p><a href="delete.php" class="btn btn-secondary">Back</a></p></div>';
        require_once __DIR__ . '/../inc/footer.php';
        exit;
    }
}

// Otherwise: GET  show confirmation form
$id = isset($_GET['id']) && ctype_digit((string)$_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    echo '<div class="card-custom"><p style="color:#ff6666;">No record selected.</p><p><a href="delete.php" class="btn btn-secondary">Back</a></p></div>';
    require_once __DIR__ . '/../inc/footer.php';
    exit;
}

// load record
$stmt = $pdo->prepare("SELECT * FROM email_list WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row) {
    echo '<div class="card-custom"><p style="color:#ff6666;">Record not found.</p><p><a href="delete.php" class="btn btn-secondary">Back</a></p></div>';
    require_once __DIR__ . '/../inc/footer.php';
    exit;
}
?>

<div class="card-custom" style="max-width:800px;margin:20px auto;">
  <h4>Confirm Delete</h4>

  <p>Are you sure you want to delete this email?</p>

  <table class="table" style="max-width:700px;">
    <tr><th>Email</th><td><?= htmlspecialchars($row['email_address']) ?></td></tr>
    <tr><th>Signup date</th><td><?= htmlspecialchars($row['signup_date']) ?></td></tr>
    <tr><th>Active</th><td><?= $row['is_active'] ? 'Yes' : 'No' ?></td></tr>
  </table>

  <form method="post" action="delete_action.php" style="display:flex;gap:8px;align-items:center;">
    <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
    <button type="submit" class="btn btn-danger">Yes — Delete</button>
    <a href="delete.php" class="btn btn-secondary">Cancel</a>
  </form>
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>
