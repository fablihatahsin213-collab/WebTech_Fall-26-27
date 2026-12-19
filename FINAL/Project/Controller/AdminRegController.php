<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require_once __DIR__ . "/../Model/db.php";

function validateFullName($FullName)
{
    if ($FullName === "") return "Full Name Is Required";
    if (!preg_match("/^[a-zA-Z. ]{3,50}$/", $FullName)) return "Name Must be 3-50 letters (Space and dot will be allowed)";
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

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
    $FullName = trim($_POST["fullName"] ?? "");
    $Email = trim($_POST["email"] ?? "");
    $Phone = trim($_POST["phone"] ?? "");
    $DateOfBirth = trim($_POST["dateOfBirth"] ?? "");
    $Gender = trim($_POST["gender"] ?? "");
    $Department = trim($_POST["department"] ?? "");
    $Password = $_POST["password"] ?? "";
    $ConfirmPassword = $_POST["confirmPassword"] ?? "";

    $FullNameError = validateFullName($FullName);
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
                $_SESSION["email"] = $Email;
                $Message = "Registration Successful";
                setcookie("registered_email", $Email, time() + 86400 * 3, "/");
            } else {
                $Message = "Registration Failed";
            }
        } catch (mysqli_sql_exception $e) {
            error_log("Admin registration database error: " . $e->getMessage());
            $Message = "Cannot save registration. Check that MySQL is running, the pabekothay database exists, and the admins table has been created.";
        }
    }
}
?>
