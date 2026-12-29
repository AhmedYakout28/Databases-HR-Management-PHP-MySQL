<?php

require_once __DIR__ . '/../inc/config.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) && ctype_digit((string)$_POST['id']) ? (int)$_POST['id'] : 0;
    $email_address = trim($_POST['email_address'] ?? '');
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    if ($id <= 0) $errors[] = 'Invalid record id.';
    if ($email_address === '' || !filter_var($email_address, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("UPDATE email_list SET email_address = :email, is_active = :active WHERE id = :id");
            $stmt->execute([
                ':email' => $email_address,
                ':active' => $is_active,
                ':id' => $id
            ]);
            header('Location: list.php?msg=updated');
            exit;
        } catch (PDOException $ex) {
            $errors[] = 'Database error: ' . $ex->getMessage();
        }
    }
}

// Determine ID to load for the form (GET id or POST id in case of validation errors)
$id = 0;
if (isset($_GET['id']) && ctype_digit((string)$_GET['id'])) {
    $id = (int)$_GET['id'];
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id']) && ctype_digit((string)$_POST['id'])) {
    $id = (int)$_POST['id'];
}

$pageTitle = "Edit Email (Step 2)";
require_once __DIR__ . '/../inc/header.php';

if ($id <= 0) {
    echo '<div class="card-custom"><p style="color:#ff6666;">No record selected.</p><p><a href="edit.php" class="btn btn-secondary">Back</a></p></div>';
    require_once __DIR__ . '/../inc/footer.php';
    exit;
}

// load record
$stmt = $pdo->prepare("SELECT * FROM email_list WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$email = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$email) {
    echo '<div class="card-custom"><p style="color:#ff6666;">Record not found.</p><p><a href="edit.php" class="btn btn-secondary">Back</a></p></div>';
    require_once __DIR__ . '/../inc/footer.php';
    exit;
}
?>

<div class="card-custom" style="max-width:700px;margin:20px auto;">
    <h4>Edit Email (Step 2)</h4>

    <?php if (!empty($errors)): ?>
        <div class="card-custom" style="background:#331111;padding:10px;border-radius:6px;">
            <h5 style="color:#ffb3b3;">Errors</h5>
            <ul>
                <?php foreach ($errors as $e): ?>
                    <li style="color:#ffb3b3;"><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="edit_action.php" method="post" style="margin-top:15px;">
        <input type="hidden" name="id" value="<?= (int)$email['id'] ?>">

        <!-- Email address -->
        <div class="mb-3">
            <label class="form-label">Email address *</label>
            <input
                type="email"
                name="email_address"
                class="form-control"
                required
                value="<?= htmlspecialchars($_POST['email_address'] ?? $email['email_address']) ?>"
            >
        </div>

        <!-- Signup date (readonly) -->
        <div class="mb-3">
            <label class="form-label">Signup date</label>
            <input
                type="text"
                class="form-control"
                readonly
                value="<?= htmlspecialchars($email['signup_date']) ?>"
            >
        </div>

        <!-- Active checkbox -->
        <div class="form-check mb-3">
            <input
                class="form-check-input"
                type="checkbox"
                id="is_active"
                name="is_active"
                value="1"
                <?= (!empty($_POST) ? (isset($_POST['is_active']) ? 'checked' : '') : ($email['is_active'] ? 'checked' : '')) ?>
            >
            <label class="form-check-label" for="is_active">Active</label>
        </div>

        <button class="btn btn-primary">Save</button>
        <a href="edit.php" class="btn btn-secondary">Back</a>
    </form>
</div>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>
