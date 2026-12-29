<?php
require_once __DIR__ . '/../inc/config.php';
$pageTitle = 'Delete Department';
require_once __DIR__ . '/../inc/header.php';

// Load departments for selector
$depStmt = $pdo->query("SELECT id, name FROM departments ORDER BY name ASC");
$departments = $depStmt->fetchAll(PDO::FETCH_ASSOC);

$department = null;
if (isset($_GET['id']) && ctype_digit((string)$_GET['id'])) {
    $id = (int)$_GET['id'];
    $s = $pdo->prepare("SELECT id, name, head_employee_id, created_at FROM departments WHERE id = :id LIMIT 1");
    $s->execute([':id' => $id]);
    $department = $s->fetch(PDO::FETCH_ASSOC) ?: null;
}
?>

<div class="card-custom" style="max-width:820px;margin:20px auto;">
  <h4>Delete Department</h4>

  <form method="get" action="delete.php" style="display:flex; gap:8px; align-items:center;">
    <label class="form-label m-0">Select department</label>
    <select name="id" class="form-select" style="flex:1;">
      <option value="">-- choose department --</option>
      <?php foreach ($departments as $d): ?>
        <option value="<?= (int)$d['id'] ?>" <?= (isset($id) && $id == $d['id']) ? 'selected' : '' ?>>
          <?= htmlspecialchars($d['name']) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <button class="btn btn-primary">Load</button>
    <a href="list.php" class="btn btn-secondary">Back</a>
  </form>

  <?php if ($department): ?>
    <div style="margin-top:12px;">
      <h5>Confirm delete</h5>
      <p>Are you sure you want to delete department <strong><?= htmlspecialchars($department['name']) ?></strong>?</p>
      <form method="post" action="delete_action.php">
        <input type="hidden" name="id" value="<?= (int)$department['id'] ?>">
        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-danger">Yes, delete</button>
          <a href="delete.php" class="btn btn-secondary">Cancel</a>
        </div>
      </form>
    </div>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>
