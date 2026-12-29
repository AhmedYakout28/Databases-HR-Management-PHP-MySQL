<?php

if (!isset($pageTitle)) {
    $pageTitle = 'Dashboard';
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">

  <!-- dynamic page title -->
  <title><?= htmlspecialchars($pageTitle) ?></title>

  <!-- Bootstrap CSS (CDN) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Google Font  -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

  <!-- Bootstrap Icons  -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

  <!-- Custom CSS -->
  <link rel="stylesheet" href="/DBPROJECT/assets/css/style.css">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    /* Small inline safeguard: ensure font family if assets CSS missing */
    body { font-family: 'Inter', Arial, sans-serif; }
  </style>
</head>
<body class="p-4">

<!-- Navigation bar  -->
<nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
  <div class="container-fluid">
    <!-- Home -->
    <a class="navbar-brand" href="/DBPROJECT/index.php">Company System</a>

    <div class="d-flex">
      <ul class="navbar-nav me-auto d-flex flex-row gap-2">
        <li class="nav-item"><a class="nav-link" href="/DBPROJECT/employees/list.php">Employees</a></li>
        <li class="nav-item"><a class="nav-link" href="/DBPROJECT/departments/list.php">Departments</a></li>
        <li class="nav-item"><a class="nav-link" href="/DBPROJECT/email/list.php">Emails</a></li>
        <li class="nav-item"><a class="nav-link" href="/DBPROJECT/marketing_list/list.php">marketing list</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Main container start -->
<div class="container">
