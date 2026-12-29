<?php

require_once __DIR__ . '/../inc/config.php';
$pageTitle = "Select Email to Delete";
require_once __DIR__ . '/../inc/header.php';

// load list
$rows = $pdo->query("SELECT id, email_address FROM email_list ORDER BY signup_date DESC, id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="card-custom" style="max-width:800px;margin:20px auto;">
  <h4>Select Email to Delete</h4>

  <form action="delete_action.php" method="get" style="display:flex;gap:8px;align-items:center;margin-top:12px;">
    <select name="id" class="form-select" required style="flex:1;">
      <option value="">-- choose email --</option>
      <?php foreach ($rows as $r): ?>
        <option value="<?= (int)$r['id'] ?>"><?= htmlspecialchars($r['email_address']) ?></option>
      <?php endforeach; ?>
    </select>

    <button class="btn btn-danger">Delete</button>
    <a href="list.php" class="btn btn-secondary">Cancel</a>
  </form>
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>
