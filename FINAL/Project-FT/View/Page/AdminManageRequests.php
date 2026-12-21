<?php require_once __DIR__ . "/../../Controller/AdminManageRequestsController.php"; ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Manage Requests | PabeKothay</title>
        <link rel="stylesheet" href="../Design/style1.css">
    </head>
    <body id="req">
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
            <h1>Manage Requests</h1>
            <p>Review buy and exchange requests</p>

            <?php if ($message !== ""): ?>
                <p class="manage-message"><?php echo htmlspecialchars($message); ?></p>
            <?php endif; ?>

            <form class="rfilter" method="get" action="">
                <select name="type">
                    <option value="">All Requests</option>
                    <?php foreach ($requestTypes as $typeValue => $typeLabel): ?>
                        <option
                            value="<?php echo htmlspecialchars($typeValue); ?>"
                            <?php echo $type === $typeValue ? "selected" : ""; ?>
                        >
                            <?php echo htmlspecialchars($typeLabel); ?> Requests
                        </option>
                    <?php endforeach; ?>
                </select>

                <select name="status">
                    <option value="">All statuses</option>
                    <?php foreach ($requestStatuses as $statusValue => $statusLabel): ?>
                        <option
                            value="<?php echo htmlspecialchars($statusValue); ?>"
                            <?php echo $status === $statusValue ? "selected" : ""; ?>
                        >
                            <?php echo htmlspecialchars($statusLabel); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <input type="submit" value="Filter">
            </form>

            <form method="post" action="">
                <input type="hidden" name="type_filter" value="<?php echo htmlspecialchars($type); ?>">
                <input type="hidden" name="status_filter" value="<?php echo htmlspecialchars($status); ?>">

                <table class="rtable">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Requester</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$requests): ?>
                            <tr>
                                <td colspan="5">No requests found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($requests as $request): ?>
                                <?php $requestId = (int) $request["id"]; ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($request["item_name"]); ?></td>
                                    <td><?php echo htmlspecialchars($request["requester_name"]); ?></td>
                                    <td>
                                        <select name="request_types[<?php echo $requestId; ?>]">
                                            <?php foreach ($requestTypes as $typeValue => $typeLabel): ?>
                                                <option
                                                    value="<?php echo htmlspecialchars($typeValue); ?>"
                                                    <?php echo $request["request_type"] === $typeValue ? "selected" : ""; ?>
                                                >
                                                    <?php echo htmlspecialchars($typeLabel); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td>
                                        <select name="request_statuses[<?php echo $requestId; ?>]">
                                            <?php foreach ($requestStatuses as $statusValue => $statusLabel): ?>
                                                <option
                                                    value="<?php echo htmlspecialchars($statusValue); ?>"
                                                    <?php echo $request["status"] === $statusValue ? "selected" : ""; ?>
                                                >
                                                    <?php echo htmlspecialchars($statusLabel); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td>
                                        <button class="upd" type="submit" name="update_request" value="<?php echo $requestId; ?>">
                                            Update
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </form>

            <p>Open a request to review its details and update its status.</p>
        </div>

        <footer class="small-footer">© 2026 PabeKothay. All rights reserved.</footer>
    </body>
</html>
