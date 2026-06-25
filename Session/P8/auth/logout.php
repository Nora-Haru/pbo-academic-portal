<?php
require_once '../config/Database.php';
require_once '../classes/User.php';
$db = (new \Database())->getConnection();
$user = new \User($db);
$user->logout();
header("Location: login.php");
exit;
?>