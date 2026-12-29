<?php
require_once __DIR__ . '/../inc/config.php';
$pageTitle = 'Edit Department';
require_once __DIR__ . '/../inc/header.php';

// Load employees for head selector
$empStmt = $pdo->query("SELECT id, first_name, last_name, email FROM employees ORDER BY first_name, last_name");
$employees = $empStmt->fetchAll(PDO::FETCH_ASSOC);

// Load departments for dropdown
$depStmt = $pdo->query("SELECT id, name FROM departments ORDER BY name ASC");
$departments = $depStmt->fetchAll(PDO::FETCH_ASSOC);

$dept = null;
if (isset($_GET['id']) && ctype_digit((string)$_GET['id'])) {
    $id = (int)$_GET['id'];
    $s = $pdo->prepare("SELECT * FROM departments WHERE id = :id LIMIT 1");
    $s->execute([':id' => $id]);
    $dept = $s->fetch(PDO::FETCH_ASSOC) ?: null;
}
?>

<div class="card-custom" style="max-width:820px;margin:20px auto;">
  <h4>Edit Department</h4>

  <form method="get" action="edit.php" style="display:flex; gap:8px; align-items:center;">
    <label class="form-label m-0">Select department</label>
    <select name="id" class="form-select" style="flex:1;">
      <option value="">-- choose department --</option>
      <?php foreach ($departments as $d): ?>
        <option value="<?= (int)$d['id'] ?>" <?= ($dept && $dept['id']==$d['id']) ? 'selected' : '' ?>>
          <?= htmlspecialchars($d['name']) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <button class="btn btn-primary">Load</button>
    <a href="list.php" class="btn btn-secondary">Back</a>
  </form>

  <?php if ($dept): ?>
    <form method="post" action="edit_action.php" style="margin-top:12px;">
      <input type="hidden" name="id" value="<?= (int)$dept['id'] ?>">
      <div class="mb-3">
        <label class="form-label">Name *</label>
        <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($dept['name']) ?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Head employee (optional)</label>
        <select name="head_employee_id" class="form-select">
          <option value="">-- no head --</option>
          <?php foreach ($employees as $e): ?>
            <option value="<?= (int)$e['id'] ?>" <?= (isset($dept['head_employee_id']) && $dept['head_employee_id']==$e['id']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($e['first_name'] . ' ' . ($e['last_name'] ?? '') . ' — ' . $e['email']) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <div class="kv">If selected, DB trigger will verify employee belongs to this department (may raise error).</div>
      </div>

      <div class="d-flex gap-2">
        <button class="btn btn-primary">Save</button>
        <a href="edit.php" class="btn btn-secondary">Cancel</a>
      </div>
    </form>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>
