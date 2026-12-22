
<?php

require_once __DIR__ . "/../Model/db.php";

session_start();

function validateUserName($UserName)
{
    if($UserName == "")
    {
        return "Username Is Required";
    }

    if(!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $UserName))
    {
        return "Username Must be 4-20 characters (letters, numbers, underscore)";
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


$UserName = "";
$Password = "";
$UserNameError = "";
$PasswordError = "";
$Message = "";
$Remember = false;


// Check Remember Me Cookie
if(isset($_COOKIE["remember_user"]))
{
    $UserName = $_COOKIE["remember_user"];
    $Remember = true;
}


// Check Form Submission
if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $UserName = trim($_POST["username"] ?? "");
    $Password = $_POST["password"] ?? "";
    $Remember = isset($_POST["remember"]);

    $UserNameError = validateUserName($UserName);
    $PasswordError = validatePassword($Password);


    // Check Validation
    if($UserNameError == "" && $PasswordError == "")
    {
        $db = new Database();

        $user = $db->loginOrganizer($UserName, $Password);

        if($user)
        {
            // Create Session
            session_regenerate_id(true);

            $_SESSION["logged_in"] = true;
            $_SESSION["username"] = $user["OrganizerID"];
            $_SESSION["organizer_id"] = $user["id"];
            $_SESSION["organization_name"] = $user["organization_name"];


            // Remember Me Cookie
            if($Remember)
            {
                setcookie("remember_user", $UserName, [
                    "expires" => time() + (86400 * 30),
                    "path" => "/",
                    "secure" => isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
                    "httponly" => true,
                    "samesite" => "Lax"
                ]);
            }
            else
            {
                setcookie("remember_user", "", [
                    "expires" => time() - 3600,
                    "path" => "/",
                    "httponly" => true,
                    "samesite" => "Lax"
                ]);
            }

            // Redirect to Organizer Event Page
// Redirect to Organizer My Events Page
header("Location: Organizer_MyEvent.php");
            exit();
        }
        else
        {
            $Message = "Invalid Organizer ID or Password";
        }
    }
}

?>
