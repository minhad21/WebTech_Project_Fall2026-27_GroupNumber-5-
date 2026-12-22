<?php
include "../../Controller/Admin_LoginController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Eventora Admin Login</title>
        <link rel="stylesheet" href="../Design/Admin.css">
    </head>

    <body>
        <h1>Eventora</h1>
        <h2>Admin Login</h2>

        <form method="post" action="" novalidate onsubmit="return validateLogin();" onreset="clearLoginErrors();">

            <fieldset>
                <legend>Login</legend>

                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Enter username"
                       value="<?php echo htmlspecialchars($UserName); ?>">
                <span class="error" id="LoginUserNameError"><?php echo htmlspecialchars($UserNameError); ?></span>

                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter password">
                <span class="error" id="LoginPasswordError"><?php echo htmlspecialchars($PasswordError); ?></span>

                <p class="remember">
                    <input type="checkbox" name="remember" id="remember" <?php if($Remember) echo "checked"; ?>>
                    <label for="remember">Remember Me</label>
                </p>

                <input type="submit" id="submit" value="Login">
                <input type="reset" value="Reset">

                <p id="LoginResult"><?php echo htmlspecialchars($Message); ?></p>
                <p>Don't have an account? <a href="Admin_Registration.php">Register here</a></p>
                <p><a href="index.php">Back to Home</a></p>
            </fieldset>

        </form>

        <script src="../JavaScript/admin_login.js"></script>
    </body>
</html>
