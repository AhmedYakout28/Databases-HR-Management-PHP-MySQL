<?php

require_once __DIR__ . '/../inc/config.php';
$pageTitle = 'Departments';
require_once __DIR__ . '/../inc/header.php';

// Fetch departments with head employee name
$stmt = $pdo->query("
    SELECT 
        d.id, 
        d.name, 
        d.created_at, 
        d.head_employee_id,
        CONCAT(h.first_name, ' ', COALESCE(h.last_name, '')) AS head_name
    FROM departments d
    LEFT JOIN employees h 
        ON d.head_employee_id = h.id
    ORDER BY d.name ASC
");



$departments = $stmt->fetchAll();
?>

<div class="card-custom">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <h4 class="m-0">Departments</h4>
      <a href="create.php" class="btn btn-sm btn-primary">Add Department</a>
      <a href="edit.php" class="btn btn-sm btn-primary">Edit Department</a>
      <a href="delete.php" class="btn btn-sm btn-danger">Delete Department</a>
    </div>

    <div>
      <a href="managed_via_phpmyadmin.php" class="btn btn-sm btn-primary">Manage Data</a>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table align-middle">
      <thead>
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Head</th>
          <th>Created At</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($departments)): ?>
          <tr>
            <td colspan="4" class="empty-state">
              No departments found. Add departments .
            </td>
          </tr>
        <?php else: foreach ($departments as $d): ?>
          <tr>
            <td><?= htmlspecialchars($d['id']) ?></td>
            <td><?= htmlspecialchars($d['name']) ?></td>
            <td><?= htmlspecialchars($d['head_name'] ?? '—') ?></td>
            <td><?= htmlspecialchars($d['created_at']) ?></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>
