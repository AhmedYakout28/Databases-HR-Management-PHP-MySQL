<?php

require_once __DIR__ . '/../inc/config.php';
$pageTitle = 'Email Subscribers';
require_once __DIR__ . '/../inc/header.php';

// Fetch rows
$stmt = $pdo->query("
    SELECT id, email_address, signup_date, is_active
    FROM email_list
    ORDER BY signup_date DESC
");
$emails = $stmt->fetchAll();
?>

<div class="card-custom">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <h4 class="m-0">Email Subscribers</h4>
      <a href="create.php" class="btn btn-sm btn-primary">Add Email</a>
      <a href="edit.php" class="btn btn-sm btn-primary">Update Email</a>
      <a href="delete.php" class="btn btn-sm btn-danger">Delete Email</a>
      <!-- Export UI and quick links -->
      <a href="../export%20%26%20import/export.html" class="btn btn-sm btn-primary">Export (UI)</a>
      <a href="../export%20%26%20import/export.php?type=csv" class="btn btn-sm btn-primary">Quick CSV</a>
      <a href="../export%20%26%20import/export.php?type=excel" class="btn btn-sm btn-primary">Quick Excel</a>
            
      <!-- import -->
      <a href="../export%20%26%20import/import_form.html" class="btn btn-sm btn-primary">Import (UI)</a>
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
          <th>Email</th>
          <th>Signup Date</th>
          <th>Active</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($emails)): ?>
          <tr>
            <td colspan="5" class="empty-state">
              No subscribers found. Add subscribers via phpMyAdmin.
            </td>
          </tr>
        <?php else: foreach ($emails as $row): ?>
          <tr>
            <td><?= htmlspecialchars($row['id']) ?></td>
            <td><?= htmlspecialchars($row['email_address']) ?></td>
            <td><?= htmlspecialchars($row['signup_date']) ?></td>
            <td><?= $row['is_active'] ? 'Yes' : 'No' ?></td>

            
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>
