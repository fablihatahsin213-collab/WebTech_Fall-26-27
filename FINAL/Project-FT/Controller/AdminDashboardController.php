<?php
session_start();

if (($_SESSION["logged_in"] ?? false) !== true) {
    header("Location: AdminLogin.php");
    exit;
}

$adminName = isset($_SESSION["admin_name"]) && is_string($_SESSION["admin_name"])
    ? $_SESSION["admin_name"]
    : "Administrator";
$adminEmail = isset($_SESSION["email"]) && is_string($_SESSION["email"])
    ? $_SESSION["email"]
    : "";
$adminId = isset($_SESSION["admin_id"]) && (is_int($_SESSION["admin_id"]) || is_string($_SESSION["admin_id"]))
    ? (string)$_SESSION["admin_id"]
    : "";
$departmentValue = isset($_SESSION["department"]) && is_string($_SESSION["department"])
    ? $_SESSION["department"]
    : "";
$departmentNames = [
    "student-accounts" => "Student Accounts",
    "marketplace" => "Marketplace",
    "support" => "Customer Support"
];
$department = $departmentNames[$departmentValue] ?? ($departmentValue !== "" ? $departmentValue : "Not assigned");
$dashboardDate = date("M j, Y");
?>
