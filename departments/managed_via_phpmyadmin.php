<?php

require_once __DIR__ . '/../inc/config.php';
$pageTitle = 'Manage Departments via phpMyAdmin';
require_once __DIR__ . '/../inc/header.php';

$phpmyadmin_url = 'http://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . '/phpmyadmin/';
$open_departments_table = 'http://localhost/phpmyadmin/index.php?route=/sql&pos=0&db=company_db&table=departments';
?>

<div class="card-custom">
  <h4>Manage Departments via phpMyAdmin</h4>

  <p>
    <a href="<?= htmlspecialchars($phpmyadmin_url) ?>" target="_blank" class="btn btn-primary">Open phpMyAdmin</a>
    <a href="<?= htmlspecialchars($open_departments_table) ?>" target="_blank" class="btn btn-secondary">Open departments table</a>
    <a href="list.php" class="btn btn-outline-secondary">Back to list</a>
  </p>

  
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>
