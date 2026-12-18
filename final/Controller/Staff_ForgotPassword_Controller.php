<?php
require_once __DIR__ . "/../Model/db.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/*
 * Forgot password for staff accounts (two steps, same page):
 *   Step 1 - staff proves who they are with username/email + registered phone number
 *   Step 2 - staff chooses a new password
 */

const RESET_MAX_ATTEMPTS = 5;      // wrong identity checks allowed per session
const RESET_VALID_SECONDS = 600;   // step 2 stays open for 10 minutes


function validateIdentifier($Value)
{
    if($Value == "")
    {
        return "Username or Email Is Required";
    }

    $isUsername = preg_match("/^[a-zA-Z0-9_]{4,20}$/", $Value);
    $isEmail = filter_var($Value, FILTER_VALIDATE_EMAIL);

    if(!$isUsername && !$isEmail)
    {
        return "Enter a valid Username or Email";
    }

    return "";
}

function validateResetPhone($Phone)
{
    if($Phone == "")
    {
        return "Phone Number Is Required";
    }
    if(!preg_match("/^(?:\+88|88)?01[3-9]\d{8}$/", $Phone))
    {
        return "Enter a valid Bangladeshi number (e.g. 01712345678)";
    }
    return "";
}

function validateNewPassword($Password)
{
    if($Password == "")
    {
        return "New Password Is Required";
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

function validateConfirmNewPassword($Password, $Confirm)
{
    if($Confirm == "")
    {
        return "Confirm Password Is Required";
    }
    if($Password !== $Confirm)
    {
        return "Passwords do not match";
    }
    return "";
}


$UserName = $Phone = "";
$UserNameError = $PhoneError = $PasswordError = $ConfirmPasswordError = "";
$Message = "";
$MessageType = "error";
$Done = false;


// "Start over" link
if(isset($_GET["cancel"]))
{
    unset($_SESSION["reset_staff_id"], $_SESSION["reset_expires"]);
    header("Location: StaffForgotPassword.php");
    exit();
}

// Is step 2 currently unlocked?
$Step = 1;
if(isset($_SESSION["reset_staff_id"], $_SESSION["reset_expires"]))
{
    if(time() < $_SESSION["reset_expires"])
    {
        $Step = 2;
    }
    else
    {
        unset($_SESSION["reset_staff_id"], $_SESSION["reset_expires"]);
        $Message = "Your reset session expired. Please verify your details again.";
    }
}


if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    // ---------- STEP 1: verify identity ----------
    if(isset($_POST["verify"]))
    {
        $UserName = trim($_POST["username"] ?? "");
        $Phone = trim($_POST["phone"] ?? "");

        $_SESSION["reset_attempts"] = $_SESSION["reset_attempts"] ?? 0;

        if($_SESSION["reset_attempts"] >= RESET_MAX_ATTEMPTS)
        {
            $Message = "Too many failed attempts. Please try again later.";
        }
        else
        {
            $UserNameError = validateIdentifier($UserName);
            $PhoneError = validateResetPhone($Phone);

            if($UserNameError == "" && $PhoneError == "")
            {
                $db = new Database();
                $StaffId = $db->findStaffForReset($UserName, $Phone);

                if($StaffId)
                {
                    session_regenerate_id(true);
                    $_SESSION["reset_staff_id"] = $StaffId;
                    $_SESSION["reset_expires"] = time() + RESET_VALID_SECONDS;
                    $_SESSION["reset_attempts"] = 0;
                    $Step = 2;
                    $Message = "";
                }
                else
                {
                    $_SESSION["reset_attempts"]++;
                    // Same message whether the user or the phone was wrong
                    $Message = "The details you entered do not match any staff account.";
                }
            }
        }
    }

    // ---------- STEP 2: set the new password ----------
    else if(isset($_POST["reset"]) && $Step == 2)
    {
        $NewPassword = $_POST["password"] ?? "";
        $ConfirmPassword = $_POST["confirmPassword"] ?? "";

        $PasswordError = validateNewPassword($NewPassword);
        $ConfirmPasswordError = validateConfirmNewPassword($NewPassword, $ConfirmPassword);

        if($PasswordError == "" && $ConfirmPasswordError == "")
        {
            $db = new Database();

            if($db->updateStaffPassword($_SESSION["reset_staff_id"], $NewPassword))
            {
                unset($_SESSION["reset_staff_id"], $_SESSION["reset_expires"]);
                $Done = true;
                $Message = "Password changed successfully. You can now log in.";
                $MessageType = "success";
            }
            else
            {
                $Message = "Could not change the password. Please try again.";
            }
        }
    }
}
?>
