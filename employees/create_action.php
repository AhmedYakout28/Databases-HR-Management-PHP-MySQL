<?php


require_once __DIR__ . '/../inc/config.php';

// Only POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: list.php');
    exit;
}

// Collect + sanitize
$first_name    = trim($_POST['first_name'] ?? '');
$last_name     = trim($_POST['last_name'] ?? '');
$email         = trim($_POST['email'] ?? '');
$phone         = trim($_POST['phone'] ?? '');
$department_id = isset($_POST['department_id']) && $_POST['department_id'] !== '' ? (int)$_POST['department_id'] : null;
$address       = trim($_POST['address'] ?? '');
$role          = trim($_POST['role'] ?? 'employee');
$is_supervisor = isset($_POST['is_supervisor']) && $_POST['is_supervisor'] ? 1 : 0;

// Basic validation
$errors = [];
if ($first_name === '') $errors[] = 'First name is required.';
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email is required.';
if ($phone !== '' && !preg_match('/^[0-9+\-\s\(\)]+$/', $phone)) $errors[] = 'Phone contains invalid characters.';

// If errors — show simple page (matches your UI pattern)
if (!empty($errors)) {
    $pageTitle = 'Add Employee - Errors';
    require_once __DIR__ . '/../inc/header.php';
    echo '<div class="card-custom"><h4>Validation errors</h4><ul>';
    foreach ($errors as $err) echo '<li style="color:#ffb3b3;">' . htmlspecialchars($err) . '</li>';
    echo '</ul><p><a href="create.php" class="btn btn-secondary">Back to form</a></p></div>';
    require_once __DIR__ . '/../inc/footer.php';
    exit;
}

// Insert
try {
    $sql = "INSERT INTO employees
            (first_name, last_name, email, phone, department_id, address, role, supervising_dep_id)
            VALUES (:first_name, :last_name, :email, :phone, :department_id, :address, :role, :supervising_dep_id)";
    $stmt = $pdo->prepare($sql);

    // If you use supervising_dep_id from form, adapt; here we keep null unless posted.
    $supervising_dep_id = isset($_POST['supervising_dep_id']) && $_POST['supervising_dep_id'] !== '' ? (int)$_POST['supervising_dep_id'] : null;

    $stmt->execute([
        ':first_name' => $first_name,
        ':last_name'  => $last_name,
        ':email'      => $email,
        ':phone'      => $phone,
        ':department_id' => $department_id,
        ':address'    => $address,
        ':role'       => $role,
        ':supervising_dep_id' => $supervising_dep_id
    ]);

} catch (PDOException $ex) {
    // Friendly error handling for known cases
    $msg = $ex->getMessage();

    $pageTitle = 'Add Employee - Error';
    require_once __DIR__ . '/../inc/header.php';

    if ($ex->getCode() === '23000' || stripos($msg, 'Duplicate') !== false) {
        echo '<div class="card-custom"><h4>Error</h4>';
        echo '<p style="color:#ffb3b3;">The email address already exists. Use another email.</p>';
        echo '<p><a href="create.php" class="btn btn-secondary">Back to form</a></p></div>';
        require_once __DIR__ . '/../inc/footer.php';
        exit;
    }
    

    // If trigger rejected operation (business rule) the DB returns SQLSTATE 45000 in your triggers
    if ($ex->getCode() === '45000' || stripos($msg, 'Supervisor') !== false || stripos($msg, 'department head') !== false) {
        echo '<div class="card-custom"><h4>Business rule violation</h4>';
        echo '<p style="color:#ffb3b3;">' . htmlspecialchars($msg) . '</p>';
        echo '<p><a href="create.php" class="btn btn-secondary">Back to form</a></p></div>';
        require_once __DIR__ . '/../inc/footer.php';
        exit;
    }

    // Generic DB error
    echo '<div class="card-custom"><h4>Database error</h4>';
    echo '<pre style="color:#f88;background:#111;padding:8px;border-radius:6px;">' . htmlspecialchars($msg) . '</pre>';
    echo '<p><a href="create.php" class="btn btn-secondary">Back to form</a></p></div>';
    require_once __DIR__ . '/../inc/footer.php';
    exit;
}

// Success
header('Location: list.php?msg=created');
exit;
