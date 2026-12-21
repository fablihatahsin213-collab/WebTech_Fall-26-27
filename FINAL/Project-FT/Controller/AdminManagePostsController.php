<?php
session_start();

if (($_SESSION["logged_in"] ?? false) !== true) {
    header("Location: AdminLogin.php");
    exit;
}

require_once __DIR__ . "/../Model/db.php";

function managePostsPostString($key)
{
    $value = $_POST[$key] ?? "";
    return is_string($value) ? trim($value) : "";
}

function redirectAfterManagePostsPost($message, $messageType, $search, $category, $status)
{
    $_SESSION["manage_posts_flash"] = [
        "message" => $message,
        "type" => $messageType
    ];

    $filters = [
        "search" => $search,
        "category" => $category,
        "status" => $status
    ];
    $filters = array_filter($filters, function ($value) {
        return $value !== "";
    });
    $url = "AdminManagePosts.php";
    if ($filters) {
        $url .= "?" . http_build_query($filters);
    }

    header("Location: " . $url);
    exit;
}

$postStatuses = [
    "active" => "Active",
    "pending" => "Pending",
    "rejected" => "Rejected"
];
$postCategories = ["Books", "Lab kits", "Accessories"];
$search = isset($_GET["search"]) && is_string($_GET["search"])
    ? trim($_GET["search"])
    : "";
$category = isset($_GET["category"]) && is_string($_GET["category"])
    ? trim($_GET["category"])
    : "";
$statusFilter = isset($_GET["status"]) && is_string($_GET["status"])
    ? trim($_GET["status"])
    : "";
$posts = [];
$message = "";
$messageType = "success";
$csrfToken = $_SESSION["manage_posts_csrf"] ?? "";
if (!is_string($csrfToken) || $csrfToken === "") {
    $csrfToken = bin2hex(random_bytes(32));
    $_SESSION["manage_posts_csrf"] = $csrfToken;
}

if (isset($_SESSION["manage_posts_flash"]) && is_array($_SESSION["manage_posts_flash"])) {
    $message = is_string($_SESSION["manage_posts_flash"]["message"] ?? null)
        ? $_SESSION["manage_posts_flash"]["message"]
        : "";
    $messageType = ($_SESSION["manage_posts_flash"]["type"] ?? "") === "error" ? "error" : "success";
    unset($_SESSION["manage_posts_flash"]);
}

$db = new Database();

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
    $search = managePostsPostString("search");
    $category = managePostsPostString("category");
    $statusFilter = managePostsPostString("status_filter");
    $postedToken = $_POST["csrf_token"] ?? "";
    if (!is_string($postedToken) || !hash_equals($csrfToken, $postedToken)) {
        redirectAfterManagePostsPost(
            "Your form session expired. Please try again.",
            "error",
            $search,
            $category,
            $statusFilter
        );
    }

    $action = managePostsPostString("action");
    if (array_key_exists("update_post", $_POST)) {
        $action = "update";
    }
    $messageType = "error";

    if ($action === "update") {
        $id = filter_var(
            managePostsPostString("update_post"),
            FILTER_VALIDATE_INT,
            ["options" => ["min_range" => 1]]
        );

        if ($id === false) {
            $message = "Select a valid post.";
        } else {
            $postedStatuses = $_POST["post_statuses"] ?? [];
            $postStatus = is_array($postedStatuses) && isset($postedStatuses[$id]) && is_string($postedStatuses[$id])
                ? trim($postedStatuses[$id])
                : "";

            if (!array_key_exists($postStatus, $postStatuses)) {
                $message = "Select a valid status.";
            } elseif (!$db->managedPostExists($id)) {
                $message = "The selected post could not be found.";
            } else {
                $updated = $db->updateManagedPostStatus($id, $postStatus);
                if ($updated === false) {
                    $message = "Unable to update the post.";
                } else {
                    $message = $updated > 0
                        ? "Post status updated successfully."
                        : "The post already has that status.";
                    $messageType = "success";
                }
            }
        }
    } elseif ($action === "bulk") {
        $selected = $_POST["selected_posts"] ?? [];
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

        $bulkStatus = managePostsPostString("bulk_action");
        if (!$validSelection || !$selectedIds) {
            $message = "Select at least one post.";
        } elseif (!array_key_exists($bulkStatus, $postStatuses)) {
            $message = "Choose a valid bulk status.";
        } else {
            $updated = $db->bulkUpdateManagedPostStatus(array_values($selectedIds), $bulkStatus);
            if ($updated === false) {
                $message = "Unable to update the selected posts.";
            } else {
                $message = $updated > 0
                    ? "Status updated for " . $updated . " selected post(s)."
                    : "The selected posts already have that status.";
                $messageType = "success";
            }
        }
    } else {
        $message = "Select a valid action.";
    }

    redirectAfterManagePostsPost($message, $messageType, $search, $category, $statusFilter);
}

$posts = $db->getManagedPosts($search, $category, $statusFilter);
?>
