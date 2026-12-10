
<?php

include_once __DIR__ . "/../../Controller/LoginController.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Eventora - Organizer Login</title>

    <link rel="stylesheet" href="../Design/organizer.css">

</head>

<body>


    <!-- NAVBAR -->

    <header class="navbar">

        <div class="logo">EVENTORA.</div>

        <nav>

            <ul>

                <li><a href="Login.php">Login</a></li>

                <li><a href="Registration.php">Create Account</a></li>

            </ul>

        </nav>

    </header>


    <!-- LOGIN SECTION -->

    <section id="login" class="page container active">

        <h2>Organizer Login</h2>

        <p class="subtitle">Login to your organizer account</p>


        <form id="loginForm" method="POST" action="">


            <!-- USERNAME -->

            <label for="loginID">Organizer ID</label>

            <input
                type="text"
                id="loginID"
                name="username"
                placeholder="Enter organizer ID"
                value="<?php echo htmlspecialchars($UserName); ?>"
            >

            <span class="error-message">

                <?php echo htmlspecialchars($UserNameError); ?>

            </span>


            <!-- PASSWORD -->

            <label for="loginPassword">Password</label>

            <input
                type="password"
                id="loginPassword"
                name="password"
                placeholder="Enter password"
            >

            <span class="error-message">

                <?php echo htmlspecialchars($PasswordError); ?>

            </span>


            <!-- REMEMBER ME -->

            <div class="remember-me">

                <label for="remember">

                    <input
                        type="checkbox"
                        id="remember"
                        name="remember"
                        value="1"
                        <?php if ($Remember) echo "checked"; ?>
                    >

                    Remember Me

                </label>

            </div>


            <!-- LOGIN BUTTON -->

            <button type="submit">Login</button>


        </form>


        <!-- SUCCESS MESSAGE -->

        <p>

            <?php echo htmlspecialchars($Message); ?>

        </p>


        <!-- REGISTRATION LINK -->

        <p class="register-link">

            Don't have an account?

            <a href="Registration.php">Create Account</a>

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
