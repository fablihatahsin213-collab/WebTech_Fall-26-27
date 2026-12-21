<?php
session_start();
require_once __DIR__ . "/../Model/db.php";

function getAdminRegistrationInput($name)
{
    $value = $_POST[$name] ?? "";
    return is_string($value) ? trim($value) : "";
}

function getAdminRegistrationPassword($name)
{
    $value = $_POST[$name] ?? "";
    return is_string($value) ? $value : "";
}

function validateAdminFullName($fullName)
{
    if ($fullName === "") {
        return "Enter your full name.";
    }
    if (!preg_match('/^[\p{L}][\p{L}. \'-]{2,49}$/u', $fullName)) {
        return "Name must be 3-50 characters and contain only letters, spaces, dots, or hyphens.";
    }
    return "";
}

function validateAdminRegistrationEmail($email)
{
    if ($email === "") {
        return "Enter your official work email.";
    }
    if (strlen($email) > 50 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Enter a valid email address of 50 characters or fewer.";
    }
    return "";
}

function validateAdminRegistrationPhone($phone)
{
    if ($phone === "") {
        return "Enter your phone number.";
    }
    if (!preg_match('/^01[3-9]\d{8}$/', $phone)) {
        return "Enter a valid 11-digit Bangladesh mobile number.";
    }
    return "";
}

function validateAdminDateOfBirth($dateOfBirth)
{
    if ($dateOfBirth === "") {
        return "Enter your date of birth.";
    }
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $dateOfBirth, $parts)) {
        return "Enter a valid date of birth.";
    }
    if (!checkdate((int)$parts[2], (int)$parts[3], (int)$parts[1])) {
        return "Enter a valid date of birth.";
    }
    if ($dateOfBirth < "1900-01-01" || $dateOfBirth > date("Y-m-d")) {
        return "Date of birth must be between 1900 and today.";
    }
    return "";
}

function validateAdminGender($gender)
{
    return in_array($gender, ["male", "female", "other"], true)
        ? ""
        : "Select a gender.";
}

function validateAdminDepartment($department)
{
    return in_array($department, ["student-accounts", "marketplace", "support"], true)
        ? ""
        : "Select a valid admin department.";
}

function validateAdminRegistrationPassword($password)
{
    if ($password === "") {
        return "Create a password.";
    }
    if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/', $password)) {
        return "Password must be at least 8 characters and include uppercase, lowercase, a number, and a symbol.";
    }
    return "";
}

$FullName = "";
$Email = "";
$Phone = "";
$DateOfBirth = "";
$Gender = "";
$Department = "";
$Password = "";
$ConfirmPassword = "";

$FullNameError = "";
$EmailError = "";
$PhoneError = "";
$DateOfBirthError = "";
$GenderError = "";
$DepartmentError = "";
$PasswordError = "";
$ConfirmPasswordError = "";
$Message = "";

$csrfToken = $_SESSION["admin_reg_csrf"] ?? "";
if (!is_string($csrfToken) || $csrfToken === "") {
    $csrfToken = bin2hex(random_bytes(32));
    $_SESSION["admin_reg_csrf"] = $csrfToken;
}

if (isset($_POST["checkEmail"])) {
    $emailToCheck = strtolower(getAdminRegistrationInput("email"));
    $emailError = validateAdminRegistrationEmail($emailToCheck);
    if ($emailError === "") {
        $db = new Database();
        if ($db->emailExists($emailToCheck)) {
            $emailError = "Email Already Exist";
        }
    }

    echo $emailError === ""
        ? "<span class='success'> Email Available </span>"
        : $emailError;
    exit;
}

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
    $FullName = getAdminRegistrationInput("fullName");
    $Email = strtolower(getAdminRegistrationInput("email"));
    $Phone = getAdminRegistrationInput("phone");
    $DateOfBirth = getAdminRegistrationInput("dateOfBirth");
    $Gender = getAdminRegistrationInput("gender");
    $Department = getAdminRegistrationInput("department");
    $Password = getAdminRegistrationPassword("password");
    $ConfirmPassword = getAdminRegistrationPassword("confirmPassword");
    $postedToken = $_POST["csrf_token"] ?? "";

    if (!is_string($postedToken) || !hash_equals($csrfToken, $postedToken)) {
        $Message = "Your form session expired. Please reload the page and try again.";
    } else {
        $FullNameError = validateAdminFullName($FullName);
        $EmailError = validateAdminRegistrationEmail($Email);
        $PhoneError = validateAdminRegistrationPhone($Phone);
        $DateOfBirthError = validateAdminDateOfBirth($DateOfBirth);
        $GenderError = validateAdminGender($Gender);
        $DepartmentError = validateAdminDepartment($Department);
        $PasswordError = validateAdminRegistrationPassword($Password);
        if ($ConfirmPassword === "") {
            $ConfirmPasswordError = "Confirm your password.";
        } elseif ($Password !== $ConfirmPassword) {
            $ConfirmPasswordError = "Passwords do not match.";
        }

        if (
            $FullNameError === "" && $EmailError === "" && $PhoneError === "" &&
            $DateOfBirthError === "" && $GenderError === "" && $DepartmentError === "" &&
            $PasswordError === "" && $ConfirmPasswordError === ""
        ) {
            $db = new Database();
            if ($db->emailExists($Email)) {
                $EmailError = "An account with this email already exists.";
            } elseif ($db->createAdmin(
                $FullName,
                $Email,
                $Phone,
                $DateOfBirth,
                $Gender,
                $Department,
                $Password
            )) {
                $_SESSION["registered_email"] = $Email;
                $_SESSION["registration_message"] = "Account created successfully. You can now sign in.";
                unset($_SESSION["admin_reg_csrf"]);
                header("Location: AdminLogin.php");
                exit;
            } else {
                $Message = "Registration failed. Please try again.";
            }
        }
    }
}
?>