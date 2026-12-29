<?php
// delete.php
// Page to select an employee (dropdown) and confirm deletion.

require_once __DIR__ . '/../inc/config.php';
$pageTitle = 'Delete Employee';
require_once __DIR__ . '/../inc/header.php';

// Load employees for selector (id + name)
$empStmt = $pdo->query("SELECT id, first_name, last_name, email FROM employees ORDER BY first_name, last_name");
$employees = $empStmt->fetchAll(PDO::FETCH_ASSOC);

// If an id is provided via GET (from selector or link), load that record
$employee = null;
if (isset($_GET['id']) && ctype_digit((string)$_GET['id'])) {
    $id = (int)$_GET['id'];
    $s = $pdo->prepare("SELECT id, first_name, last_name, email, phone, role, address, created_at FROM employees WHERE id = :id LIMIT 1");
    $s->execute([':id' => $id]);
    $employee = $s->fetch(PDO::FETCH_ASSOC) ?: null;
}
?>

<div class="card-custom" style="max-width:820px;margin:20px auto;">
    <h4>Delete Employee</h4>

    <!-- Top selector -->
    <form method="get" action="delete.php" style="margin-top:12px; display:flex; gap:8px; align-items:center;">
      <label class="form-label m-0">Select employee</label>

      <select name="id" class="form-select" style="flex:1;">
        <option value="">-- choose employee to delete --</option>
        <?php foreach ($employees as $e): ?>
          <option value="<?= (int)$e['id'] ?>" <?= (isset($id) && $id == $e['id']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($e['first_name'] . ' ' . ($e['last_name'] ?? '') . ' — ' . $e['email']) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <button class="btn btn-primary">Load</button>
      <a href="list.php" class="btn btn-secondary">Back to list</a>
    </form>

    <?php if ($employee === null && isset($_GET['id'])): ?>
      <div class="card-custom" style="margin-top:12px;">
        <p style="color:#ffb3b3;">Employee not found.</p>
      </div>
    <?php endif; ?>

    <?php if ($employee): ?>
      <!-- Confirmation block -->
      <div style="margin-top:15px;">
        <h5>Confirm delete</h5>
        <p>Are you sure you want to delete this employee?</p>

        <ul>
          <li><strong>ID:</strong> <?= (int)$employee['id'] ?></li>
          <li><strong>Name:</strong> <?= htmlspecialchars($employee['first_name'] . ' ' . ($employee['last_name'] ?? '')) ?></li>
          <li><strong>Email:</strong> <?= htmlspecialchars($employee['email']) ?></li>
          <li><strong>Phone:</strong> <?= htmlspecialchars($employee['phone'] ?? '—') ?></li>
          <li><strong>Role:</strong> <?= htmlspecialchars($employee['role'] ?? '—') ?></li>
          <li><strong>Address:</strong> <?= htmlspecialchars($employee['address'] ?? '—') ?></li>
          <li><strong>Created:</strong> <?= htmlspecialchars($employee['created_at'] ?? '—') ?></li>
        </ul>

        <form method="post" action="delete_action.php" style="margin-top:12px;">
          <input type="hidden" name="id" value="<?= (int)$employee['id'] ?>">
          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-danger">Yes, delete</button>
            <a href="delete.php" class="btn btn-secondary">Cancel</a>
          </div>
        </form>
      </div>
    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>
