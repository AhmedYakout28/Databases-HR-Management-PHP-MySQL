<?php

require_once __DIR__ . '/../inc/config.php';
$pageTitle = 'Marketing Lists';
require_once __DIR__ . '/../inc/header.php';

// Fetch marketing lists
$stmt = $pdo->query("
    SELECT 
        ml.id,
        ml.list_name,
        ml.description,
        ml.created_at,
        ml.manager_id,
        CONCAT(e.first_name, ' ', e.last_name) AS manager_name
    FROM marketing_list AS ml
    LEFT JOIN employees AS e
        ON ml.manager_id = e.id
    ORDER BY ml.created_at DESC
");
$lists = $stmt->fetchAll();


// phpMyAdmin base
$phpmyadmin_url = 'http://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . '/phpmyadmin/';
$open_lists_table = $phpmyadmin_url . 'db_structure.php?server=1&db=company_db&table=marketing_list';
?>

<div class="card-custom">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <h4 class="m-0">Marketing Lists</h4>
      <a href="create.php" class="btn btn-sm btn-primary">Add list</a>
      <a href="edit.php" class="btn btn-sm btn-primary">Update list</a>
      <a href="delete.php" class="btn btn-sm btn-danger">Delete list</a>
    </div>

    <div>
      <a href="managed_via_phpmyadmin.php" class="btn btn-sm btn-primary">Manage Data</a>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th>#</th>
          <th>List Name</th>
          <th>Description</th>
          <th>Created At</th>
          <th>Manager</th>
          <th>Members</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($lists)): ?>
          <tr><td colspan="5" class="empty-state">No marketing lists found. Add lists via phpMyAdmin.</td></tr>
        <?php else: foreach ($lists as $row): ?>
          <tr>
            <td><?= htmlspecialchars($row['id']) ?></td>
            <td><?= htmlspecialchars($row['list_name']) ?></td>
            <td><?= htmlspecialchars($row['description'] ?? '—') ?></td>
            <td><?= htmlspecialchars($row['created_at']) ?></td>
            <td><?= htmlspecialchars($row['manager_name']) ?></td>
            <td>
            <!-- View members  -->
            <a href="members.php?id=<?= urlencode($row['id']) ?>" class="btn btn-sm btn-primary">View members</a>

            <!-- Add member -->
            <a href="add_members.php?id=<?= urlencode($row['id']) ?>" class="btn btn-sm btn-primary">Add member</a>

            </td>

          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>
