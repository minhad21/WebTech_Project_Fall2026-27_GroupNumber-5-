<?php
require_once __DIR__ ."/../../Controller/Staff_Login_Controller.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Eventora</title>
    <link rel="stylesheet" href="../Design/Staff_Login.css">
    <script src="../JavaScript/staff_login.js" defer></script>
</head>

<body>
    <header>
        <div class="logo">
            <h2>Eventora</h2>
        </div>

    </header>

    <div class="login-container">
        <h1>Welcome!</h1>
        <p class="subtitle">Staff Account Login</p>

        <form method="post" action="">
            <div class="form-row">
                 <label for="username"> Username or Email:</label>

                 <div class="input-field">
                     <input type="text" id="username" name="username"  placeholder="Enter username or email" value="<?php echo $UserName; ?>">
                     <span class="error"> <?php echo $UserNameError; ?></span>
                 </div>
            </div>

    <div class="form-row">
        <label for="password">Password:</label>

        <div class="input-field">
            <input type="password" id="password" name="password" placeholder="Enter password" value="<?php echo $Password; ?>">
        <span class="error"><?php echo $PasswordError; ?></span>
         </div>
    </div>

             <div class="remember-row">
                <input type="checkbox" name="remember" id="remember"
                <?php if($Remember) echo "checked"; ?>>

                <label for="remember">Remember Me</label>
            </div>

            <input type="submit" id="submit" name="submit" class="login-btn" value="Login">

            <p class="forgot-link"><a href="StaffForgotPassword.php">Forgot password?</a></p>

            <p class="message"><?php echo $Message; ?></p>
            <p class="register-link">Don't have an account?
                <a href="StaffRegistration.php">Create one</a>
            </p>
        </form>

        <a href="Main_Dashboard.php" class="back-home">Back to Home</a>
    </div>
</body>
</html>
