<?php
include "../../Controller/AdminRegController.php";
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Admin Registration | PabeKothay</title>
        <link rel="stylesheet" href="../Design/style1.css">
    </head>
    <body id="reg">
        <header class="hdr">
            <img src="pabekothay logo 1.jpeg" id="logo">
            <h2>PabeKothay </h2>
            <p class="tag">Find what you need, share what you have</p>
            <p class="port">Admin Portal</p>
        </header>

        <div class="reg-main">
            <div class="reg-intro">
                <h1>Administrator Registration</h1>
                <p>Create your administrator account. Admin approval is required before you can sign in.</p>
            </div>

            <div class="reg-card">
                <h2 id="regTitle">Admin Registration Form</h2>
                <?php if (!empty($Message)): ?>
                    <p class="set-err"><?php echo htmlspecialchars($Message, ENT_QUOTES, "UTF-8"); ?></p>
                <?php endif; ?>
                <form id="regForm" method="post" action="">
                    <div class="reg-fields">
                        <div class="reg-field lft">
                            <label for="name">Full name</label>
                            <input id="name" name="fullName" type="text" value="<?php echo htmlspecialchars($FullName ?? "", ENT_QUOTES, "UTF-8"); ?>">
                            <p id="nameErr" class="set-err"><?php echo htmlspecialchars($FullNameError ?? "", ENT_QUOTES, "UTF-8"); ?></p>
                        </div>

                        <div class="reg-field rgt">
                            <label for="email">Official work email</label>
                            <input id="email" name="email" type="email" value="<?php echo htmlspecialchars($Email ?? "", ENT_QUOTES, "UTF-8"); ?>">
                            <p id="emailErr" class="set-err"><?php echo htmlspecialchars($EmailError ?? "", ENT_QUOTES, "UTF-8"); ?></p>
                        </div>

                        <div class="reg-field lft">
                            <label for="phone">Phone number</label>
                            <input id="phone" name="phone" type="tel" value="<?php echo htmlspecialchars($Phone ?? "", ENT_QUOTES, "UTF-8"); ?>">
                            <p id="phoneErr" class="set-err"><?php echo htmlspecialchars($PhoneError ?? "", ENT_QUOTES, "UTF-8"); ?></p>
                        </div>

                        <div class="reg-field rgt">
                            <label for="dob">Date of birth</label>
                            <input id="dob" name="dateOfBirth" type="date" min="1900-01-01" max="2026-12-15" value="<?php echo htmlspecialchars($DateOfBirth ?? "", ENT_QUOTES, "UTF-8"); ?>">
                            <p id="dobErr" class="set-err"><?php echo htmlspecialchars($DateOfBirthError ?? "", ENT_QUOTES, "UTF-8"); ?></p>
                        </div>

                        <fieldset class="reg-field lft gender">
                            <legend>Gender</legend>
                            <label><input type="radio" name="gender" value="male" <?php echo ($Gender ?? "") === "male" ? "checked" : ""; ?>> Male</label>
                            <label><input type="radio" name="gender" value="female" <?php echo ($Gender ?? "") === "female" ? "checked" : ""; ?>> Female</label>
                            <label><input type="radio" name="gender" value="other" <?php echo ($Gender ?? "") === "other" ? "checked" : ""; ?>> Other</label>
                            <p id="genderErr" class="set-err"><?php echo htmlspecialchars($GenderError ?? "", ENT_QUOTES, "UTF-8"); ?></p>
                        </fieldset>

                        <div class="reg-field rgt">
                            <label for="dept">Admin department</label>
                            <select id="dept" name="department">
                                <option value="" disabled <?php echo empty($Department) ? "selected" : ""; ?>>Select department</option>
                                <option value="student-accounts" <?php echo ($Department ?? "") === "student-accounts" ? "selected" : ""; ?>>Student Accounts</option>
                                <option value="marketplace" <?php echo ($Department ?? "") === "marketplace" ? "selected" : ""; ?>>Marketplace</option>
                                <option value="support" <?php echo ($Department ?? "") === "support" ? "selected" : ""; ?>>Customer Support</option>
                            </select>
                            <p id="deptErr" class="set-err"><?php echo htmlspecialchars($DepartmentError ?? "", ENT_QUOTES, "UTF-8"); ?></p>
                        </div>

                        <div class="reg-field lft">
                            <label for="pass">Create password</label>
                            <input id="pass" name="password" type="password" >
                            <p id="passErr" class="set-err"><?php echo htmlspecialchars($PasswordError ?? "", ENT_QUOTES, "UTF-8"); ?></p>
                        </div>

                        <div class="reg-field rgt">
                            <label for="confirmPass">Confirm password</label>
                            <input id="confirmPass" name="confirmPassword" type="password" >
                            <p id="confirmPassErr" class="set-err"><?php echo htmlspecialchars($ConfirmPasswordError ?? "", ENT_QUOTES, "UTF-8"); ?></p>
                        </div>
                    </div>

                    <div class="act">
                        <button type="submit">Create Account</button>
                        <p>Already have an account? <a href="AdminLogin.php">Log in</a></p>
                    </div>
                </form>
            </div>
        </div>

        <footer class="small-footer">Â© 2026 PabeKothay. All rights reserved.</footer>
    </body>
</html>
