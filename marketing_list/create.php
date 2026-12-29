<?php
require_once __DIR__ . '/../inc/config.php';
$pageTitle = 'Add Marketing List';

// Fetch all employees to populate the manager dropdown
$stmt = $pdo->query("SELECT id, first_name, last_name FROM employees where role = 'manager' ORDER BY first_name ");
$managers = $stmt->fetchAll();

require_once __DIR__ . '/../inc/header.php';
?>

<div class="card-custom" style="max-width:720px;margin:20px auto;">
  <h4>Add Marketing List</h4>

  <form method="post" action="create_action.php">
    
    <div class="mb-3">
      <label class="form-label">List Name *</label>
      <input type="text" name="list_name" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Description</label>
      <input type="text" name="description" class="form-control">
    </div>

 
    <div class="mb-3">
        <label for="manager_id" class="form-label">Manager</label>
        <select name="manager_id" id="manager_id" class="form-select">
            <option value="">-- Select Manager --</option>
            <?php foreach ($managers as $m): ?>
                <option value="<?= $m['id'] ?>">
                    <?= htmlspecialchars($m['first_name'] . " " . $m['last_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

       <button type="submit" class="btn btn-primary">Create</button>
    <a href="list.php" class="btn btn-secondary">Cancel</a>


  </form>
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>
