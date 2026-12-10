
<?php
require_once __DIR__ . "/../../Controller/Customer_Registration_Controller.php";
?>

<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../Design/customer_registration.css">
    <script src="../JavaScript/customer_registration.js" defer></script>

    <title>Eventora - Customer Registration Form</title>
</head>

<body>

    <div class="container">

        <div class="header">
            <h1>Eventora</h1>
            <h2>Customer Registration Form</h2>
        </div>

        <form id="customerregistrationForm" method="POST" action="" onsubmit="return collect_data()">

            <fieldset>
                <legend>Customer's Personal Information</legend>

                <table>
                    <tr>
                        <td>
                            <label for="Name">Name:</label>
                        </td>
                        <td>
                            <input type="text" name="Name" id="Name" placeholder="Enter Your Name"
                            value="<?php echo htmlspecialchars($Name); ?>">
                            <p id="NameError"><?php echo $NameError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="Age">Age:</label>
                        </td>
                        <td>
                            <input type="number" name="Age" id="Age" placeholder="Enter Your Age"
                            value="<?php echo htmlspecialchars($Age); ?>">
                            <p id="AgeError"><?php echo $AgeError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="Email">Email:</label>
                        </td>
                        <td>
                            <input type="text" name="Email" id="Email" placeholder="Enter Your Email"
                            value="<?php echo htmlspecialchars($Email); ?>">
                            <p id="EmailError"><?php echo $EmailError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label>Gender:</label>
                        </td>
                        <td>
                            <input type="radio" name="gender" id="Male" value="Male"
                            <?php if($Gender == "Male") echo "checked"; ?>>
                            <label for="Male">Male</label>

                            <input type="radio" name="gender" id="Female" value="Female"
                            <?php if($Gender == "Female") echo "checked"; ?>>
                            <label for="Female">Female</label>

                            <p id="GenderError"><?php echo $GenderError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="DOB">Date of Birth:</label>
                        </td>
                        <td>
                            <input type="date" name="DOB" id="DOB"
                            value="<?php echo htmlspecialchars($DOB); ?>">
                            <p id="DOBError"><?php echo $DOBError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="Phone">Phone Number:</label>
                        </td>
                        <td>
                            <input type="tel" name="Phone" id="Phone" placeholder="Enter Your Phone Number"
                            value="<?php echo htmlspecialchars($Phone); ?>">
                            <p id="PhoneError"><?php echo $PhoneError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="Address">Address:</label>
                        </td>
                        <td>
                            <textarea name="Address" id="Address" style="resize: none;"><?php echo htmlspecialchars($Address); ?></textarea>
                            <p id="AddressError"><?php echo $AddressError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="Country">Country:</label>
                        </td>
                        <td>
                            <select name="Country" id="Country">
                                <option value="">Select Country</option>

                                <option value="Bangladesh" <?php if($Country == "Bangladesh") echo "selected"; ?>>Bangladesh</option>

                                <option value="USA" <?php if($Country == "USA") echo "selected"; ?>>USA</option>

                                <option value="UK" <?php if($Country == "UK") echo "selected"; ?>>UK</option>

                                <option value="Australia" <?php if($Country == "Australia") echo "selected"; ?>>Australia</option>

                                <option value="Japan" <?php if($Country == "Japan") echo "selected"; ?>>Japan</option>
                            </select>

                            <p id="CountryError"><?php echo $CountryError; ?></p>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <br>

            <fieldset>
                <legend>Account Information</legend>

                <table>
                    <tr>
                        <td>
                            <label for="username">Username:</label>
                        </td>
                        <td>
                            <input type="text" name="username" id="username" placeholder="Enter Username"
                            value="<?php echo htmlspecialchars($UserName); ?>">
                            <p id="UsernameError"><?php echo $UserNameError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="password">Password:</label>
                        </td>
                        <td>
                            <input type="password" name="password" id="password" placeholder="Enter Password">
                            <p id="PasswordError"><?php echo $PasswordError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="confirmPassword">Confirm Password:</label>
                        </td>
                        <td>
                            <input type="password" name="confirmPassword" id="confirmPassword" placeholder="Confirm Password">
                            <p id="ConfirmPasswordError"><?php echo $ConfirmPasswordError; ?></p>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <br>

            <input type="submit" id="submit" value="Register">
            <input type="reset" id="reset" value="Reset" onclick="resetForm()">

        </form>

        <p class="login-link">
            Already have an account?
            <a href="Customer_login.php">Login Here</a>
        </p>

    </div>

    <div class="footer">
        <h5>Eventora - Event Management System</h5>
    </div>

</body>
</html>
