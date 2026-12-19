<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require_once __DIR__ . "/../Model/db.php";

function validateEmail($Email)
{
    if ($Email === "") return "Email Is Required";
    if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) return "Enter a Valid Email Address";
    return "";
}

function validatePassword($Password)
{
    if ($Password === "") return "Password Is Required";
    return "";
}

$Email = "";
$Password = "";
$EmailError = "";
$PasswordError = "";
$Message = "";
$Remember = false;

if (isset($_COOKIE["remember_email"])) {
    $Email = $_COOKIE["remember_email"];
    $Remember = true;
}

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
    $Email = trim($_POST["email"] ?? "");
    $Password = $_POST["password"] ?? "";
    $Remember = isset($_POST["remember"]);

    $EmailError = validateEmail($Email);
    $PasswordError = validatePassword($Password);

    if ($EmailError === "" && $PasswordError === "") {
        try {
            $db = new Database();
            $admin = $db->loginAdmin($Email, $Password);
            if ($admin !== null) {
                session_regenerate_id(true);
                $_SESSION["logged_in"] = true;
                $_SESSION["admin_id"] = $admin["id"];
                $_SESSION["admin_name"] = $admin["full_name"];
                $_SESSION["email"] = $admin["email"];
                $_SESSION["department"] = $admin["department"];
                $Message = "Logged In Successfully";
                if ($Remember) {
                    setcookie("remember_email", $Email, time() + 86400 * 3, "/");
                } else {
                    setcookie("remember_email", "", time() - 86400 * 3, "/");
                }
            } else {
                $Message = "Invalid email or password";
            }
        } catch (mysqli_sql_exception $e) {
            error_log("Admin login database error: " . $e->getMessage());
            $Message = "Cannot sign in. Check that MySQL is running and the pabekothay database and admins table exist.";
        }
    }
}
?>
