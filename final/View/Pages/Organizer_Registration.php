
<?php
include "../../Controller/Organizer_Registration_Controllar.php";
?>

<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Eventora - Organizer Registration</title>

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


    <!-- REGISTRATION SECTION -->

    <section class="container">

        <h2>Organizer Registration</h2>

        <p class="subtitle">Create your organizer account</p>

        <form method="post" action="">

            <label for="organizationName">Organization Name</label>

            <input type="text" id="organizationName" name="organizationName"
                value="<?php echo htmlspecialchars($OrganizationName); ?>">

            <span class="error-message">
                <?php echo htmlspecialchars($OrganizationNameError); ?>
            </span>


            <label for="ownerName">Owner Name</label>

            <input type="text" id="ownerName" name="ownerName"
                value="<?php echo htmlspecialchars($OwnerName); ?>">

            <span class="error-message">
                <?php echo htmlspecialchars($OwnerNameError); ?>
            </span>


            <label for="email">Email</label>

            <input type="email" id="email" name="email"
                value="<?php echo htmlspecialchars($Email); ?>">

            <span class="error-message">
                <?php echo htmlspecialchars($EmailError); ?>
            </span>


            <label for="phone">Phone Number</label>

            <input type="text" id="phone" name="phone"
                value="<?php echo htmlspecialchars($Phone); ?>">

            <span class="error-message">
                <?php echo htmlspecialchars($PhoneError); ?>
            </span>


            <label for="organizerID">Organizer ID</label>

            <input type="text"
                id="organizerID"
                name="organizerID"
                value="<?php echo htmlspecialchars($OrganizerID); ?>"
                oninput="checkOrganizer()">

            <span id="organizerResponse" class="error-message">
                <?php echo htmlspecialchars($OrganizerIDError); ?>
            </span>


            <label for="password">Password</label>

            <input type="password" id="password" name="password">

            <span class="error-message">
                <?php echo htmlspecialchars($PasswordError); ?>
            </span>


            <label for="confirmPassword">Confirm Password</label>

            <input type="password" id="confirmPassword" name="confirmPassword">

            <span class="error-message">
                <?php echo htmlspecialchars($ConfirmPasswordError); ?>
            </span>


            <button type="submit" id="submit">Register</button>

        </form>


        <p class="success-message">
            <?php echo htmlspecialchars($Message); ?>
        </p>


        <p class="register-link">
            Already have an account?
            <a href="Organizer_Login.php">Login</a>
        </p>

    </section>


    <!-- FOOTER -->

    <footer>

        <h3>EVENTORA.</h3>

        <p>Plan. Organize. Celebrate.</p>

        <p>&copy; 2026 Eventora. All Rights Reserved.</p>

    </footer>


    <!-- AJAX JAVASCRIPT -->

    <script src="../JS/checkOrganizer.js"></script>

</body>

</html>
