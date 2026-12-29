<?php


require_once __DIR__ . '/../inc/config.php';
$pageTitle = 'List Members';
require_once __DIR__ . '/../inc/header.php';

// Accept either ?id= or ?list_id=
$list_id = 0;
if (isset($_GET['id']) && ctype_digit((string)$_GET['id'])) {
    $list_id = (int)$_GET['id'];
} elseif (isset($_GET['list_id']) && ctype_digit((string)$_GET['list_id'])) {
    $list_id = (int)$_GET['list_id'];
}

if ($list_id <= 0) {
    echo '<div class="card-custom"><p class="kv">Invalid list id. <a href="list.php">Back to lists</a></p></div>';
    require_once __DIR__ . '/../inc/footer.php';
    exit;
}

// Load list info
$stmtList = $pdo->prepare("SELECT id, list_name, description FROM marketing_list WHERE id = ?");
$stmtList->execute([$list_id]);
$list = $stmtList->fetch(PDO::FETCH_ASSOC);
if (!$list) {
    echo '<div class="card-custom"><p class="kv">Marketing list not found. <a href="list.php">Back to lists</a></p></div>';
    require_once __DIR__ . '/../inc/footer.php';
    exit;
}

// Determine linkage table name and its columns
$dbNameStmt = $pdo->query("SELECT DATABASE() AS dbname");
$dbName = $dbNameStmt->fetchColumn();

// Candidate names (try both common variants)
$candidates = ['email_list_members', 'email_list_member', 'email_list_membership', 'email_list_member_table'];
$foundTable = null;
$columns = [];

foreach ($candidates as $cand) {
    $check = $pdo->prepare("
        SELECT COLUMN_NAME
        FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = :schema AND TABLE_NAME = :table
    ");
    $check->execute([':schema' => $dbName, ':table' => $cand]);
    $cols = $check->fetchAll(PDO::FETCH_COLUMN);
    if (!empty($cols)) {
        $foundTable = $cand;
        $columns = $cols;
        break;
    }
}

if ($foundTable === null) {
    // Could not find expected table; show helpful message with hint
    echo '<div class="card-custom"><h4>Error</h4>';
    echo '<p class="kv">Cannot find the email-list-membership table in the database. Expected a table like <code>email_list_members</code>.</p>';
    echo '<p>Available tables (partial):</p>';
    // list some tables that look similar
    $like = $pdo->prepare("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = :schema AND TABLE_NAME LIKE 'email_%' LIMIT 50");
    $like->execute([':schema' => $dbName]);
    $avail = $like->fetchAll(PDO::FETCH_COLUMN);
    if ($avail) {
        echo '<ul>';
        foreach ($avail as $t) echo '<li>' . htmlspecialchars($t) . '</li>';
        echo '</ul>';
    } else {
        echo '<p>No tables starting with "email_" found.</p>';
    }
    echo '<p><a href="list.php" class="btn btn-secondary">Back to lists</a></p></div>';
    require_once __DIR__ . '/../inc/footer.php';
    exit;
}

// Decide which columns exist
$has_id = in_array('id', $columns, true);
$has_added_date = in_array('added_date', $columns, true) || in_array('added_at', $columns, true) || in_array('created_at', $columns, true);
$added_col = in_array('added_date', $columns, true) ? 'added_date' : (in_array('added_at', $columns, true) ? 'added_at' : (in_array('created_at', $columns, true) ? 'created_at' : null));

// Build SELECT depending on schema
// We expect email_list table to exist with id,email_address,signup_date,is_active
if ($has_id) {
    // table has own id (member id) — use it
    $sql = "
        SELECT m.id AS member_id, " . ($added_col ? "m.`$added_col` AS added_date, " : "") . " e.id AS email_id, e.email_address, e.signup_date, e.is_active
        FROM `$foundTable` m
        JOIN `email_list` e ON m.email_id = e.id
        WHERE m.list_id = :lid
        ORDER BY " . ($added_col ? "m.`$added_col` DESC" : "e.signup_date DESC");
    $params = [':lid' => $list_id];
} else {
    // composite key (list_id + email_id), no member id column
    // select email_id as identifier and show added_date if available
    $sql = "
        SELECT m.email_id AS email_id, " . ($added_col ? "m.`$added_col` AS added_date, " : "") . " e.email_address, e.signup_date, e.is_active
        FROM `$foundTable` m
        JOIN `email_list` e ON m.email_id = e.id
        WHERE m.list_id = :lid
        ORDER BY " . ($added_col ? "m.`$added_col` DESC" : "e.signup_date DESC");
    $params = [':lid' => $list_id];
}

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $members = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $ex) {
    echo '<div class="card-custom"><h4>Query error</h4>';
    echo '<pre>' . htmlspecialchars($ex->getMessage()) . '</pre>';
    echo '<p><a href="list.php" class="btn btn-secondary">Back to lists</a></p></div>';
    require_once __DIR__ . '/../inc/footer.php';
    exit;
}

// Prepare phpMyAdmin quick-open link (adjust DB/table if you wish)
$phpmyadmin_link = 'http://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . '/phpmyadmin/';
$open_members_table = $phpmyadmin_link . 'index.php?route=/sql&pos=0&db=' . urlencode($dbName) . '&table=' . urlencode($foundTable);
?>

<div class="card-custom">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <h4 class="m-0">Members of: <?= htmlspecialchars($list['list_name']) ?></h4>
      <div class="kv"><?= htmlspecialchars($list['description'] ?? '') ?></div>
    </div>

    <div>
      <a href="<?= htmlspecialchars($open_members_table) ?>" target="_blank" class="btn btn-sm btn-secondary">Open <?= htmlspecialchars($foundTable) ?> (phpMyAdmin)</a>
      <a href="list.php" class="btn btn-sm btn-outline-secondary">Back to lists</a>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <?php if ($has_id): ?><th>#</th><?php endif; ?>
          <th>Email</th>
          <th>Signup Date</th>
          <?php if ($has_added_date): ?><th>Added Date</th><?php endif; ?>
          <th>Active</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($members)): ?>
          <tr><td colspan="<?= 4 + ($has_id ? 1 : 0) ?> " class="empty-state">No members found in this list.</td></tr>
        <?php else: foreach ($members as $m): ?>
          <tr>
            <?php if ($has_id): ?>
              <td><?= htmlspecialchars($m['member_id']) ?></td>
            <?php endif; ?>
            <td><?= htmlspecialchars($m['email_address']) ?></td>
            <td><?= htmlspecialchars($m['signup_date'] ?? '—') ?></td>
            <?php if ($has_added_date): ?>
              <td><?= htmlspecialchars($m['added_date'] ?? '—') ?></td>
            <?php endif; ?>
            <td><?= isset($m['is_active']) ? ($m['is_active'] ? 'Yes' : 'No') : '—' ?></td>
            <td>
              <!-- Remove action posts list_id + email_id  -->
              <form method="post" action="delete_member.php" style="display:inline" onsubmit="return confirm('Remove this member?');">
                <input type="hidden" name="list_id" value="<?= $list_id ?>">
                <input type="hidden" name="email_id" value="<?= (int)($m['email_id'] ?? 0) ?>">
                <button class="btn btn-sm btn-danger">Remove</button>
              </form>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>
