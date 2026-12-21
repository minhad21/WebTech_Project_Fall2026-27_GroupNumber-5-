
<?php

require_once __DIR__ . "/../Model/db.php";


// =====================================
// CUSTOMER REGISTRATION VALIDATION
// =====================================

function validateName($Name)
{
    if ($Name === "") {
        return "Name Required";
    }

    if (!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $Name)) {
        return "Enter a valid name (3-50 characters)";
    }

    return "";
}


function validateAge($Age)
{
    if ($Age === "") {
        return "Age Required";
    }

    if (!ctype_digit($Age) || (int)$Age < 18 || (int)$Age > 100) {
        return "Enter a valid age between 18 and 100";
    }

    return "";
}


function validateEmail($Email)
{
    if ($Email === "") {
        return "Email Is Required";
    }

    if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
        return "Enter a Valid Email Address";
    }

    return "";
}


function validateGender($Gender)
{
    if ($Gender === "") {
        return "Gender Is Required";
    }

    if (!in_array($Gender, ["Male", "Female"], true)) {
        return "Invalid Gender";
    }

    return "";
}


function validateDOB($DOB)
{
    if ($DOB === "") {
        return "Date of Birth Required";
    }

    $date = DateTime::createFromFormat("!Y-m-d", $DOB);

    if (
        !$date ||
        $date->format("Y-m-d") !== $DOB ||
        $date >= new DateTime("today")
    ) {
        return "Enter a valid Date of Birth";
    }

    return "";
}


function validatePhone($Phone)
{
    if ($Phone === "") {
        return "Phone Number Required";
    }

    if (!preg_match("/^(?:\+88|88)?01[3-9]\d{8}$/", $Phone)) {
        return "Enter a valid Bangladeshi phone number";
    }

    return "";
}


function validateAddress($Address)
{
    if ($Address === "") {
        return "Address Required";
    }

    if (strlen($Address) > 255) {
        return "Address is too long";
    }

    return "";
}


function validateCountry($Country)
{
    $validCountries = [
        "Bangladesh",
        "USA",
        "UK",
        "Australia",
        "Japan"
    ];

    if (!in_array($Country, $validCountries, true)) {
        return "Please select a valid country";
    }

    return "";
}


function validateUserName($UserName)
{
    if ($UserName === "") {
        return "Username Is Required";
    }

    if (!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $UserName)) {
        return "Username must be 4-20 characters";
    }

    return "";
}


function validatePassword($Password)
{
    if ($Password === "") {
        return "Password Is Required";
    }

    if (strlen($Password) < 8) {
        return "Password Must be at least 8 characters";
    }

    if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $Password)) {
        return "Password must contain uppercase, lowercase, number and special character";
    }

    return "";
}


function validateConfirmPassword($Password, $ConfirmPassword)
{
    if ($ConfirmPassword === "") {
        return "Confirm Password Is Required";
    }

    if ($Password !== $ConfirmPassword) {
        return "Passwords do not match";
    }

    return "";
}


// =====================================
// INITIALIZE VARIABLES
// =====================================

$Name = "";
$Age = "";
$Email = "";
$Gender = "";
$DOB = "";
$Phone = "";
$Address = "";
$Country = "";
$UserName = "";

$Password = "";
$ConfirmPassword = "";

$NameError = "";
$AgeError = "";
$EmailError = "";
$GenderError = "";
$DOBError = "";
$PhoneError = "";
$AddressError = "";
$CountryError = "";
$UserNameError = "";
$PasswordError = "";
$ConfirmPasswordError = "";

$RegistrationError = "";


// =====================================
// CUSTOMER REGISTRATION PROCESS
// =====================================

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {

    // Collect form data

    $Name = trim($_POST["Name"] ?? "");
    $Age = trim($_POST["Age"] ?? "");
    $Email = trim($_POST["Email"] ?? "");
    $Gender = trim($_POST["gender"] ?? "");
    $DOB = trim($_POST["DOB"] ?? "");
    $Phone = trim($_POST["Phone"] ?? "");
    $Address = trim($_POST["Address"] ?? "");
    $Country = trim($_POST["Country"] ?? "");
    $UserName = trim($_POST["username"] ?? "");

    $Password = $_POST["password"] ?? "";
    $ConfirmPassword = $_POST["confirmPassword"] ?? "";


    // =====================================
    // SERVER-SIDE VALIDATION
    // =====================================

    $NameError = validateName($Name);

    $AgeError = validateAge($Age);

    $EmailError = validateEmail($Email);

    $GenderError = validateGender($Gender);

    $DOBError = validateDOB($DOB);

    $PhoneError = validatePhone($Phone);

    $AddressError = validateAddress($Address);

    $CountryError = validateCountry($Country);

    $UserNameError = validateUserName($UserName);

    $PasswordError = validatePassword($Password);

    $ConfirmPasswordError = validateConfirmPassword(
        $Password,
        $ConfirmPassword
    );


    // =====================================
    // CHECK ALL VALIDATION RESULTS
    // =====================================

    if (
        $NameError === "" &&
        $AgeError === "" &&
        $EmailError === "" &&
        $GenderError === "" &&
        $DOBError === "" &&
        $PhoneError === "" &&
        $AddressError === "" &&
        $CountryError === "" &&
        $UserNameError === "" &&
        $PasswordError === "" &&
        $ConfirmPasswordError === ""
    ) {

        try {

            // Database connection

            $db = new Database();


            // Check duplicate username or email

            if ($db->userExist($UserName, $Email)) {

                $UserNameError = "Username or Email Already Exist";

            } else {

                // Create customer account

                $success = $db->createuser(
                    $Name,
                    (int)$Age,
                    $Email,
                    $Gender,
                    $DOB,
                    $Phone,
                    $Address,
                    $Country,
                    $UserName,
                    $Password
                );


                if ($success) {

                    // Registration successful
                    // Redirect customer to login page

                    header("Location: customer_login.php");
                    exit();

                } else {

                    $RegistrationError = "Database could not save your information.";

                }

            }

        } catch (Throwable $e) {

            error_log($e->getMessage());

            $RegistrationError = "Registration failed due to a server error. Please try again.";

        }

    }

}

?>
