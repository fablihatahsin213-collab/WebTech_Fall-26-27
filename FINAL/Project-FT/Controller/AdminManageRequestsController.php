<?php
session_start();

if (($_SESSION["logged_in"] ?? false) !== true) {
    header("Location: AdminLogin.php");
    exit;
}

require_once __DIR__ . "/../Model/db.php";

$requestTypes = [
    "buy" => "Buy",
    "exchange" => "Exchange"
];
$requestStatuses = [
    "pending" => "Pending",
    "approved" => "Approved",
    "completed" => "Completed",
    "rejected" => "Rejected"
];
$type = isset($_GET["type"]) && is_string($_GET["type"])
    ? trim($_GET["type"])
    : "";
$status = isset($_GET["status"]) && is_string($_GET["status"])
    ? trim($_GET["status"])
    : "";
$message = $_SESSION["manage_requests_message"] ?? "";
$message = is_string($message) ? $message : "";
unset($_SESSION["manage_requests_message"]);

$db = new Database();

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
    $type = isset($_POST["type_filter"]) && is_string($_POST["type_filter"])
        ? trim($_POST["type_filter"])
        : "";
    $status = isset($_POST["status_filter"]) && is_string($_POST["status_filter"])
        ? trim($_POST["status_filter"])
        : "";
    $id = filter_var(
        $_POST["update_request"] ?? "",
        FILTER_VALIDATE_INT,
        ["options" => ["min_range" => 1]]
    );
    $postedTypes = $_POST["request_types"] ?? [];
    $postedStatuses = $_POST["request_statuses"] ?? [];
    $requestType = is_array($postedTypes) && isset($postedTypes[$id]) && is_string($postedTypes[$id])
        ? trim($postedTypes[$id])
        : "";
    $requestStatus = is_array($postedStatuses) && isset($postedStatuses[$id]) && is_string($postedStatuses[$id])
        ? trim($postedStatuses[$id])
        : "";

    if ($id === false) {
        $message = "Select a valid request.";
    } elseif (!array_key_exists($requestType, $requestTypes)) {
        $message = "Select a valid request type.";
    } elseif (!array_key_exists($requestStatus, $requestStatuses)) {
        $message = "Select a valid status.";
    } elseif (!$db->managedRequestExists($id)) {
        $message = "The selected request could not be found.";
    } elseif ($db->updateManagedRequest($id, $requestType, $requestStatus)) {
        $message = "Request updated successfully.";
    } else {
        $message = "Unable to update the request.";
    }

    $_SESSION["manage_requests_message"] = $message;
    $filters = [];
    if ($type !== "") {
        $filters["type"] = $type;
    }
    if ($status !== "") {
        $filters["status"] = $status;
    }
    $url = "AdminManageRequests.php";
    if ($filters) {
        $url .= "?" . http_build_query($filters);
    }
    header("Location: " . $url);
    exit;
}

$requests = $db->getManagedRequests($type, $status);
?>
