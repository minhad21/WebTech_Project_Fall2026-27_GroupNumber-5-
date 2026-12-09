<?php
require_once __DIR__ . "/../Model/staff_db.php";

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

function validateAge($Age)
{
    if($Age == "")
        {
            return "Age Required";
        }
    if(!is_numeric($Age) || $Age < 18 || $Age > 100)
        {
            return "Enter a valid age between 18 and 100";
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

function validateGender($Gender)
{
    if($Gender == "")
    {
        return "Gender Is Required";
    }

    if(!in_array($Gender, ["Male", "Female"]))
    {
        return "Invalid Gender";
    }

    return "";
}

function validatePhone($Phone)
{
    if($Phone == "")
        {
            return "Phone Number Required";
        }
    if(!preg_match("/^(?:\+88|88)?01[3-9]\d{8}$/",$Phone))
        {
            return "Enter a valid Bangladeshi number (e.g. 01712345678 or +8801712345678)";
        }
    return "";
}

function validateCountry($Country)
{
    if($Country == "")
    {
        return "Country Is Required";
    }

    $validCountries = ["Bangladesh", "USA", "UK", "Australia", "Japan", "India", "Pakistan", "Nepal", "Bhutan", "Sri Lanka", "Maldives", "Afghanistan"];
    if(!in_array($Country, $validCountries))
    {
        return "Invalid Country";
    }
    return "";
}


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
    // Requires: 8+ chars, 1 uppercase, 1 lowercase, 1 number, 1 special char (Strong@S123)
    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/",$Password))
        {
            return "Password must contain an uppercase letter, a lowercase letter, a number and a special character";
        }
    return "";
}
 function validateConfirmPassword($Password, $ConfirmPassword)
{
    if($ConfirmPassword == "")
        {
            return "Confirm Password Is Required";
        }
    if($Password !== $ConfirmPassword)
        {
            return "Passwords do not match";
        }
    return "";
}


$Name = $Age = $Phone = $Email = $Gender = $UserName = $Password = $Country = $ConfirmPassword = "";
$NameError = $AgeError = $PhoneError = $EmailError = $GenderError = $UserNameError = $PasswordError = $CountryError = $ConfirmPasswordError = "";

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $Name = trim($_POST["Name"] ?? "");
        $Age = trim($_POST["Age"] ?? "");
        $Email = trim($_POST["Email"] ?? "");
        $Gender = trim($_POST["gender"] ?? "");
        $Phone = trim($_POST["Phone"] ?? ""); 
        $Country = trim($_POST["Country"] ?? "");      
        $UserName = trim($_POST["username"] ?? "");
        $Password = $_POST["password"] ?? "";
        $ConfirmPassword = $_POST["confirmPassword"] ?? "";

        $NameError = validateName($Name);
        $AgeError = validateAge($Age);
        $EmailError = validateEmail($Email);
        $GenderError = validateGender($Gender);
        $PhoneError = validatePhone($Phone);
        $CountryError = validateCountry($Country);
        $UserNameError = validateUserName($UserName);
        $PasswordError = validatePassword($Password);
        $ConfirmPasswordError = validateConfirmPassword($Password, $ConfirmPassword);
        

        if($NameError == "" && $AgeError == "" && $EmailError == "" && $GenderError == "" && $PhoneError == "" && $CountryError == "" && $UserNameError == "" && $PasswordError == "" && $ConfirmPasswordError == "")
            {
               // header("Location: Login.php");
                 //exit();
                $db = new Database();
                if($db->userExist($UserName, $Email))
                    {
                        $UserNameError = "UserName Already Exist";
                    }
                else if($db->createuser($Name, $Age, $Email, $Gender, $Phone, $Country, $UserName, $Password))
                    {
                          header("Location: StaffLogin.php");
                          exit();
                    }
                else{
                    $UserNameError = "Registration Failed, try again";
                }
            }
    }
?>
