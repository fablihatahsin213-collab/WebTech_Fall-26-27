<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (($_SESSION["logged_in"] ?? false) !== true) {
    header("Location: AdminLogin.php");
    exit;
}

require_once __DIR__ . "/../Model/db.php";

function manageUsersPostString($key)
{
    $value = $_POST[$key] ?? "";
    return is_string($value) ? trim($value) : "";
}

function manageUsersTextLength($value)
{
    return function_exists("mb_strlen") ? mb_strlen($value) : strlen($value);
}

function redirectAfterManageUsersPost($message, $messageType, $search)
{
    $_SESSION["manage_users_flash"] = [
        "message" => $message,
        "type" => $messageType
    ];

    $url = "AdminManageUsers.php";
    if ($search !== "") {
        $url .= "?search=" . rawurlencode($search);
    }

    header("Location: " . $url);
    exit;
}

$userTypes = ["student", "delivery-man", "admin"];
$userStatuses = ["active", "inactive"];
$search = isset($_GET["search"]) && is_string($_GET["search"])
    ? trim($_GET["search"])
    : "";
$users = [];
$message = "";
$messageType = "success";
$csrfToken = $_SESSION["manage_users_csrf"] ?? "";
if (!is_string($csrfToken) || $csrfToken === "") {
    $csrfToken = bin2hex(random_bytes(32));
    $_SESSION["manage_users_csrf"] = $csrfToken;
}

if (isset($_SESSION["manage_users_flash"]) && is_array($_SESSION["manage_users_flash"])) {
    $message = is_string($_SESSION["manage_users_flash"]["message"] ?? null)
        ? $_SESSION["manage_users_flash"]["message"]
        : "";
    $messageType = ($_SESSION["manage_users_flash"]["type"] ?? "") === "error" ? "error" : "success";
    unset($_SESSION["manage_users_flash"]);
}

