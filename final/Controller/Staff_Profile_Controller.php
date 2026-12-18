<?php
require_once __DIR__ . "/../Model/db.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// Check staff login
if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
    header("Location: StaffLogin.php");
    exit();
}


$db = new Database();


// Work out which staff member is logged in
if (isset($_SESSION["staff_id"])) {
    $StaffId = (int)$_SESSION["staff_id"];
}
else {
    // session created before staff_id was stored: fall back to username/email
    $found = $db->getStaffByUsername($_SESSION["username"] ?? "");
    $StaffId = $found ? (int)$found["id"] : 0;
    $_SESSION["staff_id"] = $StaffId;
}

$staff = $StaffId ? $db->getStaffById($StaffId) : null;

if (!$staff) {
    session_unset();
    session_destroy();
    header("Location: StaffLogin.php");
    exit();
}


// ---------- Validation (same rules as registration) ----------

function validateName($Name)
{
    if($Name == "") return "Name Required";
    if(!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $Name))
        return "Name must start with a letter and contain only letters, spaces or dots (3-50 characters)";
    return "";
}

function validateAge($Age)
{
    if($Age == "") return "Age Required";
    if(!is_numeric($Age) || $Age < 18 || $Age > 100)
        return "Enter a valid age between 18 and 100";
    return "";
}

function validateEmail($Email)
{
    if($Email == "") return "Email Is Required";
    if(!filter_var($Email, FILTER_VALIDATE_EMAIL))
        return "Enter a Valid Email Address";
    return "";
}

function validateGender($Gender)
{
    if($Gender == "") return "Gender Is Required";
    if(!in_array($Gender, ["Male", "Female"])) return "Invalid Gender";
    return "";
}

function validatePhone($Phone)
{
    if($Phone == "") return "Phone Number Required";
    if(!preg_match("/^(?:\+88|88)?01[3-9]\d{8}$/", $Phone))
        return "Enter a valid Bangladeshi number (e.g. 01712345678 or +8801712345678)";
    return "";
}

$ValidCountries = ["Bangladesh", "USA", "UK", "Australia", "Japan", "India", "Pakistan", "Nepal", "Bhutan", "Sri Lanka", "Maldives", "Afghanistan"];

function validateCountry($Country, $ValidCountries)
{
    if($Country == "") return "Country Is Required";
    if(!in_array($Country, $ValidCountries)) return "Invalid Country";
    return "";
}

function validateUserName($UserName)
{
    if($UserName == "") return "Username Is Required";
    if(!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $UserName))
        return "Username Must be 4-20 characters (letters, numbers, underscore)";
    return "";
}


// ---------- Form values (start with what is stored) ----------

$Name     = $staff["Full_Name"];
$Age      = $staff["Age"];
$Email    = $staff["Email"];
$Gender   = $staff["Gender"];
$Phone    = $staff["Phone_Number"];
$Country  = $staff["Country"];
$UserName = $staff["Username"];

$NameError = $AgeError = $EmailError = $GenderError = $PhoneError = $CountryError = $UserNameError = "";
$DeletePasswordError = "";

$Message = "";
$MessageType = "";


// Handle logout (same as the dashboard)
if (isset($_POST["logout"])) {
    session_unset();
    session_destroy();
    header("Location: StaffLogin.php");
    exit();
}


// ---------- Update profile ----------
if (isset($_POST["update"])) {

    $Name     = trim($_POST["Name"] ?? "");
    $Age      = trim($_POST["Age"] ?? "");
    $Email    = trim($_POST["Email"] ?? "");
    $Gender   = trim($_POST["gender"] ?? "");
    $Phone    = trim($_POST["Phone"] ?? "");
    $Country  = trim($_POST["Country"] ?? "");
    $UserName = trim($_POST["username"] ?? "");

    $NameError     = validateName($Name);
    $AgeError      = validateAge($Age);
    $EmailError    = validateEmail($Email);
    $GenderError   = validateGender($Gender);
    $PhoneError    = validatePhone($Phone);
    $CountryError  = validateCountry($Country, $ValidCountries);
    $UserNameError = validateUserName($UserName);

    if($NameError == "" && $AgeError == "" && $EmailError == "" && $GenderError == "" &&
       $PhoneError == "" && $CountryError == "" && $UserNameError == "")
    {
        if($db->staffExistExcept($StaffId, $UserName, $Email))
        {
            $UserNameError = "Username or Email is already used by another account";
        }
        else if($db->updateStaffProfile($StaffId, $Name, $Age, $Email, $Gender, $Phone, $Country, $UserName))
        {
            // keep the dashboard lookup working if the username changed
            $_SESSION["username"] = $UserName;
            $staff = $db->getStaffById($StaffId);

            $Message = "Profile updated successfully!";
            $MessageType = "success";
        }
        else
        {
            $Message = "Update failed. Please try again.";
            $MessageType = "error";
        }
    }
    else
    {
        $Message = "Please fix the errors below.";
        $MessageType = "error";
    }
}


// ---------- Delete account ----------
if (isset($_POST["deleteAccount"])) {

    $DeletePassword = $_POST["deletePassword"] ?? "";

    if($DeletePassword == "")
    {
        $DeletePasswordError = "Enter your password to delete your account";
    }
    else if(!$db->verifyStaffPassword($StaffId, $DeletePassword))
    {
        $DeletePasswordError = "Incorrect password";
    }
    else if($db->deleteStaff($StaffId))
    {
        session_unset();
        session_destroy();
        setcookie("remember_user", "", time() - 86400, "/");

        header("Location: StaffLogin.php?deleted=1");
        exit();
    }
    else
    {
        $Message = "Could not delete the account. Please try again.";
        $MessageType = "error";
    }
}

$StaffName = $staff["Full_Name"];

?>
