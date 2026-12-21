<?php require_once __DIR__ . "/../../Controller/AdminManageUsersController.php"; ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Manage Users | PabeKothay</title>
        <link rel="stylesheet" href="../Design/style1.css">
    </head>
    <body id="users">
        <div class="hdr">
            <img src="pabekothay logo 1.jpeg" id="logo">
            <h2>PabeKothay</h2>
            <p class="tag">Find what you need, share what you have</p>
            <p class="port">Admin Portal</p>
        </div>

        <div class="side">
            <a href="AdminDashboard.php">Dashboard</a>
            <a href="AdminManageUsers.php">Users</a>
            <a href="AdminManagePosts.php">Posts</a>
            <a href="AdminManageRequests.php">Requests</a>
            <a href="AdminSettings.php">Settings</a>
            <a class="out" href="AdminLogin.php">Log out</a>
        </div>

        <div class="box">
            <h1>Manage Users</h1>
            <p>Search and manage user accounts</p>

            <?php if ($message !== ""): ?>
                <p class="manage-message <?php echo $messageType === "error" ? "error" : "success"; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </p>
            <?php endif; ?>

            <form class="srch" method="get" action="">
                <input
                    type="text"
                    name="search"
                    placeholder="Search by name or ID"
                    value="<?php echo htmlspecialchars($search); ?>"
                >
                <input type="submit" value="Search">
            </form>

            <form class="bulk user-add" method="post" action="">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">
                <input type="hidden" name="action" value="add">

                <label>
                    User ID
                    <input type="text" name="user_id" maxlength="50" required>
                </label>
                <label>
                    Full name
                    <input type="text" name="full_name" maxlength="100" required>
                </label>
                <label>
                    Department
                    <input type="text" name="department" maxlength="100" required>
                </label>
                <label>
                    User type
                    <select name="user_type" required>
                        <option value="student">Student</option>
                        <option value="delivery-man">Delivery Man</option>
                        <option value="admin">Admin</option>
                    </select>
                </label>
                <label>
                    Status
                    <select name="status" required>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </label>
                <button type="submit">Add user</button>
            </form>

            <form method="post" action="">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">

                <div class="bulk">
                    <label for="bulkAction">Bulk action</label>
                    <select id="bulkAction" name="bulk_action">
                        <option value="">Choose action</option>
                        <option value="change-status">Change Status</option>
                        <option value="activate">Activate</option>
                        <option value="deactivate">Deactivate</option>
                        <option value="change-user-type">Change User Type</option>
                    </select>

                    <label for="bulkStatus">Status</label>
                    <select id="bulkStatus" name="bulk_status">
                        <option value="">Select status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>

                    <label for="bulkUserType">User type</label>
                    <select id="bulkUserType" name="bulk_user_type">
                        <option value="">Select user type</option>
                        <option value="student">Student</option>
                        <option value="delivery-man">Delivery Man</option>
                        <option value="admin">Admin</option>
                    </select>

                    <button id="applyBulkAction" type="submit" name="action" value="bulk">Apply</button>
                </div>

                <div class="wrap">
                    <table class="utable">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>User ID</th>
                                <th>Department</th>
                                <th>User Type</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!$users): ?>
                                <tr>
                                    <td colspan="6">No users found. Add a user above to get started.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($users as $user): ?>
                                    <?php $recordId = (int) $user["id"]; ?>
                                    <tr>
                                        <td>
                                            <input
                                                class="urow"
                                                type="checkbox"
                                                name="selected_users[]"
                                                value="<?php echo $recordId; ?>"
                                            >
                                            <?php echo htmlspecialchars($user["full_name"]); ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($user["user_id"]); ?></td>
                                        <td><?php echo htmlspecialchars($user["department"]); ?></td>
                                        <td>
                                            <select name="user_types[<?php echo $recordId; ?>]">
                                                <?php foreach ($userTypes as $userType): ?>
                                                    <option
                                                        value="<?php echo htmlspecialchars($userType); ?>"
                                                        <?php echo $user["user_type"] === $userType ? "selected" : ""; ?>
                                                    >
                                                        <?php echo htmlspecialchars(ucwords(str_replace("-", " ", $userType))); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </td>
                                        <td>
                                            <select name="statuses[<?php echo $recordId; ?>]">
                                                <?php foreach ($userStatuses as $status): ?>
                                                    <option
                                                        value="<?php echo htmlspecialchars($status); ?>"
                                                        <?php echo $user["status"] === $status ? "selected" : ""; ?>
                                                    >
                                                        <?php echo htmlspecialchars(ucfirst($status)); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </td>
                                        <td>
                                            <button class="upd" type="submit" name="update_user" value="<?php echo $recordId; ?>">
                                                Update
                                            </button>
                                            <button class="del" type="submit" name="delete_user" value="<?php echo $recordId; ?>">
                                                Delete
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </form>

            <p>Select users to apply a bulk action, or edit a user's type or status and click Update.</p>
        </div>

        <footer class="small-footer">© 2026 PabeKothay. All rights reserved.</footer>
    </body>
</html>
