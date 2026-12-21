<?php require_once __DIR__ . "/../../Controller/AdminDashboardController.php"; ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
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
            <p class="dash-desc">Overview of marketplace and platform activity.</p>
            <?php if ($adminName !== ""): ?>
                <p>Welcome, <?php echo htmlspecialchars($adminName); ?></p>
            <?php endif; ?>

            <div class="dash-sum">
                <div class="sum-card">
                    <p>Total Students</p>
                    <h2>1,248</h2>
                    <p>Registered accounts</p>
                </div>
                <div class="sum-card">
                    <p>Active Posts</p>
                    <h2>386</h2>
                    <p>Visible listings</p>
                </div>
                <div class="sum-card">
                    <p>Pending Requests</p>
                    <h2>42</h2>
                    <p>Need review</p>
                </div>
                <div class="sum-card">
                    <p>Staff Pending</p>
                    <h2>6</h2>
                    <p>Awaiting approval</p>
                </div>
            </div>

            <table class="act-table">
                <thead>
                    <tr>
                        <th>Activity</th>
                        <th>Details</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>New registration</td>
                        <td>Student account</td>
                        <td>Pending</td>
                        <td><?php echo htmlspecialchars($activityDate); ?></td>
                    </tr>
                    <tr>
                        <td>New listing</td>
                        <td>Arduino Lab Kit</td>
                        <td>Under review</td>
                        <td><?php echo htmlspecialchars($activityDate); ?></td>
                    </tr>
                    <tr>
                        <td>Buy request</td>
                        <td>Engineering Book</td>
                        <td>Pending</td>
                        <td><?php echo htmlspecialchars($activityDate); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <footer class="small-footer">© 2026 PabeKothay. All rights reserved.</footer>
    </body>
</html>