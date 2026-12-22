<?php
include "../../Controller/AdminLoginController.php";
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Admin Login | PabeKothay</title>
        <link rel="stylesheet" href="../Design/style1.css">
    </head>
    <body id="log">
        <header class="hdr">
            <img src="pabekothay logo 1.jpeg" id="logo">
            <h2>PabeKothay </h2>
            <p class="tag">Find what you need, share what you have</p>
            <p class="port">Admin Portal</p>
        </header>

        <div class="log-main">
            <div class="log-intro">
                <h1>Admin Login</h1>
                <p>Sign in with your work email to access your administrator account.</p>
            </div>

            <div class="log-card">
                <h2 id="loginTitle">Log in to your account</h2>
                <?php if ($registrationMessage !== "") { ?>
                    <p class="manage-message success"><?php echo htmlspecialchars($registrationMessage); ?></p>
                <?php } ?>
                <?php if ($Message !== "") { ?>
                    <p class="set-err"><?php echo htmlspecialchars($Message); ?></p>
                <?php } ?>
                <form id="loginForm" method="post" action="">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                    <div class="log-field">
                        <label for="email">Official work email</label>
                        <input id="email" name="email" type="email" maxlength="50" required value="<?php echo htmlspecialchars($Email); ?>">
                        <p id="emailErr"><?php echo htmlspecialchars($EmailError); ?></p>
                    </div>

                    <div class="log-field">
                        <label for="pass">Password</label>
                        <input id="pass" name="password" type="password" required>
                        <p id="passErr"><?php echo htmlspecialchars($PasswordError); ?></p>
                    </div>

                    <label class="remember">
                        <input type="checkbox" name="remember" value="1" <?php echo $Remember ? "checked" : ""; ?>>
                        Remember my email
                    </label>

                    <div class="log-actions">
                        <button type="submit">Log in</button>
                        <p>Need an account? <a href="AdminReg.php">Register</a></p>
                    </div>
                </form>
            </div>
        </div>

        <footer class="small-footer">Â© 2026 PabeKothay. All rights reserved.</footer>
    </body>
</html>
