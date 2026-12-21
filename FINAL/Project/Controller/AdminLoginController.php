<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require_once __DIR__ . "/../Model/db.php";

function getAdminLoginInput($name)
{
    $value = $_POST[$name] ?? "";
    return is_string($value) ? $value : "";
}

function validateLoginEmail($email)
{
    if ($email === "") return "Email Is Required";
    if (strlen($email) > 50) return "Enter an Email Address of 50 Characters or Fewer";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) return "Enter a Valid Email Address";
    return "";
}

function validateLoginPassword($password)
{
    if ($password === "") return "Password Is Required";
    return "";
}

$Email = "";
$Password = "";
$EmailError = "";
$PasswordError = "";
$Message = "";
$Remember = false;
$csrfToken = $_SESSION["admin_login_csrf"] ?? "";
if (!is_string($csrfToken) || $csrfToken === "") {
    $csrfToken = bin2hex(random_bytes(32));
    $_SESSION["admin_login_csrf"] = $csrfToken;
}

if (isset($_SESSION["registered_email"]) && is_string($_SESSION["registered_email"])) {
    $Email = $_SESSION["registered_email"];
}
if (isset($_COOKIE["remember_email"]) && is_string($_COOKIE["remember_email"])) {
    $Email = $_COOKIE["remember_email"];
    $Remember = true;
}

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
    $postedToken = getAdminLoginInput("csrf_token");
    if (!hash_equals($csrfToken, $postedToken)) {
        $Message = "Your form session expired. Please reload the page and try again.";
    } else {
        $Email = trim(getAdminLoginInput("email"));
        $Password = getAdminLoginInput("password");
        $Remember = isset($_POST["remember"]);

        $EmailError = validateLoginEmail($Email);
        $PasswordError = validateLoginPassword($Password);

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
                    unset($_SESSION["registered"], $_SESSION["registered_email"]);

                    $cookieOptions = [
                        "expires" => $Remember ? time() + 86400 * 3 : time() - 86400 * 3,
                        "path" => "/",
                        "secure" => isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
                        "httponly" => true,
                        "samesite" => "Lax"
                    ];
                    if ($Remember) {
                        setcookie("remember_email", $Email, $cookieOptions);
                    } else {
                        setcookie("remember_email", "", $cookieOptions);
                    }

                    header("Location: AdminDashboard.php");
                    exit;
                }

                $Message = "Invalid email or password";
            } catch (mysqli_sql_exception $e) {
                error_log("Admin login database error: " . $e->getMessage());
                $Message = "Cannot sign in. Check that MySQL is running and the pabekothay database is available.";
            }
        }
    }
}
?>
