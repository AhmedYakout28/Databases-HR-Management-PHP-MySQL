<?php

require_once __DIR__ . '/../inc/config.php';
$pageTitle = 'Employees';
require_once __DIR__ . '/../inc/header.php';

$stmt = $pdo->query("
    SELECT 
        e.id, 
        e.first_name, 
        e.last_name, 
        e.email, 
        e.phone, 
        e.address,
        e.role, 
        e.created_at, 
        e.department_id,
        e.supervising_dep_id,

        d1.name AS dept_name,               -- main department name
        d2.name AS supervising_dept_name    -- supervising department name

    FROM employees e
    LEFT JOIN departments d1 
        ON e.department_id = d1.id
    LEFT JOIN departments d2 
        ON e.supervising_dep_id = d2.id

    ORDER BY e.created_at DESC
");

$employees = $stmt->fetchAll();
?>

<div class="card-custom">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <h2 class="m-0">Employees</h2>

      <a href="create.php" class="btn btn-sm btn-primary">Add Employee</a>
      <a href="edit.php" class="btn btn-sm btn-primary">Update Employee</a>
      <a href="delete.php" class="btn btn-sm btn-danger">Delete Employee</a>

      
</form>

    </div>

    <div>
      <!-- Manage Data button leads to internal placeholder page -->
      <a href="managed_via_phpmyadmin.php" class="btn btn-sm btn-primary">Manage Data</a>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table align-middle">
      <thead>
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Department</th>
          <th>role</th>
          <th>Address</th>
          <th>Created At</th>
          <th>Supervising At</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($employees)): ?>
          <tr>
            <td colspan="8" class="empty-state">
              No employees found. Records are expected to be added via phpMyAdmin.
            </td>
          </tr>
        <?php else: foreach ($employees as $e): ?>
          <tr>
            <td><?= htmlspecialchars($e['id']) ?></td>
            <td><?= htmlspecialchars(trim($e['first_name'] . ' ' . ($e['last_name'] ?? ''))) ?></td>
            <td><?= htmlspecialchars($e['email']) ?></td>
            <td><?= htmlspecialchars($e['phone'] ?? '—') ?></td>
            <td><?= htmlspecialchars($e['dept_name'] ?? '—') ?></td>
            <td><?= htmlspecialchars($e['role']) ?></td>
            <td><?= htmlspecialchars($e['address'] ?? '—') ?></td>
            <td><?= htmlspecialchars($e['created_at']) ?></td>
            <td><?= htmlspecialchars($e['supervising_dept_name'] ?? '—') ?></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>
