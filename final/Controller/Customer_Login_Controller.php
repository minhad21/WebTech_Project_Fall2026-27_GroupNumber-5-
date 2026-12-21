
<?php
require_once __DIR__ . "/../Model/db.php";

session_start();


function validateUserName($UserName)
{
    if($UserName == "")
    {
        return "Username or Email Is Required";
    }

    $isUsername = preg_match("/^[a-zA-Z0-9_]{4,20}$/", $UserName);
    $isEmail = filter_var($UserName, FILTER_VALIDATE_EMAIL);

    if(!$isUsername && !$isEmail)
    {
        return "Enter a valid Username or Email";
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


// Variables
$UserName = $Password = "";

$UserNameError = $PasswordError = "";
$Message = "";


if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $UserName = trim($_POST["username"] ?? "");
    $Password = $_POST["password"] ?? "";


    // Validation
    $UserNameError = validateUserName($UserName);
    $PasswordError = validatePassword($Password);


    // Login operation
    if($UserNameError == "" && $PasswordError == "")
    {
        $db = new Database();

        $User = $db->loginUser($UserName, $Password);

        if($User)
        {
            session_regenerate_id(true);

            $_SESSION["customer_logged_in"] = true;
            $_SESSION["customer_id"] = $User["id"];
            $_SESSION["customer_name"] = $User["Full_Name"];
            $_SESSION["customer_username"] = $User["Username"];

            if($User)
{
    session_regenerate_id(true);

    $_SESSION["customer_logged_in"] = true;
    $_SESSION["customer_id"] = $User["id"];
    $_SESSION["customer_name"] = $User["Full_Name"];
    $_SESSION["customer_username"] = $User["Username"];

    header("Location: customer_dashboard.php");
    exit();
}
else
{
    $Message = "Invalid Username or Password";
}
        }
        else
        {
            $Message = "Invalid Username or Password";
        }
    }
}
?>
