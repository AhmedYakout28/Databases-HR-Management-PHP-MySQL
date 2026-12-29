<?php
// add_members_action.php
// Tries to insert an email into the email_list_members table,
require_once __DIR__ . '/../inc/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: list.php");
    exit;
}

$list_id = isset($_POST['list_id']) && ctype_digit((string)$_POST['list_id']) ? (int)$_POST['list_id'] : 0;
$email_id = isset($_POST['email_id']) && ctype_digit((string)$_POST['email_id']) ? (int)$_POST['email_id'] : 0;

if ($list_id <= 0 || $email_id <= 0) {
    header("Location: add_members.php?id={$list_id}&err=invalid");
    exit;
}

// Candidate table names to try (ordered by most likely)
$candidates = [
    'email_list_members',
    'email_list_member',
    'email_list_membership',
    'email_list_member_table',
    'email_list_member_s'
];

// Database/schema name
$dbNameStmt = $pdo->query("SELECT DATABASE() AS dbname");
$dbName = $dbNameStmt->fetchColumn();

// Helper: check if table exists and has required columns
function table_has_columns($pdo, $schema, $table, $cols) {
    $in  = str_repeat('?,', count($cols) - 1) . '?';
    $sql = "SELECT COLUMN_NAME FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME IN ($in)";
    $params = array_merge([$schema, $table], $cols);
    $stmt = $pdo->prepare($sql);
    // use execute with array_slice to match params ordering: schema, table, cols...
    return $stmt->execute($params) && $stmt->rowCount() === count($cols);
}

$errors = [];
$inserted = false;
$used_table = null;
$lastException = null;

foreach ($candidates as $table) {
    // first ensure table exists
    $tCheck = $pdo->prepare("SELECT 1 FROM information_schema.TABLES WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? LIMIT 1");
    $tCheck->execute([$dbName, $table]);
    if ($tCheck->fetch() === false) {
        $errors[$table] = "table_not_found";
        continue;
    }

    // check required columns exist
    $required = ['list_id','email_id'];
    $colCheck = $pdo->prepare("
        SELECT COLUMN_NAME FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME IN ('list_id','email_id')
    ");
    $colCheck->execute([$dbName, $table]);
    $foundCols = $colCheck->fetchAll(PDO::FETCH_COLUMN);
    if (count($foundCols) < 2) {
        $errors[$table] = 'missing_columns: ' . implode(',', $foundCols);
        continue;
    }

    // try insert
    try {
        $ins = $pdo->prepare("INSERT INTO `$table` (list_id, email_id) VALUES (:lid, :eid)");
        $ins->execute([':lid' => $list_id, ':eid' => $email_id]);
        $inserted = true;
        $used_table = $table;
        break;
    } catch (PDOException $ex) {
        $lastException = $ex;
        // common SQLSTATE for duplicate / FK / other
        $code = $ex->getCode();
        $msg = $ex->getMessage();
        $errors[$table] = "exception_code={$code}; message=" . $msg;
        // if duplicate (23000) we stop and report (not fatal)
        if ($code === '23000') {
            // redirect back with exists message
            header("Location: members.php?id={$list_id}&msg=exists");
            exit;
        }
        // otherwise try next candidate
        continue;
    }
}

if ($inserted) {
    header("Location: members.php?id={$list_id}&msg=added&table=" . urlencode($used_table));
    exit;
}

// If we reach here, nothing inserted. Show diagnostic page for you to copy.
require_once __DIR__ . '/../inc/header.php';
?>
<div class="card-custom" style="max-width:900px;margin:20px auto;">
  <h4>Add member — diagnostic</h4>

  <p>Attempted to insert email_id <strong><?= htmlspecialchars($email_id) ?></strong> into list_id <strong><?= htmlspecialchars($list_id) ?></strong>.</p>

  <h5>Database</h5>
  <p>Current DB: <strong><?= htmlspecialchars($dbName) ?></strong></p>

  <h5>Candidate results</h5>
  <ul>
    <?php foreach ($candidates as $t): ?>
      <li>
        <strong><?= htmlspecialchars($t) ?></strong> — 
        <?php if (!isset($errors[$t])): ?>
          <span style="color:orange">no result recorded</span>
        <?php else: ?>
          <span style="color:#c00;"><?= htmlspecialchars($errors[$t]) ?></span>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ul>

  <?php if ($lastException): ?>
    <h5>Last PDOException</h5>
    <pre style="background:#111;color:#f88;padding:8px;border-radius:6px;"><?= htmlspecialchars($lastException->getMessage()) ?></pre>
    <p>SQLSTATE code: <?= htmlspecialchars($lastException->getCode()) ?></p>
  <?php endif; ?>

  <h5>Quick checks / commands you can run in phpMyAdmin or MySQL console</h5>
  <pre>
-- Check the exact table name & structure:
SHOW CREATE TABLE email_list_members;
SHOW CREATE TABLE email_list_member;
-- List tables starting with 'email'
SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME LIKE 'email_%';

-- Verify columns for a specific table:
SELECT COLUMN_NAME FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'email_list_members';

-- Check foreign key constraints:
SELECT CONSTRAINT_NAME, TABLE_NAME, COLUMN_NAME, REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME
FROM information_schema.KEY_COLUMN_USAGE
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME LIKE 'email_list%';
  </pre>

  <h5>Common causes & fixes</h5>
  <ul>
    <li><strong>Table name mismatch:</strong> your actual table may be <code>email_list_member</code> not <code>email_list_members</code>. Use SHOW CREATE TABLE to confirm.</li>
    <li><strong>Missing columns:</strong> table must have <code>list_id</code> and <code>email_id</code>.</li>
    <li><strong>Duplicate entry (unique constraint):</strong> if a UNIQUE key exists on (list_id,email_id) and the pair already exists, you'll get SQLSTATE 23000.</li>
    <li><strong>Foreign key violation:</strong> email_id or list_id not present in referenced table causes FK error.</li>
    <li><strong>Permissions:</strong> DB user may lack INSERT privilege.</li>
  </ul>

  <p><a href="members.php?id=<?= urlencode($list_id) ?>" class="btn btn-secondary">Back to members</a></p>
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>
