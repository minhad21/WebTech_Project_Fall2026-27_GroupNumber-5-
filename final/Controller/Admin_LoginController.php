<?php
require_once __DIR__ . "/../Model/Admin_Database.php";

session_start();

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
    // 8+ chars, 1 uppercase, 1 lowercase, 1 number, 1 special char (Strong@S123)
    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $Password))
    {
        return "Please follow the rules";
    }
    return "";
}

$UserName = "";
$Password = "";
$UserNameError = "";
$PasswordError = "";
$Message = "";
$Remember = false;

// Remember Me cookie
if(isset($_COOKIE["remember_admin"]))
{
    $UserName = $_COOKIE["remember_admin"];
    $Remember = true;
}

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $UserName = trim($_POST["username"] ?? "");
    $Password = $_POST["password"] ?? "";
    $Remember = isset($_POST["remember"]);

    $UserNameError = validateUserName($UserName);
    $PasswordError = validatePassword($Password);

    if($UserNameError == "" && $PasswordError == "")
    {
        $db = new AdminDatabase();
        $admin = $db->loginAdmin($UserName, $Password);

        if($admin)
        {
            session_regenerate_id(true);

            $_SESSION["admin_logged_in"] = true;
            $_SESSION["admin_id"] = $admin["id"];
            $_SESSION["admin_username"] = $admin["username"];
            $_SESSION["admin_name"] = $admin["name"];

            if($Remember)
            {
                setcookie("remember_admin", $UserName, [
                    "expires" => time() + (86400 * 30),
                    "path" => "/",
                    "secure" => isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
                    "httponly" => true,
                    "samesite" => "Lax"
                ]);
            }
            else
            {
                setcookie("remember_admin", "", [
                    "expires" => time() - 3600,
                    "path" => "/",
                    "httponly" => true,
                    "samesite" => "Lax"
                ]);
            }

            // Go to Admin Dashboard
            header("Location: Admin_Dashboard.php");
            exit();
        }
        else
        {
            $Message = "Wrong Username Or Password";
        }
    }
}
?>
