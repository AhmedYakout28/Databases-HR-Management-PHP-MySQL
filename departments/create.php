<?php
require_once __DIR__ . '/../inc/config.php';
$pageTitle = 'Add Department';
require_once __DIR__ . '/../inc/header.php';

// Load employees for possible head selection (optional)
$stmt = $pdo->query("SELECT id, first_name, last_name, email FROM employees ORDER BY first_name, last_name");
$employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="card-custom" style="max-width:720px;margin:20px auto;">
  <h4>Add Department</h4>

  <form action="create_action.php" method="post" style="margin-top:12px;">
    <div class="mb-3">
      <label class="form-label">Department name *</label>
      <input type="text" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Head employee </label>
      <select name="head_employee_id" class="form-select">
        <option value="">-- no head --</option>
        <?php foreach ($employees as $e): ?>
          <option value="<?= (int)$e['id'] ?>"><?= htmlspecialchars($e['first_name'] . ' ' . ($e['last_name'] ?? '') . ' — ' . $e['email']) ?></option>
        <?php endforeach; ?>
      </select>
      <div class="kv">If you select a head, triggers will validate that the employee belongs to this department.</div>
    </div>

    <div class="d-flex gap-2">
      <button class="btn btn-primary" type="submit">Create</button>
      <a href="list.php" class="btn btn-secondary">Cancel</a>
    </div>
  </form>
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>
