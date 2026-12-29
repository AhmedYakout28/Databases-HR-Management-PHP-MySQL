<?php
require_once __DIR__ . '/../inc/config.php';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: edit.php');
    exit;
}

// Read and sanitize inputs
$id         = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$list_name  = trim($_POST['list_name'] ?? '');
$description = trim($_POST['description'] ?? '');
$manager_raw = $_POST['manager_id'] ?? ''; // may be empty string or numeric string

// Basic validation
if ($id <= 0 || $list_name === '') {
    $pageTitle = 'Error';
    require_once __DIR__ . '/../inc/header.php';
    echo '<div class="card-custom"><p style="color:#f66;">Invalid data.</p>
          <a class="btn btn-secondary" href="edit.php">Back</a></div>';
    require_once __DIR__ . '/../inc/footer.php';
    exit;
}

// Normalize manager_id: '' => null, otherwise validate integer
$manager_id = ($manager_raw === '' ? null : filter_var($manager_raw, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]));

if ($manager_raw !== '' && $manager_id === false) {
    // Provided manager_id is not a valid integer
    $pageTitle = 'Error';
    require_once __DIR__ . '/../inc/header.php';
    echo '<div class="card-custom"><p style="color:#f66;">Invalid manager selected.</p>
          <a class="btn btn-secondary" href="edit.php">Back</a></div>';
    require_once __DIR__ . '/../inc/footer.php';
    exit;
}

// If a manager_id was provided, ensure the employee exists and has role = 'manager'
if ($manager_id !== null) {
    try {
        $check = $pdo->prepare("SELECT id, role FROM employees WHERE id = :id LIMIT 1");
        $check->execute([':id' => $manager_id]);
        $emp = $check->fetch(PDO::FETCH_ASSOC);
        if (!$emp) {
            $pageTitle = 'Error';
            require_once __DIR__ . '/../inc/header.php';
            echo '<div class="card-custom"><p style="color:#f66;">Selected manager not found.</p>
                  <a class="btn btn-secondary" href="edit.php">Back</a></div>';
            require_once __DIR__ . '/../inc/footer.php';
            exit;
        }
        if (strtolower($emp['role']) !== 'manager') {
            $pageTitle = 'Error';
            require_once __DIR__ . '/../inc/header.php';
            echo '<div class="card-custom"><p style="color:#f66;">Selected employee is not a manager.</p>
                  <a class="btn btn-secondary" href="edit.php">Back</a></div>';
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

// Perform the update, binding manager_id as NULL or INT appropriately
try {
    $stmt = $pdo->prepare("
        UPDATE marketing_list
        SET list_name = :name,
            description = :desc,
            manager_id = :manager
        WHERE id = :id
    ");

    $stmt->bindValue(':name', $list_name, PDO::PARAM_STR);
    $stmt->bindValue(':desc', $description === '' ? null : $description, PDO::PARAM_STR);

    if ($manager_id === null) {
        $stmt->bindValue(':manager', null, PDO::PARAM_NULL);
    } else {
        $stmt->bindValue(':manager', $manager_id, PDO::PARAM_INT);
    }

    $stmt->bindValue(':id', $id, PDO::PARAM_INT);

    $stmt->execute();
} catch (PDOException $ex) {
    $pageTitle = 'Error';
    require_once __DIR__ . '/../inc/header.php';
    echo "<div class='card-custom'><pre>{$ex->getMessage()}</pre></div>";
    require_once __DIR__ . '/../inc/footer.php';
    exit;
}

// Redirect back to list with success message
header('Location: list.php?msg=updated');
exit;
