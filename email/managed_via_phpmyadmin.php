<?php

require_once __DIR__ . '/../inc/config.php';
$pageTitle = 'Manage Emails';
require_once __DIR__ . '/../inc/header.php';

$phpmyadmin_url = 'http://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . '/phpmyadmin/';
$open_email_list = 'http://localhost/phpmyadmin/index.php?route=/sql&pos=0&db=company_db&table=email_list';
?>

<div class="card-custom">
  <h4>Manage Email Subscribers via phpMyAdmin</h4>


  <p>
    <a href="<?= htmlspecialchars($phpmyadmin_url) ?>" target="_blank" class="btn btn-primary">Open phpMyAdmin</a>
    <a href="<?= htmlspecialchars($open_email_list) ?>" target="_blank" class="btn btn-secondary">Open email_list table</a>
    <a href="list.php" class="btn btn-outline-secondary">Back to list</a>
  </p>


</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>
