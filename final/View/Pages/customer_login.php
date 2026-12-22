
<?php

require_once __DIR__ . "/../../Controller/Customer_Login_Controller.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Eventora</title>

    <link rel="stylesheet" href="../Design/customer_login.css">

    <script src="../JavaScript/customer_login.js" defer></script>

</head>

<body>


    <!-- HEADER -->

    <header>

        <div class="logo">
            <h2>Eventora</h2>
        </div>

        <nav class="nav-links">

            <a href="index.php">Home</a>

        </nav>

    </header>


    <!-- LOGIN SECTION -->

    <section class="login-section">

        <div class="login-container">

            <h1>Welcome Back!</h1>

            <p class="subtitle">
                Login to your Eventora account
            </p>


            <!-- LOGIN FORM -->

            <form
                id="loginForm"
                method="POST"
                action=""
                onsubmit="return customerLoginUser()"
            >


                <!-- USERNAME OR EMAIL -->

                <div class="form-group">

                    <label for="username">
                        Username or Email
                    </label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Enter your username or email"
                        value="<?php echo htmlspecialchars($UserName, ENT_QUOTES, 'UTF-8'); ?>"
                    >

                    <p class="error" id="usernameError">

                        <?php echo htmlspecialchars($UserNameError, ENT_QUOTES, 'UTF-8'); ?>

                    </p>

                </div>


                <!-- PASSWORD -->

                <div class="form-group">

                    <label for="password">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                    >

                    <p class="error" id="passwordError">

                        <?php echo htmlspecialchars($PasswordError, ENT_QUOTES, 'UTF-8'); ?>

                    </p>

                </div>


                <!-- LOGIN ERROR -->

                <p class="error" id="loginError">

                    <?php echo htmlspecialchars($Message, ENT_QUOTES, 'UTF-8'); ?>

                </p>


                <!-- LOGIN BUTTON -->

                <button
                    type="submit"
                    class="login-btn"
                >

                    Login

                </button>


                <!-- RESET BUTTON -->

                <button
                    type="reset"
                    class="login-btn"
                    onclick="resetForm()"
                >

                    Reset

                </button>


                <!-- REGISTRATION LINK -->

                <p class="register-link">

                    Don't have an account?

                    <a href="customer_registration.php">
                        Register Now
                    </a>

                </p>


            </form>


            <!-- BACK TO HOME -->

            <a href="index.php" class="back-home">
                Back to Home
            </a>


        </div>

    </section>


    <!-- FOOTER -->

    <footer>

        <p>
            © 2026 Eventora. All Rights Reserved.
        </p>

    </footer>


</body>

</html>
