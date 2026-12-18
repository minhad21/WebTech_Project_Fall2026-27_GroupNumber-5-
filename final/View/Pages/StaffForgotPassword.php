<?php
require_once __DIR__ . "/../../Controller/Staff_ForgotPassword_Controller.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Eventora</title>
    <link rel="stylesheet" href="../Design/Staff_Login.css">
</head>

<body>
    <header>
        <div class="logo">
            <h2>Eventora</h2>
        </div>
    </header>

    <div class="login-container">
        <h1>Forgot Password</h1>

        <?php if($Done) { ?>

            <p class="message success"><?php echo htmlspecialchars($Message); ?></p>
            <a href="StaffLogin.php" class="login-btn" style="display:block;text-align:center;text-decoration:none;">Go to Login</a>

        <?php } else if($Step == 1) { ?>

            <p class="subtitle">Enter your username or email and the phone number you registered with.</p>

            <form method="post" action="">
                <div class="form-row">
                    <label for="username">Username or Email:</label>
                    <div class="input-field">
                        <input type="text" id="username" name="username" placeholder="Enter username or email" value="<?php echo htmlspecialchars($UserName); ?>">
                        <span class="error"><?php echo $UserNameError; ?></span>
                    </div>
                </div>

                <div class="form-row">
                    <label for="phone">Phone Number:</label>
                    <div class="input-field">
                        <input type="text" id="phone" name="phone" placeholder="e.g. 01712345678" value="<?php echo htmlspecialchars($Phone); ?>">
                        <span class="error"><?php echo $PhoneError; ?></span>
                    </div>
                </div>

                <input type="submit" name="verify" class="login-btn" value="Verify">

                <p class="message"><?php echo htmlspecialchars($Message); ?></p>
            </form>

        <?php } else { ?>

            <p class="subtitle">Identity verified. Choose a new password.</p>

            <form method="post" action="">
                <div class="form-row">
                    <label for="password">New Password:</label>
                    <div class="input-field">
                        <input type="password" id="password" name="password" placeholder="Enter new password">
                        <span class="error"><?php echo $PasswordError; ?></span>
                    </div>
                </div>

                <div class="form-row">
                    <label for="confirmPassword">Confirm Password:</label>
                    <div class="input-field">
                        <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Confirm new password">
                        <span class="error"><?php echo $ConfirmPasswordError; ?></span>
                    </div>
                </div>

                <input type="submit" name="reset" class="login-btn" value="Change Password">

                <p class="message"><?php echo htmlspecialchars($Message); ?></p>
                <p class="register-link"><a href="StaffForgotPassword.php?cancel=1">Start over</a></p>
            </form>

        <?php } ?>

        <a href="StaffLogin.php" class="back-home">Back to Login</a>
    </div>
</body>
</html>
