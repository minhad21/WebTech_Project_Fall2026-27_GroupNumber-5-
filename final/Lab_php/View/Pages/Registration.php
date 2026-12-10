
<?php

include_once __DIR__ . "/../../Controller/RegistrationController.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Eventora - Organizer Registration</title>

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


    <!-- REGISTRATION SECTION -->

    <section id="registration" class="page container active">

        <h2>Organizer Registration</h2>

        <p class="subtitle">Create your organizer account</p>


        <form id="registrationForm" method="POST" action="">


            <!-- ORGANIZATION NAME -->

            <label for="organizationName">Organization Name</label>

            <input
                type="text"
                id="organizationName"
                name="organizationName"
                placeholder="Enter organization name"
                value="<?php echo htmlspecialchars($OrganizationName); ?>"
            >

            <span class="error-message">

                <?php echo htmlspecialchars($OrganizationNameError); ?>

            </span>


            <!-- OWNER NAME -->

            <label for="ownerName">Owner Name</label>

            <input
                type="text"
                id="ownerName"
                name="ownerName"
                placeholder="Enter owner name"
                value="<?php echo htmlspecialchars($OwnerName); ?>"
            >

            <span class="error-message">

                <?php echo htmlspecialchars($OwnerNameError); ?>

            </span>


            <!-- EMAIL -->

            <label for="email">Email</label>

            <input
                type="email"
                id="email"
                name="email"
                placeholder="Enter email"
                value="<?php echo htmlspecialchars($Email); ?>"
            >

            <span class="error-message">

                <?php echo htmlspecialchars($EmailError); ?>

            </span>


            <!-- PHONE -->

            <label for="phone">Phone Number</label>

            <input
                type="text"
                id="phone"
                name="phone"
                placeholder="Enter phone number"
                value="<?php echo htmlspecialchars($Phone); ?>"
            >

            <span class="error-message">

                <?php echo htmlspecialchars($PhoneError); ?>

            </span>


            <!-- ORGANIZER ID -->

            <label for="organizerID">Organizer ID</label>

            <input
                type="text"
                id="organizerID"
                name="organizerID"
                placeholder="Create organizer ID"
                value="<?php echo htmlspecialchars($OrganizerID); ?>"
            >

            <span class="error-message">

                <?php echo htmlspecialchars($OrganizerIDError); ?>

            </span>


            <!-- PASSWORD -->

            <label for="password">Password</label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Create password"
            >

            <span class="error-message">

                <?php echo htmlspecialchars($PasswordError); ?>

            </span>


            <!-- CONFIRM PASSWORD -->

            <label for="confirmPassword">Confirm Password</label>

            <input
                type="password"
                id="confirmPassword"
                name="confirmPassword"
                placeholder="Confirm password"
            >

            <span class="error-message">

                <?php echo htmlspecialchars($ConfirmPasswordError); ?>

            </span>


            <!-- SUBMIT BUTTON -->

            <button type="submit">Create Account</button>


        </form>


        <!-- SUCCESS MESSAGE -->

        <p>

            <?php echo htmlspecialchars($Message); ?>

        </p>


        <!-- LOGIN LINK -->

        <p class="register-link">

            Already have an account?

            <a href="Login.php">Login</a>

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
