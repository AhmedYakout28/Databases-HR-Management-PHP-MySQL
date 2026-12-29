<?php

require_once __DIR__ . '/../inc/config.php';
$pageTitle = 'Manage Marketing Lists';
require_once __DIR__ . '/../inc/header.php';

$phpmyadmin_url = 'http://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . '/phpmyadmin/';
// Override if necessary, e.g. $phpmyadmin_url = 'http://localhost:8080/phpmyadmin/';

$open_marketing_table = "http://localhost/phpmyadmin/index.php?route=/sql&pos=0&db=company_db&table=marketing_list";
$open_members_table = "http://localhost/phpmyadmin/index.php?route=/sql&pos=0&db=company_db&table=email_list_member";
?>

<div class="card-custom">
  <h4>Manage Marketing Lists via phpMyAdmin</h4>


  <p>
    <a href="<?= htmlspecialchars($phpmyadmin_url) ?>" target="_blank" class="btn btn-primary">Open phpMyAdmin</a>
    <a href="<?= htmlspecialchars($open_marketing_table) ?>" target="_blank" class="btn btn-secondary">Open marketing_list table</a>
    <a href="<?= htmlspecialchars($open_members_table) ?>" target="_blank" class="btn btn-secondary">Open email_list_member table</a>
    <a href="list.php" class="btn btn-outline-secondary">Back to lists</a>
  </p>

</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>
