<?php
include "../../Controller/Admin_RegistrationController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Eventora Admin Registration</title>
        <link rel="stylesheet" href="../Design/Admin.css">
    </head>

    <body>
        <h1>Eventora</h1>
        <h2>Admin Registration</h2>

        <form method="post" action="" novalidate onsubmit="return validateRegistration();" onreset="clearRegisterErrors();">

            <fieldset>
                <legend>Admin Information</legend>

                <label for="Name">Full Name</label>
                <input type="text" id="Name" name="Name" placeholder="Enter full name"
                       value="<?php echo htmlspecialchars($Name); ?>">
                <span class="error" id="NameError"><?php echo htmlspecialchars($NameError); ?></span>

                <label for="Email">Email</label>
                <input type="email" id="Email" name="Email" placeholder="Enter email"
                       value="<?php echo htmlspecialchars($Email); ?>">
                <span class="error" id="EmailError"><?php echo htmlspecialchars($EmailError); ?></span>

                <label for="Phone">Phone</label>
                <input type="tel" id="Phone" name="Phone" placeholder="e.g. 01712345678"
                       value="<?php echo htmlspecialchars($Phone); ?>">
                <span class="error" id="PhoneError"><?php echo htmlspecialchars($PhoneError); ?></span>
            </fieldset>

            <fieldset>
                <legend>Account</legend>

                <label for="Username">Username</label>
                <input type="text" id="Username" name="username" placeholder="4 - 15 characters (letters, numbers, _)"
                       value="<?php echo htmlspecialchars($UserName); ?>">
                <span class="error" id="UserNameError"><?php echo htmlspecialchars($UserNameError); ?></span>

                <label for="Password">Password</label>
                <input type="password" id="Password" name="password" placeholder="Enter password">
                <span class="hint">At least 8 characters with an uppercase letter, a lowercase letter, a number and a special character</span>
                <span class="error" id="PasswordError"><?php echo htmlspecialchars($PasswordError); ?></span>

                <label for="ConfirmPassword">Confirm Password</label>
                <input type="password" id="ConfirmPassword" name="confirmpassword" placeholder="Re-enter password">
                <span class="error" id="ConfirmPasswordError"><?php echo htmlspecialchars($ConfirmPasswordError); ?></span>
            </fieldset>

            <input type="submit" id="submit" value="Register">
            <input type="reset" value="Reset">

            <p id="RegisterResult"><?php echo htmlspecialchars($Message); ?></p>
            <p>Already have an account? <a href="Admin_Login.php">Login here</a></p>
            <p><a href="index.php">Back to Home</a></p>

        </form>

        <script src="../JavaScript/admin_registration.js"></script>
    </body>
</html>
