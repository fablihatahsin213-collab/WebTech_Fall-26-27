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
                <p>Create your administrator account, then sign in with your work email and password.</p>
            </div>

            <div class="reg-card">
                <h2 id="regTitle">Admin Registration Form</h2>
                <?php if (!empty($Message)): ?>
                    <p class="set-err"><?php echo htmlspecialchars($Message); ?></p>
                <?php endif; ?>
                <form id="regForm" method="post" action="" novalidate>
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                    <div class="reg-fields">
                        <div class="reg-field lft">
                            <label for="name">Full name</label>
                            <input id="name" name="fullName" type="text" maxlength="50" value="<?php echo htmlspecialchars($FullName); ?>">
                            <p id="nameErr" class="set-err"><?php echo htmlspecialchars($FullNameError); ?></p>
                        </div>

                        <div class="reg-field rgt">
                            <label for="email">Official work email</label>
                            <input id="email" name="email" type="email" maxlength="50" required oninput="CheckEmail()" value="<?php echo htmlspecialchars($Email); ?>">
                            <p id="emailErr" class="set-err"><?php echo htmlspecialchars($EmailError); ?></p>
                        </div>

                        <div class="reg-field lft">
                            <label for="phone">Phone number</label>
                            <input id="phone" name="phone" type="tel" maxlength="11" value="<?php echo htmlspecialchars($Phone); ?>">
                            <p id="phoneErr" class="set-err"><?php echo htmlspecialchars($PhoneError); ?></p>
                        </div>

                        <div class="reg-field rgt">
                            <label for="dob">Date of birth</label>
                            <input id="dob" name="dateOfBirth" type="date" min="1900-01-01" max="<?php echo date("Y-m-d"); ?>" value="<?php echo htmlspecialchars($DateOfBirth); ?>">
                            <p id="dobErr" class="set-err"><?php echo htmlspecialchars($DateOfBirthError); ?></p>
                        </div>

                        <fieldset class="reg-field lft gender">
                            <legend>Gender</legend>
                            <label><input type="radio" name="gender" value="male" <?php echo ($Gender ?? "") === "male" ? "checked" : ""; ?>> Male</label>
                            <label><input type="radio" name="gender" value="female" <?php echo ($Gender ?? "") === "female" ? "checked" : ""; ?>> Female</label>
                            <label><input type="radio" name="gender" value="other" <?php echo ($Gender ?? "") === "other" ? "checked" : ""; ?>> Other</label>
                            <p id="genderErr" class="set-err"><?php echo htmlspecialchars($GenderError); ?></p>
                        </fieldset>

                        <div class="reg-field rgt">
                            <label for="dept">Admin department</label>
                            <select id="dept" name="department">
                                <option value="" disabled <?php echo empty($Department) ? "selected" : ""; ?>>Select department</option>
                                <option value="student-accounts" <?php echo ($Department ?? "") === "student-accounts" ? "selected" : ""; ?>>Student Accounts</option>
                                <option value="marketplace" <?php echo ($Department ?? "") === "marketplace" ? "selected" : ""; ?>>Marketplace</option>
                                <option value="support" <?php echo ($Department ?? "") === "support" ? "selected" : ""; ?>>Customer Support</option>
                            </select>
                            <p id="deptErr" class="set-err"><?php echo htmlspecialchars($DepartmentError); ?></p>
                        </div>

                        <div class="reg-field lft">
                            <label for="pass">Create password</label>
                            <input id="pass" name="password" type="password">
                            <p id="passErr" class="set-err"><?php echo htmlspecialchars($PasswordError); ?></p>
                        </div>

                        <div class="reg-field rgt">
                            <label for="confirmPass">Confirm password</label>
                            <input id="confirmPass" name="confirmPassword" type="password">
                            <p id="confirmPassErr" class="set-err"><?php echo htmlspecialchars($ConfirmPasswordError); ?></p>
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
        <script src="../JS/CheckEmail.js"></script>
    </body>
</html>
