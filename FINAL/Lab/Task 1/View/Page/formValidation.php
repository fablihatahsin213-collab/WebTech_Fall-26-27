<?php
include "../../Controller/formValidationController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <title>PHP Form Validation</title>
        <link rel="stylesheet" href="../Design/Design.css">
    </head>
    <body>
        <h1>PHP Form Validation Example</h1>

        <form method="post" action="">

            <label for="Name">Name:</label>
            <input type="text" id="Name" name="Name" value="<?php echo $Name ?>">
            <span class="error"><?php echo $NameError ?></span>

            <label for="Email">Email:</label>
            <input type="email" id="Email" name="Email" value="<?php echo $Email ?>">
            <span class="error"><?php echo $EmailError ?></span>

            <label for="website">Website:</label>
            <input type="text" id="website" name="website" value="<?php echo $Website ?>">
            <span class="error"><?php echo $WebsiteError ?></span>

            <label for="Comment">Comment:</label>
            <input type="text" id="Comment" name="Comment" value="<?php echo $Comment ?>">

            <label for="Gender">Gender:</label>
           <input type="radio" id="Male" name="Gender" value="Male" <?php if ($Gender == "Male") echo "checked"; ?>> Male
            <input type="radio" id="Female" name="Gender" value="Female" <?php if ($Gender == "Female") echo "checked"; ?>> Female
            <input type="radio" id="Other" name="Gender" value="Other" <?php if ($Gender == "Other") echo "checked"; ?>> Other
            <span class="error"><?php echo $GenderError ?></span>

            <input type="submit" id="submit" value="Submit">

        </form>
    </body>
</html>

