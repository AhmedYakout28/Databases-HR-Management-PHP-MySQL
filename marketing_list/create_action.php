<?php
require_once __DIR__ . '/../inc/config.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: list.php');
    exit;
}

// Read and sanitize inputs
$list_name   = trim($_POST['list_name'] ?? '');
$description = trim($_POST['description'] ?? '');
$manager_raw = $_POST['manager_id'] ?? ''; // may be '' or a number string

// Validate required field
if ($list_name === '') {
    $pageTitle = 'Error';
    require_once __DIR__ . '/../inc/header.php';
    echo '<div class="card-custom"><p style="color:#f66;">List name is required.</p>
          <a class="btn btn-secondary" href="create.php">Back</a></div>';
    require_once __DIR__ . '/../inc/footer.php';
    exit;
}

// Normalize manager_id: empty string => null, otherwise integer (or false on invalid)
$manager_id = ($manager_raw === '' ? null : filter_var($manager_raw, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]));

if ($manager_raw !== '' && $manager_id === false) {
    // Invalid manager id submitted
    $pageTitle = 'Error';
    require_once __DIR__ . '/../inc/header.php';
    echo '<div class="card-custom"><p style="color:#f66;">Invalid manager selected.</p>
          <a class="btn btn-secondary" href="create.php">Back</a></div>';
    require_once __DIR__ . '/../inc/footer.php';
    exit;
}

// If a manager_id was provided, ensure the employee exists and has role = 'manager'
if ($manager_id !== null) {
    try {
        $check = $pdo->prepare("SELECT id FROM employees WHERE id = :id AND role = 'manager' LIMIT 1");
        $check->execute([':id' => $manager_id]);
        $found = $check->fetchColumn();
        if (!$found) {
            $pageTitle = 'Error';
            require_once __DIR__ . '/../inc/header.php';
            echo '<div class="card-custom"><p style="color:#f66;">Selected manager not found or not a manager.</p>
                  <a class="btn btn-secondary" href="create.php">Back</a></div>';
            require_once __DIR__ . '/../inc/footer.php';
            exit;
        }
    } catch (PDOException $ex) {
        $pageTitle = 'Error';
        require_once __DIR__ . '/../inc/header.php';
        echo "<div class='card-custom'><pre>{$ex->getMessage()}</pre></div>";
        require_once __DIR__ . '/../inc/footer.php';
        exit;
    }
}

try {
    // Prepare insert statement including manager_id placeholder
    $stmt = $pdo->prepare("
        INSERT INTO marketing_list (list_name, description, manager_id)
        VALUES (:name, :desc, :manager_id)
    ");

    // Bind values explicitly: handle NULL correctly for manager_id
    $stmt->bindValue(':name', $list_name, PDO::PARAM_STR);
    // Allow description to be NULL if empty
    $stmt->bindValue(':desc', $description === '' ? null : $description, PDO::PARAM_STR);

    if ($manager_id === null) {
        $stmt->bindValue(':manager_id', null, PDO::PARAM_NULL);
    } else {
        $stmt->bindValue(':manager_id', $manager_id, PDO::PARAM_INT);
    }

    $stmt->execute();
} catch (PDOException $ex) {
    $pageTitle = 'Error';
    require_once __DIR__ . '/../inc/header.php';
    echo "<div class='card-custom'><pre>{$ex->getMessage()}</pre></div>";
    require_once __DIR__ . '/../inc/footer.php';
    exit;
}

// Redirect after success
header('Location: list.php?msg=created');
exit;
