<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Settings | PabeKothay</title>
        <link rel="stylesheet" href="../Design/style1.css">
        <script src="../Script/Settings.js" defer></script>
    </head>
    <body id="set">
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
            <a class="out" href="AdminLogin.html">Log out</a>
        </div>

        <div class="box set-main">
            <h1>Settings</h1>
            <p>Update your account password</p>

            <div class="p-card">
                <h2 id="settingsTitle">Password Settings</h2>
                <form id="settingsForm" class="set-form" onsubmit="return validateSettingsForm()">
                    <div class="p-field">
                        <label for="currPass">Current Password *</label>
                        <input id="currPass" name="currentPassword" type="password"
                            placeholder="Enter current password">
                        <p id="currPassErr" class="settings-error"></p>
                    </div>

                    <div class="p-field">
                        <label for="newPass">New Password *</label>
                        <input id="newPass" name="newPassword" type="password"
                            placeholder="Enter new password">
                        <p id="newPassErr" class="settings-error"></p>
                    </div>

                    <div class="p-field">
                        <label for="confirmPass">Confirm New Password *</label>
                        <input id="confirmPass" name="confirmPassword" type="password"
                            placeholder="Confirm new password">
                        <p id="confirmPassErr" class="settings-error"></p>
                    </div>

                    <div class="p-req">
                        <div class="p-req-title">Password Requirements:</div>
                        <ul>
                            <li>At least 8 characters long</li>
                            <li>Include at least one uppercase letter (A–Z)</li>
                            <li>Include at least one lowercase letter (a–z)</li>
                            <li>Include at least one number (0–9)</li>
                        </ul>
                    </div>

                    <div class="set-actions">
                        <button class="set-reset" type="reset">Reset</button>
                        <button class="set-submit" type="submit">Update Password</button>
                    </div>
                </form>
            </div>
        </div>

        <footer class="small-footer">© 2026 PabeKothay. All rights reserved.</footer>
    </body>
</html>