
<?php

session_start();

require_once __DIR__ . "/../Model/db.php";


// ORGANIZATION NAME VALIDATION

function validateOrganizationName($OrganizationName)
{
    if ($OrganizationName == "") {
        return "Organization Name Is Required";
    }

    return "";
}


// OWNER NAME VALIDATION

function validateOwnerName($OwnerName)
{
    if ($OwnerName == "") {
        return "Owner Name Is Required";
    }

    if (!preg_match("/^[a-zA-Z ]+$/", $OwnerName)) {
        return "Owner Name Can Only Contain Letters";
    }

    return "";
}


// EMAIL VALIDATION

function validateEmail($Email)
{
    if ($Email == "") {
        return "Email Is Required";
    }

    if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
        return "Invalid Email Address";
    }

    return "";
}


// PHONE VALIDATION

function validatePhone($Phone)
{
    if ($Phone == "") {
        return "Phone Number Is Required";
    }

    if (!preg_match("/^[0-9]{11}$/", $Phone)) {
        return "Phone Number Must Be 11 Digits";
    }

    return "";
}


// ORGANIZER ID VALIDATION

function validateOrganizerID($OrganizerID)
{
    if ($OrganizerID == "") {
        return "Organizer ID Is Required";
    }

    if (!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $OrganizerID)) {
        return "Organizer ID Must Be 4-20 Characters";
    }

    return "";
}


// PASSWORD VALIDATION

function validatePassword($Password)
{
    if ($Password == "") {
        return "Password Is Required";
    }

    if (strlen($Password) < 8) {
        return "Password Must Be At Least 8 Characters";
    }

    if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $Password)) {
        return "Please Follow the Password Rules";
    }

    return "";
}


// CONFIRM PASSWORD VALIDATION

function validateConfirmPassword($Password, $ConfirmPassword)
{
    if ($ConfirmPassword == "") {
        return "Confirm Password Is Required";
    }

    if ($Password != $ConfirmPassword) {
        return "Passwords Do Not Match";
    }

    return "";
}


// INITIAL VALUES

$OrganizationName = "";
$OwnerName = "";
$Email = "";
$Phone = "";
$OrganizerID = "";
$Password = "";
$ConfirmPassword = "";

$OrganizationNameError = "";
$OwnerNameError = "";
$EmailError = "";
$PhoneError = "";
$OrganizerIDError = "";
$PasswordError = "";
$ConfirmPasswordError = "";

$Message = "";


// CHECK FORM SUBMISSION

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {

    $OrganizationName = trim($_POST["organizationName"] ?? "");
    $OwnerName = trim($_POST["ownerName"] ?? "");
    $Email = trim($_POST["email"] ?? "");
    $Phone = trim($_POST["phone"] ?? "");
    $OrganizerID = trim($_POST["organizerID"] ?? "");

    $Password = $_POST["password"] ?? "";
    $ConfirmPassword = $_POST["confirmPassword"] ?? "";


    // VALIDATION

    $OrganizationNameError = validateOrganizationName($OrganizationName);
    $OwnerNameError = validateOwnerName($OwnerName);
    $EmailError = validateEmail($Email);
    $PhoneError = validatePhone($Phone);
    $OrganizerIDError = validateOrganizerID($OrganizerID);
    $PasswordError = validatePassword($Password);
    $ConfirmPasswordError = validateConfirmPassword($Password, $ConfirmPassword);


    // CHECK ALL VALIDATIONS

    if (
        $OrganizationNameError == "" &&
        $OwnerNameError == "" &&
        $EmailError == "" &&
        $PhoneError == "" &&
        $OrganizerIDError == "" &&
        $PasswordError == "" &&
        $ConfirmPasswordError == ""
    ) {

        // DATABASE CONNECTION

        $db = new Database();


        // CHECK EXISTING USER

        if ($db->userExist($OrganizerID, $Email)) {

            $Message = "Organizer ID or Email Already Exists";

        } else {

            // INSERT USER INTO DATABASE

            $result = $db->createUser(
                $OrganizationName,
                $OwnerName,
                $Phone,
                $Email,
                $OrganizerID,
                $Password
            );


            if ($result) {

                // SESSION

                $_SESSION["registered"] = true;
                $_SESSION["organizer_id"] = $OrganizerID;

                $Message = "Registration Successful";

            } else {

                $Message = "Registration Failed";

            }

        }

    }

}

?>
