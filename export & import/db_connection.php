<?php
require_once 'db_config.php';
$link = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($link->connect_errno) {
    die("Connection failed: " . $link->connect_error);
}
$link->set_charset("utf8mb4");
return $link;
?>