<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (($_SESSION["logged_in"] ?? false) !== true) {
    header("Location: AdminLogin.php");
    exit;
}

$adminName = isset($_SESSION["admin_name"]) && is_string($_SESSION["admin_name"])
    ? $_SESSION["admin_name"]
    : "";
$activityDate = date("M j, Y");
?>
