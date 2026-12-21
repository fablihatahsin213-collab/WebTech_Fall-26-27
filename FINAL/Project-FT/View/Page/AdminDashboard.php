<?php
require_once __DIR__ . "/../../Controller/AdminDashboardController.php";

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
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Dashboard | PabeKothay</title>
        <link rel="stylesheet" href="../Design/style1.css">
    </head>
    <body class="dash">
        <div class="hdr">
            <img src="pabekothay logo 1.jpeg" id="logo">
            <h2>PabeKothay</h2>
            <p class="tag">Find what you need, share what you have</p>
            <p class="port">Admin Portal</p>
        </div>

        <div class="side">
            <a class="act" href="AdminDashboard.php">Dashboard</a>
            <a href="AdminManageUsers.php">Users</a>
            <a href="AdminManagePosts.php">Posts</a>
            <a href="AdminManageRequests.php">Requests</a>
            <a href="AdminSettings.php">Settings</a>
            <a class="out" href="AdminLogin.php">Log out</a>
        </div>

        <div class="dash-main">
            <h1>Dashboard</h1>
            <p class="dash-desc">Administrator account overview and quick links.</p>
            <p>Welcome, <?php echo htmlspecialchars($adminName); ?><?php if ($adminEmail !== ""): ?> (<?php echo htmlspecialchars($adminEmail); ?>)<?php endif; ?></p>

            <div class="dash-sum">
                <div class="sum-card">
                    <p>Admin ID</p>
                    <h2><?php echo $adminId !== "" ? "#" . htmlspecialchars($adminId) : "N/A"; ?></h2>
                    <p>Signed-in account</p>
                </div>
                <div class="sum-card">
                    <p>Department</p>
                    <h2><?php echo htmlspecialchars($department); ?></h2>
                    <p>Assigned department</p>
                </div>
                <div class="sum-card">
                    <p>Account status</p>
                    <h2>Active</h2>
                    <p>Signed in</p>
                </div>
                <div class="sum-card">
                    <p>Today</p>
                    <h2><?php echo htmlspecialchars($dashboardDate); ?></h2>
                    <p>Dashboard date</p>
                </div>
            </div>

            <table class="act-table">
                <thead>
                    <tr>
                        <th>Management area</th>
                        <th>Description</th>
                        <th>Open</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Users</td>
                        <td>Search and manage user accounts</td>
                        <td><a href="AdminManageUsers.php">Manage users</a></td>
                    </tr>
                    <tr>
                        <td>Posts</td>
                        <td>Review and manage marketplace posts</td>
                        <td><a href="AdminManagePosts.php">Manage posts</a></td>
                    </tr>
                    <tr>
                        <td>Requests</td>
                        <td>Review marketplace requests</td>
                        <td><a href="AdminManageRequests.php">Manage requests</a></td>
                    </tr>
                    <tr>
                        <td>Settings</td>
                        <td>Update administrator settings</td>
                        <td><a href="AdminSettings.php">Open settings</a></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <footer class="small-footer">© 2026 PabeKothay. All rights reserved.</footer>
    </body>
</html>