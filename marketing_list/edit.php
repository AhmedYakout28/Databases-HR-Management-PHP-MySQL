<?php
require_once __DIR__ . '/../inc/config.php';
$pageTitle = 'Edit Marketing List';
require_once __DIR__ . '/../inc/header.php';

// Load all lists for the selector

$stmt = $pdo->query("SELECT id, list_name FROM marketing_list ORDER BY list_name");
$lists = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Load managers (employees with role = 'manager')
$mStmt = $pdo->prepare("SELECT id, first_name, last_name FROM employees WHERE LOWER(role) = 'manager' ORDER BY first_name");
$mStmt->execute();
$managers = $mStmt->fetchAll(PDO::FETCH_ASSOC);

$record = null;
if (isset($_GET['id']) && ctype_digit((string)$_GET['id'])) {
    $id = (int)$_GET['id'];

    // Fetch the selected marketing_list record
    $s = $pdo->prepare("SELECT * FROM marketing_list WHERE id = :id LIMIT 1");
    $s->execute([':id' => $id]);
    $record = $s->fetch(PDO::FETCH_ASSOC) ?: null;
}
?>

<div class="card-custom" style="max-width:720px;margin:20px auto;">
  <h4>Edit Marketing List</h4>

  <form method="get" action="edit.php" style="display:flex;gap:8px;align-items:center;">
    <label class="form-label m-0">Select a list</label>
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
    <form method="post" action="edit_action.php" style="margin-top:15px;">
      <input type="hidden" name="id" value="<?= (int)$record['id'] ?>">

      <div class="mb-3">
        <label class="form-label">List Name *</label>
        <input type="text" name="list_name" class="form-control" required value="<?= htmlspecialchars($record['list_name']) ?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Description</label>
        <input type="text" name="description" class="form-control" value="<?= htmlspecialchars($record['description'] ?? '') ?>">
      </div>

      <!-- Manager selector: show only employees with role = 'manager' -->
      <div class="mb-3">
        <label class="form-label">Manager</label>
        <select name="manager_id" class="form-select">
          <option value="">-- No Manager --</option>
          <?php foreach ($managers as $mgr): ?>
            <option value="<?= (int)$mgr['id'] ?>"
              <?= (isset($record['manager_id']) && $record['manager_id'] == $mgr['id']) ? 'selected' : '' ?>>
              <?= htmlspecialchars(trim($mgr['first_name'] . ' ' . $mgr['last_name'])) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <button class="btn btn-primary">Save</button>
      <a href="edit.php" class="btn btn-secondary">Cancel</a>
    </form>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>
