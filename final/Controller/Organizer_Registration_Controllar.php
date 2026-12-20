
<?php

require_once __DIR__ . "/../Model/db.php";

session_start();

function validateOrganizationName($OrganizationName)
{
    if($OrganizationName == "")
    {
        return "Organization Name Is Required";
    }

    if(!preg_match("/^[a-zA-Z0-9 .&'-]{2,50}$/", $OrganizationName))
    {
        return "Organization Name Must be 2-50 characters";
    }

    return "";
}


function validateOwnerName($OwnerName)
{
    if($OwnerName == "")
    {
        return "Owner Name Is Required";
    }

    if(!preg_match("/^[a-zA-Z ]{2,50}$/", $OwnerName))
    {
        return "Owner Name Must contain only letters";
    }

    return "";
}


function validateEmail($Email)
{
    if($Email == "")
    {
        return "Email Is Required";
    }

    if(!filter_var($Email, FILTER_VALIDATE_EMAIL))
    {
        return "Enter a Valid Email Address";
    }

    return "";
}


function validatePhone($Phone)
{
    if($Phone == "")
    {
        return "Phone Number Is Required";
    }

    if(!preg_match("/^[0-9]{11}$/", $Phone))
    {
        return "Phone Number Must be 11 digits";
    }

    return "";
}


function validateOrganizerID($OrganizerID)
{
    if($OrganizerID == "")
    {
        return "Organizer ID Is Required";
    }

    if(!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $OrganizerID))
    {
        return "Organizer ID Must be 4-20 characters";
    }

    return "";
}


function validatePassword($Password)
{
    if($Password == "")
    {
        return "Password Is Required";
    }

    if(strlen($Password) < 8)
    {
        return "Password Must be at least 8 characters";
    }

    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $Password))
    {
        return "Please follow the password rules";
    }

    return "";
}


function validateConfirmPassword($Password, $ConfirmPassword)
{
    if($ConfirmPassword == "")
    {
        return "Confirm Password Is Required";
    }

    if($Password != $ConfirmPassword)
    {
        return "Passwords Do Not Match";
    }

    return "";
}


// Initialize Variables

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


// AJAX: Check Organizer ID

if(isset($_POST["checkOrganizer"]))
{
    $OrganizerID = trim($_POST["organizerID"] ?? "");

    $OrganizerIDError = validateOrganizerID($OrganizerID);

    if($OrganizerIDError == "")
    {
        $db = new Database();

        if($db->organizerExist($OrganizerID, ""))
        {
            $OrganizerIDError = "Organizer ID Already Exists";
        }
    }

    echo $OrganizerIDError == ""
        ? "<span class='success'>Organizer ID Available</span>"
        : "<span class='error-message'>" . htmlspecialchars($OrganizerIDError) . "</span>";

    exit();
}


// Normal Form Submission

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $OrganizationName = trim($_POST["organizationName"] ?? "");
    $OwnerName = trim($_POST["ownerName"] ?? "");
    $Email = trim($_POST["email"] ?? "");
    $Phone = trim($_POST["phone"] ?? "");
    $OrganizerID = trim($_POST["organizerID"] ?? "");
    $Password = $_POST["password"] ?? "";
    $ConfirmPassword = $_POST["confirmPassword"] ?? "";


    // Validation

    $OrganizationNameError = validateOrganizationName($OrganizationName);
    $OwnerNameError = validateOwnerName($OwnerName);
    $EmailError = validateEmail($Email);
    $PhoneError = validatePhone($Phone);
    $OrganizerIDError = validateOrganizerID($OrganizerID);
    $PasswordError = validatePassword($Password);
    $ConfirmPasswordError = validateConfirmPassword($Password, $ConfirmPassword);


    // Check Validation

    if(
        $OrganizationNameError == "" &&
        $OwnerNameError == "" &&
        $EmailError == "" &&
        $PhoneError == "" &&
        $OrganizerIDError == "" &&
        $PasswordError == "" &&
        $ConfirmPasswordError == ""
    )
    {
        $db = new Database();

        // Check Existing Organizer

        if($db->organizerExist($OrganizerID, $Email))
        {
            $Message = "Organizer ID or Email Already Exists";
        }
        else
        {
            // Insert Organizer Data

            if($db->createOrganizer(
                $OrganizationName,
                $OwnerName,
                $Email,
                $Phone,
                $OrganizerID,
                $Password
            ))
            {
                $Message = "Registration Successful";

                $OrganizationName = "";
                $OwnerName = "";
                $Email = "";
                $Phone = "";
                $OrganizerID = "";
                $Password = "";
                $ConfirmPassword = "";
            }
            else
            {
                $Message = "Registration Failed";
            }
        }
    }
}

?>
