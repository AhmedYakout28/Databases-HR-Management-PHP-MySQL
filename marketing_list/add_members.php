<?php
require_once __DIR__ . '/../inc/config.php';
$pageTitle = 'Add Member';
require_once __DIR__ . '/../inc/header.php';

// get list id
$list_id = isset($_GET['id']) && ctype_digit($_GET['id']) ? (int)$_GET['id'] : 0;

if ($list_id <= 0) {
    echo '<div class="card-custom">Invalid list ID <a href="list.php">Back</a></div>';
    require_once __DIR__ . '/../inc/footer.php';
    exit;
}

// load list info
$stmt = $pdo->prepare("SELECT id, list_name FROM marketing_list WHERE id = ?");
$stmt->execute([$list_id]);
$list = $stmt->fetch();

if (!$list) {
    echo '<div class="card-custom">List not found <a href="list.php">Back</a></div>';
    require_once __DIR__ . '/../inc/footer.php';
    exit;
}

// load emails
$emails = $pdo->query("SELECT id, email_address FROM email_list ORDER BY email_address")
              ->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="card-custom" style="max-width:700px;margin:20px auto;">
  <h4>Add Member to: <?= htmlspecialchars($list['list_name']) ?></h4>

  <form action="add_members_action.php" method="post" class="mt-3 d-flex gap-2">

    <input type="hidden" name="list_id" value="<?= $list['id'] ?>">

    <select name="email_id" class="form-select" required>
      <option value="">-- choose email --</option>
      <?php foreach ($emails as $e): ?>
        <option value="<?= $e['id'] ?>"><?= htmlspecialchars($e['email_address']) ?></option>
      <?php endforeach; ?>
    </select>

    <button class="btn btn-primary">Add</button>
    <a href="members.php?id=<?= $list['id'] ?>" class="btn btn-secondary">Cancel</a>
  </form>
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>
