<?php
session_start();

if (($_SESSION["logged_in"] ?? false) !== true) {
    header("Location: AdminLogin.php");
    exit;
}

$adminId = filter_var(
    $_SESSION["admin_id"] ?? "",
    FILTER_VALIDATE_INT,
    ["options" => ["min_range" => 1]]
);
if ($adminId === false) {
    header("Location: AdminLogin.php");
    exit;
}

require_once __DIR__ . "/../Model/db.php";

$currentPasswordError = "";
$newPasswordError = "";
$confirmPasswordError = "";
$message = isset($_SESSION["settings_message"]) && is_string($_SESSION["settings_message"])
    ? $_SESSION["settings_message"]
    : "";
unset($_SESSION["settings_message"]);

$db = new Database();

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
    $action = $_POST["action"] ?? "";
    $action = is_string($action) ? $action : "";

    if ($action === "reset") {
        header("Location: AdminSettings.php");
        exit;
    }

    $currentPassword = $_POST["currentPassword"] ?? "";
    $newPassword = $_POST["newPassword"] ?? "";
    $confirmPassword = $_POST["confirmPassword"] ?? "";
    $currentPassword = is_string($currentPassword) ? $currentPassword : "";
    $newPassword = is_string($newPassword) ? $newPassword : "";
    $confirmPassword = is_string($confirmPassword) ? $confirmPassword : "";

    if ($currentPassword === "") {
        $currentPasswordError = "Enter your current password.";
    } elseif (!$db->verifyAdminPassword($adminId, $currentPassword)) {
        $currentPasswordError = "Current password is incorrect.";
    }

    if ($newPassword === "") {
        $newPasswordError = "Enter a new password.";
    } elseif (strlen($newPassword) < 8) {
        $newPasswordError = "Password must be at least 8 characters long.";
    } elseif (!preg_match('/[A-Z]/', $newPassword)) {
        $newPasswordError = "Password must include at least one uppercase letter (A-Z).";
    } elseif (!preg_match('/[a-z]/', $newPassword)) {
        $newPasswordError = "Password must include at least one lowercase letter (a-z).";
    } elseif (!preg_match('/[0-9]/', $newPassword)) {
        $newPasswordError = "Password must include at least one number (0-9).";
    }

    if ($confirmPassword === "") {
        $confirmPasswordError = "Confirm your new password.";
    } elseif ($newPassword !== $confirmPassword) {
        $confirmPasswordError = "Passwords do not match.";
    }

    if (
        $currentPasswordError === "" &&
        $newPasswordError === "" &&
        $confirmPasswordError === ""
    ) {
        if ($db->updateAdminPassword($adminId, $newPassword)) {
            $_SESSION["settings_message"] = "Password updated successfully.";
            header("Location: AdminSettings.php");
            exit;
        }

        $message = "Unable to update the password. Please try again.";
    }
}
?>
