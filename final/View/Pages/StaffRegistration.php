<?php
include "../../Controller/Staff_Registration_Controller.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="../JavaScript/staff_registration.js"></script>
        <title>Staff Registration</title>
        <link rel="stylesheet" href="../Design/Staff_Registration.css">
    </head>
    <body>
        <div class="container">
            <div class="header">
            <h1>Eventora</h1>
            <h2>Staff Registration Form</h2>
        </div>

        <form method="post" action="">

            <fieldset>
                <legend>Staff's Personal Information</legend>
                <table>
                    <tr>
                        <td>
                            <label for="Name">Full Name:</label>
                        </td>
                        <td>
                            <input type="text" name="Name" id="Name" value="<?php echo htmlspecialchars($_POST['Name'] ?? ''); ?>" placeholder="Enter Your Name">
                            <span class="error">
                                <?php echo $NameError; ?>
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="Age">Age:</label>
                        </td>
                        <td>
                            <input type="number" name="Age" id="Age" value="<?php echo htmlspecialchars($_POST['Age'] ?? ''); ?>" placeholder="Enter Your Age">
                            <span class="error">
                                <?php echo $AgeError; ?>
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="Email">Email:</label>
                        </td>
                        <td>
                            <input type="text" name="Email" id="Email" value="<?php echo htmlspecialchars($_POST['Email'] ?? ''); ?>" placeholder="Enter Your Email">
                            <span class="error">
                                <?php echo $EmailError; ?>
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label>Gender:</label>
                        </td>
                        <td>
                            <input type="radio" name="gender" id="Male" value="Male">
                            <label for="Male">Male</label>

                            <input type="radio" name="gender" id="Female" value="Female">
                            <label for="Female">Female</label>

                            <span class="error">
                                <?php echo $GenderError; ?>
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="Phone">Phone Number:</label>
                        </td>
                        <td>
                            <input type="tel" name="Phone" id="Phone" value="<?php echo htmlspecialchars($_POST['Phone'] ?? ''); ?>" placeholder="Enter Your Phone Number">
                            <span class="error">
                                <?php echo $PhoneError; ?>
                            </span>
                        </td>
                        <td>
                            <label for="Country">Country:</label>
                        </td>
                        <td>
                            <select name="Country" id="Country">
                                <option value="">Select Country</option>
                                <option value="Bangladesh">Bangladesh</option>
                                <option value="USA">USA</option>
                                <option value="UK">UK</option>
                                <option value="Australia">Australia</option>
                                <option value="Japan">Japan</option>
                            </select>
                            <span class="error">
                                <?php echo $CountryError; ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <label for="username">Username:</label>
                        </td>
                        <td>
                            <input type="text" name="username" id="username" placeholder="Enter Username">
                            <span class="error">
                                <?php echo $UserNameError; ?>
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="password">Password:</label>
                        </td>
                        <td>
                            <input type="password" name="password" id="password" placeholder="Enter Password">
                            <span class="error">
                                <?php echo $PasswordError; ?>
                            </span>
                        </td>
                        <td>
                            <label for="confirmPassword">Confirm Password:</label>
                        </td>
                        <td>
                            <input type="password" name="confirmPassword" id="confirmPassword" placeholder="Confirm Password">
                            <span class="error">
                                <?php echo $ConfirmPasswordError; ?>
                            </span>
                        </td>
                    </tr>
                </table>
            </fieldset>
            <div class="form-buttons">

                 <div class="left-buttons">
                      <input type="submit" id="submit" value="Register">
                      <input type="reset" id="reset" value="Reset">
                 </div>

                 <a href="index.php" class="home-btn">Home</a>

            </div>
        </form>
        <p class="login-link">
            Already have an account? <a href="StaffLogin.php">Login Here</a>
        </p>
    </body>
</html>