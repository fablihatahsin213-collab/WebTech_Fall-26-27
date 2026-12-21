<?php require_once __DIR__ . "/../../Controller/AdminManagePostsController.php"; ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Manage Posts | PabeKothay</title>
        <link rel="stylesheet" href="../Design/style1.css">
    </head>
    <body id="posts">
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
            <h1>Manage Posts</h1>
            <p>Review marketplace listings and availability</p>

            <?php if ($message !== ""): ?>
                <p class="manage-message <?php echo $messageType === "error" ? "error" : "success"; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </p>
            <?php endif; ?>

            <form method="get" action="">
                <input
                    type="text"
                    name="search"
                    placeholder="Search items..."
                    value="<?php echo htmlspecialchars($search); ?>"
                >
                <select name="category">
                    <option value="">All categories</option>
                    <?php foreach ($postCategories as $postCategory): ?>
                        <option
                            value="<?php echo htmlspecialchars($postCategory); ?>"
                            <?php echo $category === $postCategory ? "selected" : ""; ?>
                        >
                            <?php echo htmlspecialchars($postCategory); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <select name="status">
                    <option value="">All statuses</option>
                    <?php foreach ($postStatuses as $statusValue => $statusLabel): ?>
                        <option
                            value="<?php echo htmlspecialchars($statusValue); ?>"
                            <?php echo $statusFilter === $statusValue ? "selected" : ""; ?>
                        >
                            <?php echo htmlspecialchars($statusLabel); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <input type="submit" value="Search">
            </form>

            <form method="post" action="">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">
                <input type="hidden" name="category" value="<?php echo htmlspecialchars($category); ?>">
                <input type="hidden" name="status_filter" value="<?php echo htmlspecialchars($statusFilter); ?>">

                <div class="bulk pbulk">
                    <label for="postBulkAction">Bulk action</label>
                    <select id="postBulkAction" name="bulk_action">
                        <option value="">Choose action</option>
                        <?php foreach ($postStatuses as $statusValue => $statusLabel): ?>
                            <option value="<?php echo htmlspecialchars($statusValue); ?>">
                                <?php echo htmlspecialchars($statusLabel); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" name="action" value="bulk">Apply</button>
                    <button type="reset">Reset</button>
                </div>

                <div class="wrap">
                    <table class="utable ptable">
                        <thead>
                            <tr>
                                <th>Post</th>
                                <th>Owner</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!$posts): ?>
                                <tr>
                                    <td colspan="5">No posts found.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($posts as $post): ?>
                                    <?php $recordId = (int) $post["id"]; ?>
                                    <tr>
                                        <td>
                                            <input
                                                class="prow"
                                                type="checkbox"
                                                name="selected_posts[]"
                                                value="<?php echo $recordId; ?>"
                                            >
                                            <?php echo htmlspecialchars($post["title"]); ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($post["owner_name"]); ?></td>
                                        <td><?php echo htmlspecialchars($post["category"]); ?></td>
                                        <td>
                                            <select name="post_statuses[<?php echo $recordId; ?>]">
                                                <?php foreach ($postStatuses as $statusValue => $statusLabel): ?>
                                                    <option
                                                        value="<?php echo htmlspecialchars($statusValue); ?>"
                                                        <?php echo $post["status"] === $statusValue ? "selected" : ""; ?>
                                                    >
                                                        <?php echo htmlspecialchars($statusLabel); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </td>
                                        <td>
                                            <button
                                                class="upd"
                                                type="submit"
                                                name="update_post"
                                                value="<?php echo $recordId; ?>"
                                            >
                                                Update
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </form>

            <p>Select posts to apply a bulk action, or choose a status and click Update for an individual post.</p>
        </div>

        <footer class="small-footer">© 2026 PabeKothay. All rights reserved.</footer>
    </body>
</html>
