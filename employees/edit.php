<?php
// edit.php
// Edit employee page (selector + form)

require_once __DIR__ . '/../inc/config.php';
$pageTitle = 'Edit Employee';
require_once __DIR__ . '/../inc/header.php';

// Load employees for selector
$empStmt = $pdo->query("SELECT id, first_name, last_name, email FROM employees ORDER BY first_name, last_name");
$employees = $empStmt->fetchAll(PDO::FETCH_ASSOC);

// Load departments for department dropdown
$deptStmt = $pdo->query("SELECT id, name FROM departments ORDER BY name ASC");
$departments = $deptStmt->fetchAll(PDO::FETCH_ASSOC);

// If an employee is selected via GET, load its data
$employee = null;
if (isset($_GET['id']) && ctype_digit((string)$_GET['id'])) {
    $id = (int)$_GET['id'];
    $s = $pdo->prepare("SELECT * FROM employees WHERE id = :id LIMIT 1");
    $s->execute([':id' => $id]);
    $employee = $s->fetch(PDO::FETCH_ASSOC) ?: null;
}
?>

<div class="card-custom" style="max-width:820px;margin:20px auto;">
    <h4>Edit Employee</h4>

    <!-- Top selector -->
    <form method="get" action="edit.php" style="margin-top:12px; display:flex; gap:8px; align-items:center;">
      <label class="form-label m-0">Select employee</label>
      <select name="id" class="form-select" style="flex:1;">
        <option value="">-- choose employee --</option>
        <?php foreach ($employees as $e): ?>
          <option value="<?= (int)$e['id'] ?>" <?= ($employee && $employee['id']==$e['id']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($e['first_name'].' '.$e['last_name'].' ('.$e['email'].')') ?>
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
      <!-- Edit form -->
      <form action="edit_action.php" method="post" style="margin-top:15px;">
        <input type="hidden" name="id" value="<?= (int)$employee['id'] ?>">

        <!-- First Name -->
        <div class="mb-3">
            <label class="form-label">First Name *</label>
            <input type="text" name="first_name" class="form-control" required
                   value="<?= htmlspecialchars($employee['first_name'] ?? '') ?>">
        </div>

        <!-- Last Name -->
        <div class="mb-3">
            <label class="form-label">Last Name</label>
            <input type="text" name="last_name" class="form-control"
                   value="<?= htmlspecialchars($employee['last_name'] ?? '') ?>">
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label class="form-label">Email *</label>
            <input type="email" name="email" class="form-control" required
                   value="<?= htmlspecialchars($employee['email'] ?? '') ?>">
        </div>

        <!-- Phone -->
        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control"
                   value="<?= htmlspecialchars($employee['phone'] ?? '') ?>">
        </div>

        <!-- Department dropdown -->
        <div class="mb-3">
            <label class="form-label">Department</label>
            <select name="department_id" class="form-select">
                <?php foreach ($departments as $d): ?>
                    <option value="<?= (int)$d['id'] ?>"
                        <?= (isset($employee['department_id']) && $employee['department_id'] == $d['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($d['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Address -->
        <div class="mb-3">
            <label class="form-label">Address</label>
            <input type="text" name="address" class="form-control"
                   value="<?= htmlspecialchars($employee['address'] ?? '') ?>">
        </div>

        <!-- Role -->
        <div class="mb-3">
            <label class="form-label">Role *</label>
            <select name="role" class="form-select" required>
                <option value="employee" <?= (isset($employee['role']) && $employee['role']==='employee') ? 'selected' : '' ?>>Employee</option>
                <option value="supervisor" <?= (isset($employee['role']) && $employee['role']==='supervisor') ? 'selected' : '' ?>>Supervisor</option>
                <option value="admin" <?= (isset($employee['role']) && $employee['role']==='admin') ? 'selected' : '' ?>>Admin</option>
                <option value="head" <?= (isset($employee['role']) && $employee['role']==='head') ? 'selected' : '' ?>>Head</option>
                <option value="manager" <?= (isset($employee['role']) && $employee['role']==='manager') ? 'selected' : '' ?>>Manager</option>
            </select>
        </div>

        <!-- Supervising department (optional) -->
        <div class="mb-3">
            <label class="form-label">Supervising department (optional)</label>
            <select name="supervising_dep_id" class="form-select">
                <option value="">-- none --</option>
                <?php foreach ($departments as $d): ?>
                    <option value="<?= (int)$d['id'] ?>" <?= (isset($employee['supervising_dep_id']) && $employee['supervising_dep_id'] == $d['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($d['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Buttons -->
        <div class="d-flex gap-2">
          <button class="btn btn-primary">Save</button>
          <a href="edit.php" class="btn btn-secondary">Cancel</a>
        </div>
      </form>
    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>
