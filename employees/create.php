<?php
// create.php
// Add new employee form

require_once __DIR__ . '/../inc/config.php';
$pageTitle = 'Add Employee';
require_once __DIR__ . '/../inc/header.php';

// Load departments for dropdown
$deptStmt = $pdo->query("SELECT id, name FROM departments ORDER BY name ASC");
$departments = $deptStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="card-custom" style="max-width:820px;margin:20px auto;">
  <h4>Add Employee</h4>

  <form action="create_action.php" method="post" style="margin-top:12px;">
    <div class="mb-3">
      <label class="form-label">First Name *</label>
      <input type="text" name="first_name" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Last Name</label>
      <input type="text" name="last_name" class="form-control">
    </div>

    <div class="mb-3">
      <label class="form-label">Email *</label>
      <input type="email" name="email" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Phone</label>
      <input type="text" name="phone" class="form-control">
    </div>

    <div class="mb-3">
      <label class="form-label">Department *</label>
      <select name="department_id" class="form-select">
        <?php foreach ($departments as $d): ?>
          <option value="<?= (int)$d['id'] ?>"><?= htmlspecialchars($d['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Address</label>
      <input type="text" name="address" class="form-control">
    </div>

    <div class="mb-3">
      <label class="form-label">Role</label>
      <select name="role" class="form-select">
        <option value="employee">Employee</option>
        <option value="supervisor">Supervisor</option>
        <option value="admin">Admin</option>
        <option value="head">Head</option>
        <option value="manager">Manager</option>
      </select>
    </div>

    <!-- Optional: supervising_dep_id if you want to set them as supervisor for a department -->
    <div class="mb-3">
      <label class="form-label">Supervising department (optional)</label>
      <select name="supervising_dep_id" class="form-select">
        <option value="">-- none --</option>
        <?php foreach ($departments as $d): ?>
          <option value="<?= (int)$d['id'] ?>"><?= htmlspecialchars($d['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="d-flex gap-2">
      <button class="btn btn-primary" type="submit">Create</button>
      <a href="list.php" class="btn btn-secondary">Cancel</a>
    </div>
  </form>
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>
