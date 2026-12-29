<?php
require_once __DIR__ . '/../inc/config.php';
$pageTitle = 'Add Email Subscriber';
require_once __DIR__ . '/../inc/header.php';
?>
<div class="card-custom">
  <h4>Add Subscriber</h4>
  <form method="post" action="create_action.php" class="mt-3">
    <div class="mb-2">
      <label class="form-label">Email address</label>
      <input name="email_address" type="email" required class="form-control" placeholder="example@domain.com">
    </div>

    <div class="mb-2 form-check">
      <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" checked>
      <label class="form-check-label" for="is_active">Active</label>
    </div>

    <div class="d-flex gap-2">
      <button class="btn btn-primary" type="submit">Save</button>
      <a href="list.php" class="btn btn-secondary">Cancel</a>
    </div>
  </form>
</div>
<?php require_once __DIR__ . '/../inc/footer.php'; ?>
