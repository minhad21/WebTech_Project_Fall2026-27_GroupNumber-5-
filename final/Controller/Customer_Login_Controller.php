
<?php

require_once __DIR__ . "/../Model/db.php";

// Session configuration
if (session_status() === PHP_SESSION_NONE) {

    session_set_cookie_params([
        "lifetime" => 0,
        "path" => "/",
        "secure" => !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
        "httponly" => true,
        "samesite" => "Lax"
    ]);

    session_start();
}


// If customer is already logged in
if (
    isset($_SESSION["customer_logged_in"]) &&
    $_SESSION["customer_logged_in"] === true
) {
    header("Location: customer_dashboard.php");
    exit();
}


// Username or Email Validation
function customerValidateLoginUsername($UserName)
{
    if ($UserName === "") {
        return "Username or Email Is Required";
    }

    $isUsername = preg_match("/^[a-zA-Z0-9_]{4,20}$/", $UserName);
    $isEmail = filter_var($UserName, FILTER_VALIDATE_EMAIL);

    if (!$isUsername && !$isEmail) {
        return "Enter a valid Username or Email";
    }

    return "";
}


// Password Validation
function customerValidateLoginPassword($Password)
{
    if ($Password === "") {
        return "Password Is Required";
    }

    return "";
}


// Initialize Variables
$UserName = "";
$Password = "";

$UserNameError = "";
$PasswordError = "";
$Message = "";


// Login Operation
if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {

    $UserName = trim($_POST["username"] ?? "");
    $Password = $_POST["password"] ?? "";


    // Server-side Validation
    $UserNameError = customerValidateLoginUsername($UserName);
    $PasswordError = customerValidateLoginPassword($Password);


    // Check Validation
    if ($UserNameError === "" && $PasswordError === "") {

        try {

            $db = new Database();

            // Check customer login information
            $User = $db->loginUser($UserName, $Password);

            if ($User) {

                // Regenerate Session ID
                session_regenerate_id(true);

                // Store Customer Information in Session
                $_SESSION["customer_logged_in"] = true;
                $_SESSION["customer_id"] = $User["id"];
                $_SESSION["customer_name"] = $User["Full_Name"];
                $_SESSION["customer_username"] = $User["Username"];

                // Redirect to Customer Dashboard
                header("Location: customer_dashboard.php");
                exit();

            } else {

                $Message = "Invalid Username or Password";

            }

        } catch (Throwable $e) {

            error_log($e->getMessage());

            $Message = "Login failed due to a server error. Please try again.";

        }

    }

}

?>
