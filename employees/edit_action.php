<?php
// edit_action.php
// Update employee record

require_once __DIR__ . '/../inc/config.php';

// Only POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: edit.php');
    exit;
}

// Collect + sanitize
$id = isset($_POST['id']) && ctype_digit((string)$_POST['id']) ? (int)$_POST['id'] : 0;
$first_name = trim($_POST['first_name'] ?? '');
$last_name  = trim($_POST['last_name'] ?? '');
$email      = trim($_POST['email'] ?? '');
$phone      = trim($_POST['phone'] ?? '');
$department_id = isset($_POST['department_id']) && $_POST['department_id'] !== '' ? (int)$_POST['department_id'] : null;
$address    = trim($_POST['address'] ?? '');
$role       = trim($_POST['role'] ?? 'employee');
$supervising_dep_id = isset($_POST['supervising_dep_id']) && $_POST['supervising_dep_id'] !== '' ? (int)$_POST['supervising_dep_id'] : null;

// Validation
$errors = [];
if ($id <= 0) $errors[] = 'Invalid employee id.';
if ($first_name === '') $errors[] = 'First name is required.';
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email is required.';
if ($phone !== '' && !preg_match('/^[0-9+\-\s\(\)]+$/', $phone)) $errors[] = 'Phone contains invalid characters.';

if (!empty($errors)) {
    $pageTitle = 'Edit Employee - Errors';
    require_once __DIR__ . '/../inc/header.php';
    echo '<div class="card-custom"><h4>Validation errors</h4><ul>';
    foreach ($errors as $err) echo '<li style="color:#ffb3b3;">' . htmlspecialchars($err) . '</li>';
    echo '</ul><p><a href="edit.php?id=' . $id . '" class="btn btn-secondary">Back to form</a></p></div>';
    require_once __DIR__ . '/../inc/footer.php';
    exit;
}

// Update
try {
    // Ensure exists
    $chk = $pdo->prepare("SELECT id FROM employees WHERE id = :id LIMIT 1");
    $chk->execute([':id' => $id]);
    if (!$chk->fetch()) {
        header('Location: edit.php?err=notfound');
        exit;
    }

    // Check duplicate email in other rows
    $dup = $pdo->prepare("SELECT id FROM employees WHERE email = :email AND id != :id LIMIT 1");
    $dup->execute([':email' => $email, ':id' => $id]);
    if ($dup->fetch()) {
        $pageTitle = 'Edit Employee - Duplicate';
        require_once __DIR__ . '/../inc/header.php';
        echo '<div class="card-custom"><h4>Email already used</h4>';
        echo '<p>This email address is used by another employee.</p>';
        echo '<p><a href="edit.php?id=' . $id . '" class="btn btn-secondary">Back to form</a></p></div>';
        require_once __DIR__ . '/../inc/footer.php';
        exit;
    }

    $sql = "UPDATE employees SET
                first_name = :first_name,
                last_name  = :last_name,
                email      = :email,
                phone      = :phone,
                department_id = :department_id,
                address    = :address,
                role       = :role,
                supervising_dep_id = :supervising_dep_id
            WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':first_name' => $first_name,
        ':last_name'  => $last_name,
        ':email'      => $email,
        ':phone'      => $phone,
        ':department_id' => $department_id,
        ':address'    => $address,
        ':role'       => $role,
        ':supervising_dep_id' => $supervising_dep_id,
        ':id'         => $id
    ]);

} catch (PDOException $ex) {
    $msg = $ex->getMessage();
    // Trigger / constraint friendly messages
    $pageTitle = 'Edit Employee - Error';
    require_once __DIR__ . '/../inc/header.php';

    if ($ex->getCode() === '45000' || stripos($msg, 'Supervisor') !== false || stripos($msg, 'department head') !== false) {
        echo '<div class="card-custom"><h4>Business rule violation</h4>';
        echo '<p style="color:#ffb3b3;">' . htmlspecialchars($msg) . '</p>';
        echo '<p><a href="edit.php?id=' . $id . '" class="btn btn-secondary">Back to form</a></p></div>';
        require_once __DIR__ . '/../inc/footer.php';
        exit;
    }

    if ($ex->getCode() === '23000' || stripos($msg, 'Duplicate') !== false) {
        echo '<div class="card-custom"><h4>Error</h4>';
        echo '<p style="color:#ffb3b3;">Email already exists.</p>';
        echo '<p><a href="edit.php?id=' . $id . '" class="btn btn-secondary">Back to form</a></p></div>';
        require_once __DIR__ . '/../inc/footer.php';
        exit;
    }

    echo '<div class="card-custom"><h4>Database error</h4>';
    echo '<pre style="color:#f88;background:#111;padding:8px;border-radius:6px;">' . htmlspecialchars($msg) . '</pre>';
    echo '<p><a href="edit.php?id=' . $id . '" class="btn btn-secondary">Back to form</a></p></div>';
    require_once __DIR__ . '/../inc/footer.php';
    exit;
}

// Success
header('Location: list.php?msg=updated');
exit;
