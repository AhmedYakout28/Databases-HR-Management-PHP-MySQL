<?php

require_once __DIR__ . '/../inc/config.php';
$pageTitle = 'Manage via phpMyAdmin';
require_once __DIR__ . '/../inc/header.php';


$phpmyadmin_url = 'http://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . '/phpmyadmin/';
// Example override: $phpmyadmin_url = 'http://localhost:8080/phpmyadmin/';

$open_employees_table = 'http://localhost/phpmyadmin/index.php?route=/sql&pos=0&db=company_db&table=employees';
?>

<div class="card-custom">
  <h4>Manage Data via phpMyAdmin</h4>


  <div class="mt-3">
    <a href="<?= htmlspecialchars($phpmyadmin_url) ?>" target="_blank" class="btn btn-primary">Open phpMyAdmin</a>
    <a href="<?= htmlspecialchars($open_employees_table) ?>" target="_blank" class="btn btn-secondary">Open employees table</a>
    <a href="list.php" class="btn btn-outline-secondary">Back to list</a>
  </div>

  <hr>


</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>
