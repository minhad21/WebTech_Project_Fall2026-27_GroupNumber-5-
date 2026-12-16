
<?php

session_start();

// USERNAME VALIDATION

function validateUserName($UserName)
{
    if ($UserName == "") {
        return "Username Is Required";
    }

    if (!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $UserName)) {
        return "Username Must be 4-20 characters (letters, numbers, underscore)";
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


// INITIAL VALUES

$UserName = "";
$Password = "";

$UserNameError = "";
$PasswordError = "";

$Message = "";
$Remember = false;


// CHECK REMEMBER COOKIE

if (isset($_COOKIE["remember_user"])) {

    $UserName = $_COOKIE["remember_user"];
    $Remember = true;

}


// CHECK FORM SUBMISSION

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {

    $UserName = trim($_POST["username"] ?? "");
    $Password = $_POST["password"] ?? "";

    $Remember = isset($_POST["remember"]);


    // VALIDATION

    $UserNameError = validateUserName($UserName);
    $PasswordError = validatePassword($Password);


    // CHECK VALIDATION

    if ($UserNameError == "" && $PasswordError == "") {

        // SESSION

        session_regenerate_id(true);

        $_SESSION["logged_in"] = true;
        $_SESSION["username"] = $UserName;

        $Message = "Logged In Successfully";


        // COOKIE

        if ($Remember) {

            setcookie(
                "remember_user",
                $UserName,
                time() + 86400,
                "/"
            );

        } else {

            setcookie(
                "remember_user",
                "",
                time() - 86400,
                "/"
            );

        }

    }

}

?>
