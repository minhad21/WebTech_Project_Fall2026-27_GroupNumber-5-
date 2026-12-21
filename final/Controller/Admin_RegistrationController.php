<?php
require_once __DIR__ . "/../Model/Admin_Database.php";

function validateName($Name)
{
    if($Name == "")
    {
        return "Name Required";
    }
    if(!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $Name))
    {
        return "Name must start with a letter and contain only letters, spaces or dots (3-50 characters)";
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
        return "Phone Number Required";
    }
    if(!preg_match("/^(?:\+88|88)?01[3-9]\d{8}$/", $Phone))
    {
        return "Enter a valid Bangladeshi number (e.g. 01712345678 or +8801712345678)";
    }
    return "";
}

function validateUserName($UserName)
{
    if($UserName == "")
    {
        return "Username Is Required";
    }
    if(!preg_match("/^[a-zA-Z0-9_]{4,15}$/", $UserName))
    {
        return "Username Must be 4-15 characters (letters, numbers, underscore)";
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
        return "Password must contain an uppercase letter, a lowercase letter, a number and a special character";
    }
    return "";
}

function validateConfirmPassword($Password, $ConfirmPassword)
{
    if($ConfirmPassword == "")
    {
        return "Please Confirm The Password";
    }
    if($Password != $ConfirmPassword)
    {
        return "Password And Confirm Password Do Not Match";
    }
    return "";
}

$Name = $Email = $Phone = $UserName = $Password = $ConfirmPassword = "";
$NameError = $EmailError = $PhoneError = $UserNameError = $PasswordError = $ConfirmPasswordError = "";
$Message = "";

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $Name = trim($_POST["Name"] ?? "");
    $Email = trim($_POST["Email"] ?? "");
    $Phone = trim($_POST["Phone"] ?? "");
    $UserName = trim($_POST["username"] ?? "");
    $Password = $_POST["password"] ?? "";
    $ConfirmPassword = $_POST["confirmpassword"] ?? "";

    $NameError = validateName($Name);
    $EmailError = validateEmail($Email);
    $PhoneError = validatePhone($Phone);
    $UserNameError = validateUserName($UserName);
    $PasswordError = validatePassword($Password);
    $ConfirmPasswordError = validateConfirmPassword($Password, $ConfirmPassword);

    if($NameError == "" && $EmailError == "" && $PhoneError == "" && $UserNameError == "" && $PasswordError == "" && $ConfirmPasswordError == "")
    {
        $db = new AdminDatabase();

        if($db->adminExist($UserName, $Email))
        {
            $Message = "This Username Or Email Is Already Registered";
        }
        else if($db->registerAdmin($Name, $Email, $Phone, $UserName, $Password))
        {
            // Registration done -> Admin Login page
            header("Location: Admin_Login.php");
            exit();
        }
        else
        {
            $Message = "Registration Failed. Please Try Again";
        }
    }
}
?>