try {
    $db = new Database();

    if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
        $search = manageUsersPostString("search");
        $postedToken = $_POST["csrf_token"] ?? "";
        if (!is_string($postedToken) || !hash_equals($csrfToken, $postedToken)) {
            redirectAfterManageUsersPost("Your form session expired. Please try again.", "error", $search);
        }

        $action = manageUsersPostString("action");
        if (array_key_exists("update_user", $_POST)) {
            $action = "update";
        } elseif (array_key_exists("delete_user", $_POST)) {
            $action = "delete";
        }
        $messageType = "error";

        if ($action === "add") {
            $userId = manageUsersPostString("user_id");
            $fullName = manageUsersPostString("full_name");
            $department = manageUsersPostString("department");
            $userType = manageUsersPostString("user_type");
            $status = manageUsersPostString("status");

            if ($userId === "" || strlen($userId) > 50 || !preg_match('/^[A-Za-z0-9_-]+$/', $userId)) {
                $message = "Enter a user ID using letters, numbers, hyphens, or underscores (up to 50 characters).";
            } elseif ($fullName === "" || manageUsersTextLength($fullName) > 100) {
                $message = "Enter a name of 1 to 100 characters.";
            } elseif ($department === "" || manageUsersTextLength($department) > 100) {
                $message = "Enter a department of 1 to 100 characters.";
            } elseif (!in_array($userType, $userTypes, true)) {
                $message = "Select a valid user type.";
            } elseif (!in_array($status, $userStatuses, true)) {
                $message = "Select a valid status.";
            } else {
                $db->createManagedUser($userId, $fullName, $department, $userType, $status);
                $message = "User added successfully.";
                $messageType = "success";
            }
        } elseif ($action === "update") {
            $id = filter_var(
                manageUsersPostString("update_user"),
                FILTER_VALIDATE_INT,
                [
                    "options" => ["min_range" => 1]
                ]
            );

            if ($id === false) {
                $message = "Select a valid user.";
            } else {
                $postedTypes = $_POST["user_types"] ?? [];
                $postedStatuses = $_POST["statuses"] ?? [];
                $userType = is_array($postedTypes) && isset($postedTypes[$id]) && is_string($postedTypes[$id])
                    ? trim($postedTypes[$id])
                    : "";
                $status = is_array($postedStatuses) && isset($postedStatuses[$id]) && is_string($postedStatuses[$id])
                    ? trim($postedStatuses[$id])
                    : "";

                if (!in_array($userType, $userTypes, true)) {
                    $message = "Select a valid user type.";
                } elseif (!in_array($status, $userStatuses, true)) {
                    $message = "Select a valid status.";
                } elseif (!$db->managedUserExists($id)) {
                    $message = "The selected user could not be found.";
                } else {
                    $db->updateManagedUser($id, $userType, $status);
                    $message = "User updated successfully.";
                    $messageType = "success";
                }
            }
        } elseif ($action === "delete") {
            $id = filter_var(
                manageUsersPostString("delete_user"),
                FILTER_VALIDATE_INT,
                [
                    "options" => ["min_range" => 1]
                ]
            );
            if ($id === false) {
                $message = "Select a valid user.";
            } elseif (!$db->deleteManagedUser($id)) {
                $message = "The selected user could not be found.";
            } else {
                $message = "User deleted successfully.";
                $messageType = "success";
            }
        } elseif ($action === "bulk") {
            $selected = $_POST["selected_users"] ?? [];
            $selectedIds = [];
            $validSelection = is_array($selected);
            if ($validSelection) {
                foreach ($selected as $selectedId) {
                    if (!is_string($selectedId)) {
                        $validSelection = false;
                        break;
                    }
                    $id = filter_var($selectedId, FILTER_VALIDATE_INT, [
                        "options" => ["min_range" => 1]
                    ]);
                    if ($id === false) {
                        $validSelection = false;
                        break;
                    }
                    $selectedIds[$id] = $id;
                }
            }

            $bulkAction = manageUsersPostString("bulk_action");
            if (!$validSelection || !$selectedIds) {
                $message = "Select at least one valid user.";
            } elseif ($bulkAction === "activate" || $bulkAction === "deactivate" || $bulkAction === "change-status") {
                $status = $bulkAction === "activate"
                    ? "active"
                    : ($bulkAction === "deactivate" ? "inactive" : manageUsersPostString("bulk_status"));
                if (!in_array($status, $userStatuses, true)) {
                    $message = "Select a valid status for the bulk action.";
                } else {
                    $updated = $db->bulkUpdateManagedUserStatus(array_values($selectedIds), $status);
                    $message = $updated > 0
                        ? "Status updated for " . count($selectedIds) . " selected user(s)."
                        : "The selected users already have that status.";
                    $messageType = "success";
                }
            } elseif ($bulkAction === "change-user-type") {
                $userType = manageUsersPostString("bulk_user_type");
                if (!in_array($userType, $userTypes, true)) {
                    $message = "Select a valid user type for the bulk action.";
                } else {
                    $updated = $db->bulkUpdateManagedUserType(array_values($selectedIds), $userType);
                    $message = $updated > 0
                        ? "User type updated for " . count($selectedIds) . " selected user(s)."
                        : "The selected users already have that user type.";
                    $messageType = "success";
                }
            } else {
                $message = "Select a valid bulk action.";
            }
        } else {
            $message = "Select a valid action.";
        }

        redirectAfterManageUsersPost(
            $message,
            $messageType,
            $search
        );
    }

    $users = $db->getManagedUsers($search);
} catch (mysqli_sql_exception $e) {
    error_log("Manage users database error: " . $e->getMessage());
    $messageType = "error";
    $message = $e->getCode() === 1062
        ? "That user ID already exists."
        : "Unable to complete the request. Check that MySQL is running and the pabekothay database is available.";

    if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
        redirectAfterManageUsersPost($message, $messageType, $search);
    }
}
?>
