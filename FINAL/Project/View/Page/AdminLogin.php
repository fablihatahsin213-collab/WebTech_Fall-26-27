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
                <?php if ($Message !== ""): ?><p class="set-err"><?php echo htmlspecialchars($Message, ENT_QUOTES, "UTF-8"); ?></p><?php endif; ?>
                <form id="loginForm" method="post" action="">
                    <div class="log-field">
                        <label for="email">Official work email</label>
                        <input id="email" name="email" type="email" value="<?php echo htmlspecialchars($Email ?? "", ENT_QUOTES, "UTF-8"); ?>">
                        <p id="emailErr"><?php echo htmlspecialchars($EmailError ?? "", ENT_QUOTES, "UTF-8"); ?></p>
                    </div>

                    <div class="log-field">
                        <label for="pass">Password</label>
                        <input id="pass" name="password" type="password">
                        <p id="passErr"><?php echo htmlspecialchars($PasswordError ?? "", ENT_QUOTES, "UTF-8"); ?></p>
                    </div>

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
