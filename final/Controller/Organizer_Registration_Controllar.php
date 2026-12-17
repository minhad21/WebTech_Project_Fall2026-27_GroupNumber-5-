
<?php

// ORGANIZATION NAME VALIDATION

function validateOrganizationName($OrganizationName)
{
    if ($OrganizationName == "") {
        return "Organization Name Is Required";
    }

    if (!preg_match("/^[a-zA-Z0-9 .&'-]{2,50}$/", $OrganizationName)) {
        return "Organization Name Must be 2-50 characters";
    }

    return "";
}


// OWNER NAME VALIDATION

function validateOwnerName($OwnerName)
{
    if ($OwnerName == "") {
        return "Owner Name Is Required";
    }

    if (!preg_match("/^[a-zA-Z ]{2,50}$/", $OwnerName)) {
        return "Owner Name Must contain only letters";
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
        return "Phone Number Must be 11 digits";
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
        return "Organizer ID Must be 4-20 characters (letters, numbers, underscore)";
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
        return "Password Must be at least 8 characters";
    }

    if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $Password)) {
        return "Please follow the password rules";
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


    // CHECK VALIDATION

    if (
        $OrganizationNameError == "" &&
        $OwnerNameError == "" &&
        $EmailError == "" &&
        $PhoneError == "" &&
        $OrganizerIDError == "" &&
        $PasswordError == "" &&
        $ConfirmPasswordError == ""
    ) {

        // Validation Successful

    }

}

?>
