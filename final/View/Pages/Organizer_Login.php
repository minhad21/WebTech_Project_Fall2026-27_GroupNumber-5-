
<?php
include "../../Controller/Organizer_Login_Controller.php";
?>

<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Eventora - Organizer Login</title>

    <link rel="stylesheet" href="../Design/Organizer.css">
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">

        <div class="logo">EVENTORA.</div>

        <nav>
            <ul>
                <li><a href="Organizer_Login.php">Login</a></li>
                <li><a href="Organizer_Registration.php">Create Account</a></li>
            </ul>
        </nav>

    </header>


    <!-- LOGIN SECTION -->
    <section class="container">

        <h2>Organizer Login</h2>

        <p class="subtitle">Login to your organizer account</p>

        <form method="post" action="">

            <label for="username">Organizer ID</label>

            <input type="text" id="username" name="username"
                value="<?php echo htmlspecialchars($UserName); ?>">

            <span class="error-message">
                <?php echo $UserNameError; ?>
            </span>


            <label for="password">Password</label>

            <input type="password" id="password" name="password">

            <span class="error-message">
                <?php echo $PasswordError; ?>
            </span>


            <!-- REMEMBER ME -->
            <div class="remember-box">

                <input type="checkbox" name="remember" id="remember"
                    <?php if($Remember) echo "checked"; ?>>

                <label for="remember">Remember Me</label>

            </div>


            <button type="submit" id="submit">Login</button>

        </form>


        <p class="success-message">
            <?php echo htmlspecialchars($Message); ?>
        </p>


        <p class="register-link">
            Don't have an account?
            <a href="Organizer_Registration.php">Create Account</a>
        </p>

    </section>


    <!-- FOOTER -->
    <footer>

        <h3>EVENTORA.</h3>

        <p>Plan. Organize. Celebrate.</p>

        <p>&copy; 2026 Eventora. All Rights Reserved.</p>

    </footer>

</body>

</html>
