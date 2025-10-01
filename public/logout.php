<?php
require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../src/auth/Auth.php";

$auth = new Auth($mysqli);
$auth->logout();
header("Location: admin_login.php");
exit;
?>
