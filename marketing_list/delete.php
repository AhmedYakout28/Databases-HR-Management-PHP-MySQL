<?php
require_once __DIR__ . '/../inc/config.php';
$pageTitle = 'Delete Marketing List';
require_once __DIR__ . '/../inc/header.php';

$stmt = $pdo->query("SELECT id, list_name FROM marketing_list ORDER BY list_name");
$lists = $stmt->fetchAll(PDO::FETCH_ASSOC);

$record = null;
if (isset($_GET['id']) && ctype_digit((string)$_GET['id'])) {
    $id = (int)$_GET['id'];
    $s = $pdo->prepare("SELECT * FROM marketing_list WHERE id = :id LIMIT 1");
    $s->execute([':id' => $id]);
    $record = $s->fetch(PDO::FETCH_ASSOC) ?: null;
}
?>

<div class="card-custom" style="max-width:720px;margin:20px auto;">
  <h4>Delete Marketing List</h4>

  <form method="get" action="delete.php" style="display:flex;gap:8px;align-items:center;">
    <label class="form-label m-0">Select list</label>
    <select name="id" class="form-select">
      <option value="">-- choose --</option>
      <?php foreach ($lists as $l): ?>
        <option value="<?= (int)$l['id'] ?>" <?= isset($id) && $id == $l['id'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($l['list_name']) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <button class="btn btn-primary">Load</button>
    <a href="list.php" class="btn btn-secondary">Back</a>
  </form>

  <?php if ($record): ?>
    <div style="margin-top:15px;">
      <p>Are you sure you want to delete <strong><?= htmlspecialchars($record['list_name']) ?></strong>?</p>

      <form method="post" action="delete_action.php">
        <input type="hidden" name="id" value="<?= (int)$record['id'] ?>">
        <button class="btn btn-danger">Yes, delete</button>
        <a href="delete.php" class="btn btn-secondary">Cancel</a>
      </form>
    </div>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>
