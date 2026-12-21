<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require_once __DIR__ . "/../Model/db.php";

function getAdminRegistrationInput($name)
{
    $value = $_POST[$name] ?? "";
    return is_string($value) ? $value : "";
}

function registrationTextLength($value)
{
    return function_exists("mb_strlen") ? mb_strlen($value) : strlen($value);
}

function validateFullName($FullName)
{
    if ($FullName === "") return "Full Name Is Required";
    if (!preg_match("/^[\p{L}][\p{L} .'-]{2,49}$/u", $FullName)) {
        return "Name Must be 3-50 letters (spaces, dots, apostrophes, and hyphens are allowed)";
    }
    return "";
}

function validatePhone($Phone)
{
    if ($Phone === "") return "Phone Is Required";
    if (!preg_match('/^(?:\+?88)?01[3-9]\d{8}$/', $Phone)) return "Enter a Valid Phone Number";
    return "";
}

function validateEmail($Email)
{
    if ($Email === "") return "Email Is Required";
    if (strlen($Email) > 50) return "Email Must be 50 Characters or Fewer";
    if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) return "Enter a Valid Email Address";
    return "";
}

function validateDateOfBirth($DateOfBirth)
{
    if ($DateOfBirth === "") return "Date of Birth Is Required";
    $Date = DateTime::createFromFormat("!Y-m-d", $DateOfBirth);
    $Errors = DateTime::getLastErrors();
    if (!$Date || ($Errors !== false && ($Errors["warning_count"] > 0 || $Errors["error_count"] > 0)) || $Date->format("Y-m-d") !== $DateOfBirth) {
        return "Enter a Valid Date of Birth";
    }
    if ($Date < new DateTime("1900-01-01")) return "Date of Birth Cannot Be Before 1900-01-01";
    if ($Date > new DateTime("today")) return "Date of Birth Cannot Be In the Future";
    return "";
}

function validateGender($Gender)
{
    if ($Gender === "") return "Gender Is Required";
    if (!in_array($Gender, ["male", "female", "other"], true)) return "Select a Valid Gender";
    return "";
}

function validateDepartment($Department)
{
    if ($Department === "") return "Department Is Required";
    if (!in_array($Department, ["student-accounts", "marketplace", "support"], true)) return "Select a Valid Department";
    return "";
}

function validatePassword($Password)
{
    if ($Password === "") return "Password Is Required";
    if (strlen($Password) < 8) return "Password Must be at least 8 characters";
    if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $Password)) return "Please follow the rules";
    return "";
}

function validateConfirmPassword($Password, $ConfirmPassword)
{
    if ($ConfirmPassword === "") return "Confirm Password Is Required";
    if ($Password !== $ConfirmPassword) return "Passwords Do Not Match";
    return "";
}

$FullName = $Email = $Phone = $DateOfBirth = $Gender = $Department = "";
$Password = $ConfirmPassword = "";
$FullNameError = $EmailError = $PhoneError = $DateOfBirthError = "";
$GenderError = $DepartmentError = $PasswordError = $ConfirmPasswordError = "";
$Message = "";
$csrfToken = $_SESSION["admin_registration_csrf"] ?? "";
if (!is_string($csrfToken) || $csrfToken === "") {
    $csrfToken = bin2hex(random_bytes(32));
    $_SESSION["admin_registration_csrf"] = $csrfToken;
}

if (isset($_SESSION["registered_email"]) && is_string($_SESSION["registered_email"])) {
    $Email = $_SESSION["registered_email"];
}

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
    $postedToken = getAdminRegistrationInput("csrf_token");
    if (!hash_equals($csrfToken, $postedToken)) {
        $Message = "Your form session expired. Please reload the page and try again.";
    } else {
        $FullName = trim(getAdminRegistrationInput("fullName"));
        $Email = trim(getAdminRegistrationInput("email"));
        $Phone = trim(getAdminRegistrationInput("phone"));
        $DateOfBirth = trim(getAdminRegistrationInput("dateOfBirth"));
        $Gender = trim(getAdminRegistrationInput("gender"));
        $Department = trim(getAdminRegistrationInput("department"));
        $Password = getAdminRegistrationInput("password");
        $ConfirmPassword = getAdminRegistrationInput("confirmPassword");

        $FullNameError = validateFullName($FullName);
        if ($FullName !== "" && registrationTextLength($FullName) > 50) {
            $FullNameError = "Name Must be 50 Characters or Fewer";
        }
        $EmailError = validateEmail($Email);
        $PhoneError = validatePhone($Phone);
        $DateOfBirthError = validateDateOfBirth($DateOfBirth);
        $GenderError = validateGender($Gender);
        $DepartmentError = validateDepartment($Department);
        $PasswordError = validatePassword($Password);
        $ConfirmPasswordError = validateConfirmPassword($Password, $ConfirmPassword);

        if ($FullNameError === "" && $EmailError === "" && $PhoneError === "" && $DateOfBirthError === "" && $GenderError === "" && $DepartmentError === "" && $PasswordError === "" && $ConfirmPasswordError === "") {
            try {
                $db = new Database();
                if ($db->adminEmailExists($Email)) {
                    $EmailError = "Email Already Exists";
                } elseif ($db->createAdmin($FullName, $Email, $Phone, $DateOfBirth, $Gender, $Department, $Password)) {
                    $_SESSION["registered"] = true;
                    $_SESSION["registered_email"] = $Email;
                    $Message = "Registration Successful. You can now log in.";
                } else {
                    $Message = "Registration Failed";
                }
            } catch (mysqli_sql_exception $e) {
                error_log("Admin registration database error: " . $e->getMessage());
                if ($e->getCode() === 1062) {
                    $EmailError = "Email Already Exists";
                } else {
                    $Message = "Cannot save registration. Check that MySQL is running and the pabekothay database is available.";
                }
            }
        }
    }
}
?>
